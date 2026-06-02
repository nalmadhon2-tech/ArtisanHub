<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Log;

class ChatController extends Controller
{
    private function getAuthId()
    {
        if (auth('customer')->check()) return auth('customer')->id();
        if (auth('artisan')->check()) return auth('artisan')->id();
        return null;
    }

    public function index($userId)
    {
        $myId = $this->getAuthId();

        $messages = Message::where(function($q) use ($myId, $userId) {
            $q->where('sender_id', $myId)->where('receiver_id', $userId);
        })->orWhere(function($q) use ($myId, $userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $myId);
        })->orderBy('created_at')->get();

        $receiver = \App\Models\Artisan::find($userId)
                 ?? \App\Models\Customer::find($userId);

        return view('chat.index', compact('messages', 'receiver'));
    }

 public function send(Request $request)
{
    $request->validate(['body' => 'required|string']);
    $senderId = $this->getAuthId();

    $message = Message::create([
        'sender_id'   => $senderId,
        'receiver_id' => $request->receiver_id,
        'body'        => $request->body,
    ]);
Log::info('Chat send fired', [
    'customer_check' => auth('customer')->check(),
    'artisan_check'  => auth('artisan')->check(),
    'receiver_id'    => $request->receiver_id,
    'sender_id'      => $senderId,
]);

    // إشعار تلقائي للمستقبل
    if (auth('customer')->check()) {
        // الكستومر بعت → إشعار للارتيزن
        $customer = auth('customer')->user();
        $artisan  = \App\Models\Artisan::find($request->receiver_id);

        if ($artisan) {
            \App\Models\Notification::create([
                'title'          => 'رسالة جديدة 💬',
                'message'        => $customer->name . ' أرسل لك رسالة: ' . \Str::limit($request->body, 50),
                'is_read'        => false,
                'notifiable_id'  => $artisan->id,
                'notifiable_type'=> \App\Models\Artisan::class,
                'recipient_name' => $artisan->artisan_name,
            ]);
        }

    } elseif (auth('artisan')->check()) {
        // الارتيزن رد → إشعار للكستومر
        $artisan  = auth('artisan')->user();
        $customer = \App\Models\Customer::find($request->receiver_id);

        if ($customer) {
            \App\Models\Notification::create([
                'title'          => 'رد جديد من الحرفي 💬',
                'message'        => $artisan->artisan_name . ' رد على رسالتك: ' . \Str::limit($request->body, 50),
                'is_read'        => false,
                'notifiable_id'  => $customer->id,
                'notifiable_type'=> \App\Models\Customer::class,
                'recipient_name' => $customer->name,
            ]);
        }
    }

    return response()->json($message->load('sender'));
}
    public function fetch($userId)
    {
        $myId = $this->getAuthId();

        $messages = Message::where(function($q) use ($myId, $userId) {
            $q->where('sender_id', $myId)->where('receiver_id', $userId);
        })->orWhere(function($q) use ($myId, $userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $myId);
        })->orderBy('created_at')->get();

        return response()->json($messages->load('sender'));
    }
}
