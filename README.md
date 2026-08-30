# 🚌 Green Shuttle Transit System

A full-stack, role-based web application designed to manage university transportation, daily scheduling, and special event rides.

## 🌟 Features
* **Role-Based Portals:** Dedicated UI for Students, Drivers, and Admins.
* **Event Ride Module:** Schedule and book one-off fleets for batch trips.
* **Live Capacity Tracking:** Real-time seat availability and passenger manifests for drivers.
* **Automated Notifications:** PHPMailer integration for immediate booking confirmations.
* **Feedback System:** Built-in trip rating and review module.

## 🛠️ Tech Stack
* **Frontend:** HTML5, CSS3, JavaScript (Glassmorphism UI)
* **Backend:** PHP 8
* **Database:** MySQL

## 🚀 How to Run Locally
1. Clone this repository.
2. Move the folder to your local server document root (e.g., `htdocs` for XAMPP).
3. Import the `green_shuttle_db.sql` file into your MySQL database using phpMyAdmin.
4. Update the database credentials in `db.php` if necessary.
5. Navigate to `localhost/green_shuttle/login.php` to access the system.