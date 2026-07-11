# PHP Laravel Backend Assessment – Secure Login URL/API

This repository contains the backend implementation for a secure user login API built with the Laravel framework and Laravel Sanctum.

---

## Features

- **RESTful Endpoint:** `POST /api/login`
- **Authentication:** Token-based authentication using **Laravel Sanctum**.
- **Validation:** Strong request validation on inputs (email and password).
- **Custom Response Format:** Standardized JSON success and failure responses.
- **Seeded Test Database:** Automated database seeding for quick testing.

---

## Technology Stack

- **Framework:** Laravel 11.x (or 10.x/12.x depending on environment PHP level)
- **PHP Version:** PHP 8.2+
- **Database:** MySQL / MariaDB
- **Authentication Library:** Laravel Sanctum

---

## Database Configuration

The database configuration is specified in the `.env` file. By default, it is configured to connect to a local MySQL server:

- **Database Type:** `mysql`
- **Host:** `127.0.0.1`
- **Port:** `3306`
- **Database Name:** `project`
- **Username:** `root`
- **Password:** *(empty)*

> [!NOTE]
> Ensure your MySQL server (e.g., XAMPP, WAMP, or local service) is running before starting the installation. If your database user has a password, update the `DB_PASSWORD` value in the `.env` file accordingly.

---

## Setup & Installation Instructions

Follow these steps to set up and run the project locally:

### 1. Clone or Extract the Project
Ensure you are in the project root directory.

### 2. Install PHP Dependencies
Install the required packages using Composer:
```bash
composer install
```

### 3. Environment Configuration
If the `.env` file is missing, copy the `.env.example` file to `.env`:
```bash
cp .env.example .env
```
Generate the application encryption key:
```bash
php artisan key:generate
```

### 4. Create and Migrate Database
Ensure the database `project` exists. If not, create it:
```sql
CREATE DATABASE project;
```
Run the migrations and seed the test user:
```bash
php artisan migrate:fresh --seed
```

### 5. Run the Local Development Server
Start the Laravel development server:
```bash
php artisan serve
```
The application will be accessible at: `http://127.0.0.1:8000`

---

## Test User Credentials

The database seeder creates a default test user with the following credentials:

- **Email:** `john@example.com`
- **Password:** `password123`

---

## API Documentation

### Login Endpoint

- **URL:** `/api/login`
- **Method:** `POST`
- **Headers:**
  - `Content-Type: application/json`
  - `Accept: application/json`

#### Request Body
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

#### Responses

##### 1. Success Response (HTTP 200 OK)
Returned when valid credentials are provided. A personal access token is generated.
```json
{
  "status": true,
  "message": "Login successful",
  "token": "1|laravel_sanctum_token_value_...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

##### 2. Failure Response - Invalid Credentials (HTTP 401 Unauthorized)
Returned when correct fields are provided but credentials do not match.
```json
{
  "status": false,
  "message": "Invalid email or password"
}
```

##### 3. Failure Response - Validation Error (HTTP 422 Unprocessable Entity)
Returned when the email or password fails input validation rules.
```json
{
  "status": false,
  "message": "The email field is required.",
  "errors": {
    "email": [
      "The email field is required."
    ]
  }
}
```

---

## Testing with Postman

A Postman collection has been included in the root directory:
- [Laravel_Login_API.postman_collection.json](./Laravel_Login_API.postman_collection.json)

To use it:
1. Open Postman.
2. Click **Import** and select the JSON collection file.
3. Start the Laravel server using `php artisan serve`.
4. Run the requests to verify the endpoint behavior.
