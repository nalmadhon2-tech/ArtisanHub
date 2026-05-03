# ArtisanHub 🛒

> A multi-role marketplace platform connecting artisans, customers, and entertainment teams — built with Laravel & MySQL.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

---

## 📌 Overview

ArtisanHub is a full-stack marketplace web application that provides a structured environment for artisans to list and sell their handcrafted products, entertainment teams to offer bookable services, and customers to browse, purchase, and book — all managed under a centralized admin panel.

> 👥 This project was developed collaboratively as a team project with 3 developers.

- <img width="1919" height="1022" alt="home page" src="https://github.com/user-attachments/assets/f01b6271-968f-4b8e-b8a0-1866fee9e0dc" />         -
- <img width="1910" height="1023" alt="shop page" src="https://github.com/user-attachments/assets/836a61ab-eac3-4566-8a91-0e744058d50c" />         -
- <img width="1917" height="984" alt="artisan dashbord" src="https://github.com/user-attachments/assets/7b21fb82-0323-44c7-a2bc-d292aee0de2c" />   -
- <img width="1904" height="1018" alt="whish list page" src="https://github.com/user-attachments/assets/321016a5-d2bd-4c34-8b31-0283a671432c" />   -
-
---

## 👥 User Roles

| Role | Capabilities |
|------|-------------|
| **Admin** | Full control — manages users, approves listings, assigns roles and permissions |
| **Artisan** | Creates and manages product listings available for purchase |
| **Team** | Registers and manages bookable entertainment services |
| **Customer** | Browses products, places orders, books teams, and manages wishlist |

---

## ✨ Features

- 🔐 **Role-based access control (RBAC)** — four distinct user roles with scoped permissions
- 🛍️ **Product marketplace** — artisans list products, customers purchase them
- 🎭 **Team booking system** — customers can discover and book entertainment teams
- 🛡️ **Admin dashboard** — centralized control built with AdminLTE
- 📦 **Order management** — track purchases and bookings end-to-end
- ❤️ **Wishlist** — customers can save and manage favorite products
- 🛒 **Cart & Checkout** — full cart system with order processing
- 📬 **Contact form** — visitors can send messages, saved to database
- 🔔 **Real-time admin notifications** — admin receives notifications for new messages, orders, and platform activity
- ⭐ **Reviews** — customers can review products and artisans
- 🌍 **Address management** — countries, cities, and customer addresses
- 🗑️ **Soft deletes & trash** — all entities support restore and force delete

---

## 🚧 Upcoming Features

- [ ] **Listing approval workflow** — artisan/team submissions require admin approval before going live
- [ ] Payment gateway integration
- [ ] Email notifications

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.x, Laravel 12.x |
| Frontend | Blade Templates, JavaScript (ES6+) |
| Database | MySQL 8.0 |
| Auth | Laravel Multi-Guard Authentication |
| Admin UI | AdminLTE 3 |

---

## ⚙️ Installation

```bash
# 1. Clone the repository
git clone https://github.com/nalmadhon2-tech/ArtisanHub.git
cd ArtisanHub

# 2. Install dependencies
composer install
npm install

# 3. Set up environment
cp .env.example .env
php artisan key:generate

# 4. Configure your database in .env, then run migrations and seeders
php artisan migrate --seed

# 5. Start the development server
php artisan serve
```

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── FrontController.php
│   │   ├── FrontAuthController.php
│   │   ├── ContactController.php
│   │   ├── AdminController.php
│   │   ├── ArtisanController.php
│   │   ├── ArtisanDashboardController.php
│   │   ├── TeamController.php
│   │   ├── TeamDashboardController.php
│   │   ├── CustomerController.php
│   │   ├── ProductController.php
│   │   ├── OrderController.php
│   │   ├── BookingController.php
│   │   ├── CartController.php
│   │   ├── WishlistController.php
│   │   ├── ReviewController.php
│   │   ├── NotificationController.php
│   │   ├── CategoryController.php
│   │   ├── AddressController.php
│   │   ├── RoleController.php
│   │   └── PermissionController.php
│   └── Middleware/
│
├── Models/
│   ├── Admin.php / User.php
│   ├── Artisan.php / Customer.php / Team.php
│   ├── Product.php / ProductImage.php
│   ├── Order.php / OrderItem.php
│   ├── Booking.php / Cart.php
│   ├── Wishlist.php / Review.php
│   ├── Contact.php
│   ├── Notification.php
│   ├── Address.php / Country.php / City.php
│   └── Category.php
│
database/
├── factories/
├── migrations/
└── seeders/
│
resources/
└── views/
    ├── cms/
    └── frontend/
        ├── layout/
        ├── auth/
        └── profile/
│
routes/
└── web.php
```

---

## 🗃️ Database Schema

📎 [View Database Schema (ERD)](https://drive.google.com/file/d/1HYqHf_QSiuAeZH-_EVpazQexGlMRri0Y/view?usp=drive_link)

---

## 🖼️ Screenshots

> 📸 _<img width="1915" height="1022" alt="admin dashbord" src="https://github.com/user-attachments/assets/bb422e7b-6ac9-40ae-a70e-37299cc2050c" />._

---

## 📋 Project Management

This project was planned and tracked using **Trello**.

🔗 [View Trello Board](https://trello.com/invite/b/69adc56850b2660df6186df9/ATTI70fdf49ac89deeef83d72b1ec8b0636809D61548/artisanhub-web-programming)

---

## 📄 Project Proposal

📎 [View Project Proposal (PDF)](https://drive.google.com/file/d/10glQFgqjGqNVOXz_9GB5DAGLyXCKYH1w/view?usp=sharing)

---

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).

---

## 👤 Author

**Nedaa Almadhon**
- LinkedIn: [linkedin.com/in/nedaa-almadhon](https://www.linkedin.com/in/nedaa-almadhon-11527123b)
- GitHub: [@nalmadhon2-tech](https://github.com/nalmadhon2-tech)
