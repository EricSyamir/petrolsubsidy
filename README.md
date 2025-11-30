# Fuel Subsidy Management System

This is a web-based Fuel Subsidy Management System for Malaysian citizens, gas station attendants, and government administrators.

## Features

- Citizen registration and login
- Vehicle registration
- Subsidy balance and eligibility status management
- Transaction processing with QR code
- Fraud detection
- Admin panel for managing users, stations, and fraud logs

## Technical Stack

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL

## Setup

1.  **Database:**
    -   Open `db.php` and enter your MySQL database credentials (username and password).
    -   Open the application in your browser and navigate to `create_tables.php` to create the necessary tables in your database.

2.  **Database Update:**
    -   After creating the initial tables, navigate to `update_tables.php` to add password columns to the `attendants` and `admins` tables.

3.  **Admin:**
    -   Navigate to `admin/register.php` to create a new admin account.

4.  **Gas Stations and Attendants:**
    -   Log in as an admin to add gas stations and attendants with passwords.

5.  **Citizen:**
    -   Citizens can register and log in to the system.

## How to Use

-   **Citizen:**
    -   Register a new account.
    -   Log in with your MyKad number.
    -   View your subsidy balance, eligibility status, and transaction history.
    -   Generate a QR code for fuel purchase.
-   **Attendant:**
    -   Log in with your attendant ID and password.
    -   Scan the citizen's QR code.
    -   Enter the transaction amount and process the transaction.
-   **Admin:**
    -   Log in with your admin name and password.
    -   Manage citizens (search, edit eligibility and subsidy balance), vehicles, gas stations, and attendants.
    -   View all transactions (search by citizen or station).
    -   View fraud logs.
