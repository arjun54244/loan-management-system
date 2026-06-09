<p align="center">
    <img src="https://raw.githubusercontent.com/arjun54244/loan-management-system/main/image.png" alt="Loan Management System" width="100%">
</p>

# Loan Management System

A Loan Management System built with Laravel 13, Livewire 4, Flux UI, and Fortify.

## Features

### Customer Features

* User Registration
* User Login
* Apply for Loan
* View Loan Applications
* Track Loan Status
* Make Loan Repayments
* View Repaymenta# Loan Management System

A modern Loan Management System built with Laravel 13, Livewire 4, Flux UI, Fortify Authentication, and Laravel Sanctum.

The system allows customers to apply for loans, track application status, make repayments, and manage their loan accounts. Administrators can review applications, approve/reject loans, monitor repayments, and manage customers.

---

# Features

## Customer Features

### Authentication

* User Registration
* User Login
* User Logout
* Session Management
* Password Validation

### Loan Management

* Apply for Loan
* View Loan Applications
* View Loan Details
* Track Loan Status
* View Loan Summary
* Outstanding Balance Tracking

### Repayment Management

* Make Loan Repayments
* View Repayment History
* Remaining Balance Calculation
* Automatic Loan Completion

### Dashboard

* Total Loans
* Approved Loans
* Pending Loans
* Completed Loans
* Total Borrowed Amount
* Total Repaid Amount
* Outstanding Balance

---

## Admin Features

### Loan Management

* View All Loan Applications
* Filter Loans by Status
* Approve Loan Applications
* Reject Loan Applications
* View Loan Details
* View Customer Loan Profiles

### Customer Management

* View Customer Profile
* View Customer Loan Statistics
* View Customer Repayment History

### Repayment Monitoring

* View Repayment Records
* Track Outstanding Balances
* Track Completed Loans

### Dashboard

* Total Customers
* Total Loans
* Pending Loans
* Approved Loans
* Rejected Loans
* Completed Loans
* Total Borrowed Amount
* Total Repaid Amount
* Total Outstanding Amount

---

# Tech Stack

| Technology      | Version |
| --------------- | ------- |
| PHP             | 8.3+    |
| Laravel         | 13      |
| Livewire        | 4       |
| Flux UI         | Latest  |
| Laravel Fortify | Latest  |
| Laravel Sanctum | Latest  |
| SQLite          | Default |
| Pest            | Latest  |
| Tailwind CSS    | Latest  |


---

# Installation Guide

## Clone Repository

```bash
git clone https://github.com/arjun54244/loan-management-system.git

cd loan-management-system
```

---

## Install Dependencies

```bash
composer install

npm install
```

---

## Configure Environment

Create environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

## Configure Database

SQLite (Default)

```bash
touch database/database.sqlite
```

Update `.env`

```env
DB_CONNECTION=sqlite
```

For MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=loan_management_system
DB_USERNAME=root
DB_PASSWORD=
```

---

## Run Database Migrations

```bash
php artisan migrate
```

---

## Seed Database

```bash
php artisan db:seed
```

---

## Run Application

```bash
composer run dev
```

Application URL:

```text
http://localhost:8000
```

---

# Demo Credentials

## Admin Account

Email:

```text
admin@example.com
```

Password:

```text
Password@123
```

Role:

```text
admin
```

---

## Customer Account

Email:

```text
user@example.com
```

Password:

```text
Password@123
```

Role:

```text
customer
```

---

# Database Schema

## Users

| Column     | Type                  |
| ---------- | --------------------- |
| id         | bigint                |
| name       | string                |
| email      | string                |
| password   | string                |
| role       | enum(admin, customer) |
| created_at | timestamp             |
| updated_at | timestamp             |

---

## Loans

| Column        | Type                                |
| ------------- | ----------------------------------- |
| id            | bigint                              |
| user_id       | bigint                              |
| loan_amount   | decimal                             |
| tenure_months | integer                             |
| purpose       | text                                |
| status        | pending/approved/rejected/completed |
| approved_at   | timestamp nullable                  |
| completed_at  | timestamp nullable                  |
| created_at    | timestamp                           |
| updated_at    | timestamp                           |

---

## Repayments

| Column       | Type      |
| ------------ | --------- |
| id           | bigint    |
| loan_id      | bigint    |
| amount       | decimal   |
| payment_date | date      |
| created_at   | timestamp |
| updated_at   | timestamp |

---

# Loan Lifecycle

```text
Customer Applies
        │
        ▼
     Pending
        │
 ┌──────┴──────┐
 │             │
 ▼             ▼
Approved    Rejected
 │
 ▼
Customer Repays
 │
 ▼
