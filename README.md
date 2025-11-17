\# OMS-API — Order Management System (Laravel 10)



\## Overview

Simple Order Management + Inventory REST API built on Laravel 10.



Features: Product \& variant CRUD, real-time inventory (reserve/confirm/release), order lifecycle, JWT auth, role-based access, queued notifications, invoice PDF (dompdf), CSV import (maatwebsite), full tests.



\## Quick start

1\. Clone repo

2\. `composer install`

3\. Copy `.env.example` → `.env` and configure DB/REDIS

4\. `php artisan key:generate`

5\. `php artisan migrate --seed`

6\. `php artisan test`

7\. `php artisan serve`



\## Auth

\- Register: `POST /api/v1/auth/register`

\- Login: `POST /api/v1/auth/login` -> `access\_token`

\- Protect endpoints with `Authorization: Bearer <token>`



\## Orders

\- Create: `POST /api/v1/orders` (authenticated)

\- Confirm: `POST /api/v1/orders/{id}/confirm`

\- Cancel: `POST /api/v1/orders/{id}/cancel`



\## Notes

\- Inventory operations use transactions + row locking.

\- Low-stock alert job available (`LowStockAlertJob`).

\- See `docs/` for DB-sharding and caching strategies (add file).



\## Deliverables

\- `.env.example` included

\- `database/seeders` provided

\- `README.md`, OpenAPI/Swagger export generated via Scribe (optional)

\- Tests under `tests/`



Author: Your Name — email@example.com — GitHub: https://github.com/yourprofile



