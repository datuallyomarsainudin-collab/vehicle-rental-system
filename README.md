# Vehicle Rental Information System

Prepared by: Datu Allyomar G. Sainudin

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: vehicle_rental_db
Main table: rentals

## Setup
1. Place the project folder in the local web server's document root (for example, `htdocs` in XAMPP).
2. Import `database.sql` (phpMyAdmin: Import tab, choose the file, click Go). It creates the database, the table, and four fictional sample records.
3. Open `config.php` and set the local credentials and the database name (`$dbName = 'vehicle_rental_db';`). The defaults are user `root` with an empty password.
4. Open the local URL below.

## Local URL
http://localhost/vehicle-rental-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation.

- Sample record from the case: Customer Name: Avery Tan; Vehicle Plate: ABC-1234; Rental Start: 2026-11-10; Return Date: 2026-11-12.
- All fields are required; whitespace-only values are rejected.
- Forms use `novalidate` so that every rule is enforced and shown by PHP, even if the browser would block the input first.
- Deletion shows a confirmation page first; the record is removed only after the POST "Confirm Delete".
- A missing, invalid, or nonexistent ID shows "Record not found" with a Back link.
