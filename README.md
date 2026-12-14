🚌 BusFlow – Bus Management System

BusFlow is a web-based Bus Management System developed to simplify and digitize the process of bus searching, seat selection, ticket booking, and booking management.

The system provides separate interfaces for administrators and users. Users can search for available buses, select seats, book tickets, view their bookings, and download tickets. Administrators can manage buses, routes, users, and bookings through an administrative dashboard.

⸻

📌 Project Overview

The main objective of BusFlow is to provide an efficient, user-friendly, and organized platform for managing bus transportation and online ticket reservations.

The system reduces manual booking activities and makes the ticket reservation process easier for both passengers and administrators.

✨ Key Features

👤 User Module

* User Registration and Login
* Secure User Authentication
* Search Available Buses
* View Bus and Route Details
* Check Seat Availability
* Select Available Seats
* Book Bus Tickets
* View Booking History
* Download Tickets

🔐 Admin Module

* Admin Login and Authentication
* Admin Dashboard
* Manage Bus Details
* Manage Routes
* Manage User Accounts
* Manage Passenger Bookings
* View Booking Information

⚙️ General Features

* User-friendly Interface
* Responsive Web Design
* Database Integration
* Organized Project Structure
* Dynamic Data Management

⸻

🛠️ Technologies Used

Technology	Purpose
PHP	Backend Development
MySQL	Database Management
HTML5	Webpage Structure
CSS3	Styling and Layout
JavaScript	Frontend Interactivity
Bootstrap	Responsive UI Components
XAMPP	Local Development Server
Git & GitHub	Version Control and Project Hosting

⸻

📂 Project Structure

BusFlow-Bus-Management-System/
│
├── admin/
│   ├── bookings.php
│   ├── buses.php
│   ├── dashboard.php
│   ├── login.php
│   ├── logout.php
│   ├── routes.php
│   └── users.php
│
├── assets/
│   ├── css/
│   └── js/
│
├── database/
│   ├── bus_management_system.sql
│   └── seat_selection_migration.sql
│
├── includes/
│   ├── config.php
│   ├── footer.php
│   └── header.php
│
├── user/
│   ├── book.php
│   ├── download_ticket.php
│   ├── login.php
│   ├── logout.php
│   ├── my_bookings.php
│   ├── register.php
│   ├── search.php
│   ├── seat_availability.php
│   └── ticket.php
│
└── index.php

⸻

💻 Installation and Setup

Follow these steps to run BusFlow on your local computer.

Step 1: Install XAMPP

Download and install XAMPP on your computer.

Start the following services:

* Apache
* MySQL

Step 2: Clone the Repository

Open your terminal and execute:

git clone https://github.com/Nami-0512/BusFlow-Bus-Management-System.git

Step 3: Move Project Folder

Copy the project folder into the XAMPP htdocs directory.

Example:

C:\xampp\htdocs\BusFlow-Bus-Management-System

Step 4: Create Database

1. Open your browser.
2. Visit http://localhost/phpmyadmin
3. Create a database using the name configured in your project.
4. Select the Import option.
5. Import bus_management_system.sql from the database folder.
6. If required, run seat_selection_migration.sql after importing the main database.

Step 5: Configure Database Connection

Open:

includes/config.php

Update the database connection settings according to your local MySQL configuration.

Example:

$host = "localhost";
$username = "root";
$password = "";
$database = "bus_management_system";

Note: Use the actual database name and connection settings defined in your project.

Step 6: Run the Application

Open your browser and visit:

http://localhost/BusFlow-Bus-Management-System/

The BusFlow application should now be accessible locally.

⸻

📸 Application Screenshots

Screenshots of the application to demonstrate the user interface and system functionality.

1. Home Page

<!-- Add Home Page Screenshot Here -->

2. User Registration and Login

<!-- Add Login Screenshot Here -->

3. User Dashboard

<!-- Add User Dashboard Screenshot Here -->

4. Bus Search

<!-- Add Bus Search Screenshot Here -->

5. Seat Selection

<!-- Add Seat Selection Screenshot Here -->

6. Ticket Booking

<!-- Add Booking Screenshot Here -->

7. Download Ticket

<!-- Add Ticket Screenshot Here -->

8. Admin Dashboard

<!-- Add Admin Dashboard Screenshot Here -->

⸻

🎯 Project Objectives

* To develop a web-based bus reservation platform.
* To simplify the bus searching and ticket booking process.
* To provide convenient seat selection and availability checking.
* To maintain organized passenger and booking records.
* To provide administrators with efficient management facilities.
* To improve the overall efficiency of bus reservation management.

⸻

🔮 Future Enhancements

* Online Payment Gateway Integration
* Email and SMS Booking Notifications
* Real-Time Bus Tracking
* QR Code-Based Ticket Verification
* Customer Feedback and Rating System
* Advanced Booking Analytics
* Mobile Application Integration

⸻

🎓 Project Information

Details	Information
Project Name	BusFlow – Bus Management System
Project Type	Web-Based Application
Project Domain	Web Development
Frontend	HTML, CSS, JavaScript, Bootstrap
Backend	PHP
Database	MySQL
Development Environment	XAMPP
Version Control	GitHub

⸻

📄 License

This project is developed for educational and academic purposes.