Completed
```

---

# REST API Documentation

Base URL

```text
http://localhost:8000/api/v1
```

Authentication uses Laravel Sanctum.

Add token in request header:

```http
Authorization: Bearer YOUR_ACCESS_TOKEN
Accept: application/json
```

---

# Authentication APIs

## Register

```http
POST /register
```

## Login

```http
POST /login
```

## Logout

```http
POST /logout
```

## Profile

```http
GET /profile
```

---

# Loan APIs

## Get My Loans

```http
GET /loans
```

## Create Loan Application

```http
POST /loans
```

Example:

```json
{
    "loan_amount": 10000,
    "tenure_months": 12,
    "purpose": "Business Expansion"
}
```

## Loan Details

```http
GET /loans/{id}
```

---

# Repayment APIs

## Get Repayment History

```http
GET /loans/{id}/repayments
```

## Create Repayment

```http
POST /loans/{id}/repayments
```

Example:

```json
{
    "amount": 5000
}
```

---

# Admin APIs

## View All Loans

```http
GET /admin/loans
```

Optional Filters:

```http
GET /admin/loans?status=pending
GET /admin/loans?status=approved
GET /admin/loans?status=rejected
GET /admin/loans?status=completed
```

## Approve Loan

```http
PATCH /admin/loans/{id}/approve
```

## Reject Loan

```http
PATCH /admin/loans/{id}/reject
```

---

# Running Tests

Run all tests:

```bash
php artisan test
```

or

```bash
./vendor/bin/pest
```

---

# Security Features

* Authentication via Fortify
* API Authentication via Sanctum
* CSRF Protection
* Authorization Policies
* Role-Based Access Control
* Route Protection
* Form Request Validation
* Password Hashing
* SQL Injection Protection via Eloquent ORM

---

# Future Improvements

* EMI Calculation Engine
* Interest Rate Management
* Payment Gateway Integration
* Email Notifications
* SMS Notifications
* Loan Documents Upload
* Credit Score Verification
* Audit Logs
* Admin Activity Tracking

---

# Author

Arjun Sharma

Laravel Full Stack Developer

Email: [kumararjun6498@gmail.com](mailto:kumararjun6498@gmail.com)

GitHub: https://github.com/arjun54244
 History
* Dashboard Statistics

### Admin Features

* Admin Login
* View All Loan Applications
* Filter Loans by Status
* Approve Loan Applications
* Reject Loan Applications
* View Repayment Records
* Dashboard Statistics

### REST API

* Authentication APIs
* Loan APIs
* Repayment APIs
* Admin APIs

---

## Tech Stack

* PHP 8.3+
* Laravel 13
* Livewire 4
* Flux UI
* Laravel Fortify
* Laravel Sanctum
* SQLite / MySQL
* Pest Testing Framework

---

## Installation

Clone repository:

```bash
git clone <repository-url>
cd loan-management-system
```

Install dependencies:

```bash
composer install
npm install
```

Copy environment:

```bash
cp .env.example .env
```

Generate key:

```bash
php artisan key:generate
```

Configure database in .env

Run migrations:

```bash
php artisan migrate
```

Run seeders:

```bash
php artisan db:seed
```

Start application:

```bash
composer run dev
```

---

## Admin Credentials

Email:

[admin@example.com](mailto:admin@example.com)

Password:

Password@123

---

## Database Schema

### Users

| Column   | Type                  |
| -------- | --------------------- |
| id       | bigint                |
| name     | string                |
| email    | string                |
| password | string                |
| role     | enum(admin, customer) |

### Loans

| Column        | Type      |
| ------------- | --------- |
| id            | bigint    |
| user_id       | bigint    |
| loan_amount   | decimal   |
| tenure_months | integer   |
| purpose       | text      |
| status        | enum      |
| approved_at   | timestamp |

### Repayments

| Column       | Type    |
| ------------ | ------- |
| id           | bigint  |
| loan_id      | bigint  |
| amount       | decimal |
| payment_date | date    |

---

## API Endpoints

### Authentication

POST /api/v1/register

POST /api/v1/login

POST /api/v1/logout

### Loans

GET /api/v1/loans

POST /api/v1/loans

GET /api/v1/loans/{id}

### Repayments

GET /api/v1/loans/{id}/repayments

POST /api/v1/loans/{id}/repayments

### Admin

GET /api/v1/admin/loans

PATCH /api/v1/admin/loans/{id}/approve

PATCH /api/v1/admin/loans/{id}/reject

---

## Running Tests

```bash
php artisan test
```

or

```bash
./vendor/bin/pest
```

---

## Security Features

* CSRF Protection
* Authentication Middleware
* Role-Based Authorization
* Policies
* Form Request Validation
* Password Hashing
* Route Protection

---


## Author

Arjun Sharma

