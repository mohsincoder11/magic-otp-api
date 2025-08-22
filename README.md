# Laravel Auth Coding Challenge – Magic Link & OTP Flows

## Overview

This project implements two authentication flows as per the assignment:

1. **Magic Link (Passwordless)** – Users invited by the admin can log in via a single-use, time-limited magic link sent to their email.
2. **Email + OTP** – Users invited by the admin can log in using an OTP sent to their email.

The backend is built with **Laravel 11**, **PHP 8.3**, and uses **MySQL** (or SQLite for quick setup). Emails are sent via **Mailhog** for local testing.

---

## Features

* Admin can invite users via email.
* Magic link login with token validation and expiry.
* Email + OTP login flow with OTP generation and verification.
* Password, DOB, contact info, and confirmation saving.
* Wellness Interests & Wellbeing Pillars selection.
* Fully tested with PHPUnit for happy paths and edge cases.
* Standardized JSON API responses (`status: true/false`, `msg`, `data`, `errors`).

---

## Requirements

* PHP 8.2+
* Composer
* MySQL 8.x (or SQLite for local testing)
* Node.js & NPM (if using frontend scaffolding)
* Mailhog or any SMTP server for email preview

---

## Installation

1. Clone the repository:

```bash
git clone https://github.com/mohsincoder11/magic-otp-api.git
cd magic-otp-api
```

2. Install PHP dependencies:

```bash
composer install
```

3. Copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

4. Generate application key:

```bash
php artisan key:generate
```

5. Configure database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=auth_challenge
DB_USERNAME=root
DB_PASSWORD=
```

6. Run migrations and seeders:

```bash
php artisan migrate --seed
```

7. Start Laravel server:

```bash
php artisan serve
```

8. Set SMTP credentials in .env.

---

## API Endpoints

All APIs return standardized JSON responses:

```json
{
    "status": true,
    "msg": "Message describing result",
    "data": {...},
    "errors": {...} // optional
}
```

### **Magic Link Flow**

* **POST** `/api/invite` – Invite user and send magic link email
* **GET** `/api/magic-link/user?token={token}` – Retrieve user details using token
* **POST** `/api/user/profile` – Save password, DOB, contact, confirmation
* **GET** `/api/wellness-interests` – Get wellness interests
* **POST** `/api/wellness-interests` – Save user-selected interests
* **GET** `/api/wellbeing-pillars` – Get wellbeing pillars
* **POST** `/api/wellbeing-pillars` – Save exactly 3 selected pillars

### **Email + OTP Flow**

* **POST** `/api/invite` – Invite user
* **GET** `/api/verify-email?email={email}` – Get user details
* **GET** `/api/send-otp?email={email}` – Generate and send OTP
* **GET** `/api/verify-otp?email={email}&otp={otp}` – Verify OTP
* **POST** `/api/user/profile` – Save password, DOB, contact, confirmation
* **GET / POST** `/api/wellness-interests` and `/api/wellbeing-pillars` – Same as above

---

## Postman Collection

* File: `postman/magic-otp-api-collection.json`
* Import this collection into Postman to test all APIs easily.

---

## Running Tests

This project uses **PHPUnit**:

```bash
php artisan test
```

* Tests cover all major flows:

  * Magic Link invite & login
  * OTP generation & verification
  * Wellness interests and wellbeing pillars
  * Validation and edge cases

---

## Demo Users & Seeded Data

* **Users:** Seeded via `UserInvitationSeeder` and `UserSeeder`
* **Wellness Interests:** Yoga, Meditation, Fitness, Nutrition
* **Wellbeing Pillars:** Physical, Mental, Social, Financial, Emotional

---

## Libraries & Tools Used

* Laravel 11
* PHP 8.3
* MySQL / SQLite
* SMTP 
* PHPUnit (tests)
* Faker (seeded data)
* Str::random for token generation


---

## Screenshots / Loom Video

Include a short Loom video showing:

* Sending magic link invite
* Logging in via magic link
* Email + OTP flow
* Selecting wellness interests & pillars

Or add screenshots of Postman requests/responses.

---

## Notes

* All API responses are standardized for easier frontend integration.
* Duplicate email invites are handled via `updateOrCreate`.
* Tokens expire after 15 minute
