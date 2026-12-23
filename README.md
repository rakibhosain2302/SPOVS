# SPOVS: Smart Product Ordering & Verification System

A full-stack application where customers order products and receive a QR code, and staff scan that code to verify and hand over the items. The backend is a Laravel REST API and the frontend is a React single-page app.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![React](https://img.shields.io/badge/React-19-61DAFB?logo=react&logoColor=black)
![Vite](https://img.shields.io/badge/Vite-7-646CFF?logo=vite&logoColor=white)

## How it works

```mermaid
flowchart LR
    A[Choose products] --> B[Enter customer details]
    B --> C[Choose payment method]
    C --> D[Order saved and QR code created]
    D --> E[Staff scan the QR code]
    E --> F[Verified quantity recorded]
```

## Features

**For customers**

- Product selection, customer details and checkout; a login is needed at the payment step
- Choice of bKash, Nagad or card at checkout
- Order confirmation with a QR code and PDF download

**For staff**

- Token-based registration and login with Laravel Sanctum, required by every API route except registration, login and the product list
- Product management in four levels: base, category, specification and master product with price and quantity
- Order list
- Order verification with the device camera or by typing the code
- Partial verification: part of the ordered quantity can be verified now and the rest later
- Verification history

**Behind the scenes**

- Prices are read from the database when an order is placed, not taken from the browser
- An order, its items and its QR code are saved in one database transaction
- A QR code is accepted only if both its token and the order UUID match

## Tech stack

| Layer | Technologies |
|---|---|
| Backend | PHP, Laravel 12, Laravel Sanctum |
| Frontend | React 19, React Router, Axios, Bootstrap 5, Material UI |
| QR and PDF | react-qr-code, jsQR, jsPDF, html2canvas |
| Build | Vite |

## Installation

**Requirements:** PHP 8.2+, Composer, Node.js 20.19+ or 22.12+, and a database supported by Laravel, such as MySQL.

```bash
git clone https://github.com/rakibhosain2302/SPOVS.git
cd SPOVS
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set the `DB_*` values in `.env`, then:

```bash
php artisan migrate
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000>. The API address is set to this host and port in [resources/js/api/axios.jsx](resources/js/api/axios.jsx), so change it there if you use another one.

To add products, register at `/register`, open `/admin`, and create a base, a category, a specification and then a master product.

## API overview

All paths start with `/api`. `/register`, `/login` and `/products-list` are public. Every other route needs an `Authorization: Bearer <token>` header and returns `401` without it.

| Method | Path | Purpose |
|---|---|---|
| `POST` | `/register`, `/login`, `/logout` | Staff authentication |
| `GET` | `/user` | The signed-in user |
| REST | `/bases`, `/categories`, `/specifications`, `/master_products` | Product management |
| `GET` | `/products-list` | Products with price and quantity |
| `GET`, `POST` | `/orders` | List orders, place an order |
| `GET` | `/orders/{id}` | Order details |
| `GET` | `/verify-order/{token\|uuid}` | Check a scanned QR code |
| `POST` | `/verify-ticket/{token\|uuid}` | Mark a QR code as used |
| REST | `/order-item-verify` | Verification records |

## Current limitations

This is a demonstration project and is not ready for production:

- Payment is simulated. No payment gateway is connected.
- There are no user roles yet: registration is open, and any registered user can open the admin area.
- Verification covers the first item of an order only.
- Placing an order does not reduce the available quantity.

## Author

**Rakib Hosain** · [Portfolio](https://rakibhosain.vercel.app) · [GitHub](https://github.com/rakibhosain2302)
