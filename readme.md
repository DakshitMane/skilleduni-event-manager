# SkilledUni - Event Manager Module

## Overview
This module was developed during my AI Engineer Internship at Pleximus Inc. It allows school admins to create and manage events (holidays, exams, meetings) within the SkilledUni ERP system.

## Tech Stack
- **Backend:** PHP 8.2, Laravel 11
- **Database:** MySQL
- **Frontend:** Blade, Tailwind CSS

## Features
- CRUD operations for Events (Create, Read, Update, Delete).
- Validation: Ensures `end_date` is greater than or equal to `start_date`.
- Filtering: Filter events by type (Holiday, Exam, etc.).

## How to Run Locally
1. Clone the repository.
2. Run `composer install`.
3. Copy `.env.example` to `.env` and configure your database.
4. Run `php artisan migrate`.
5. Run `php artisan serve`.