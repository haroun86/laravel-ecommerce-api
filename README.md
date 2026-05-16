# laravel-ecommerce-api - Advanced E-Commerce RESTful API

A robust, secure, and highly optimized E-Commerce RESTful API built with **Laravel**, **MySQL**, and **Laravel Sanctum**. This project features a secure checkout system protected against race conditions, a complete Role-Based Access Control (RBAC) system, and an analytical Admin Dashboard.

## 🚀 Key Features

* **Advanced Checkout System:** Built with MySQL database transactions and pessimistic locking (`lockForUpdate`) to prevent race conditions during concurrent stock updates.
* **Authentication & Security:** Secure user authentication (Register, Login, Logout) powered by Laravel Sanctum with token-based authorization.
* **Role-Based Access Control (RBAC):** Strict separation between `customer` actions and `admin` management capabilities using custom Middleware.
* **Admin Dashboard & Analytics:** High-performance database aggregation queries (Eager Loading initialized to eliminate $N+1$ problems) providing monthly revenue reports, low-stock alerts, and top-selling products.
* **Automated Testing:** Fully covered by feature tests using an isolated MySQL testing environment for database integrity.
* **Postman Integration:** Ready-to-import Postman collections generated automatically for smooth API testing.

---

## 🛠️ Tech Stack & Design Patterns

* **Framework:** Laravel 11/12
* **Database:** MySQL (Structured with cascading deletes and efficient indexing)
* **Authentication:** Laravel Sanctum (Bearer Tokens)
* **Patterns Used:** Repository/Controller Pattern, Database Transactions, Pessimistic Locking.

---

## 💻 Database Architecture Overview

The system architecture manages relations cleanly across Users, Categories, Products, and Orders:



---

## 🔧 Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/YOUR_USERNAME/HagaHelwaWeb.git](https://github.com/YOUR_USERNAME/HagaHelwaWeb.git)
   cd HagaHelwaWeb

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
