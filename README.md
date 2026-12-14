# **🚌 BusFlow – Bus Management System**

BusFlow is a web-based Bus Management System developed to simplify and digitize the process of bus searching, seat selection, ticket booking, and booking management.

The system provides separate interfaces for administrators and users. Users can search for available buses, select seats, book tickets, view their bookings, and download tickets. Administrators can manage buses, routes, users, and bookings through an administrative dashboard.

---

### **📌 Project Overview**

The main objective of BusFlow is to provide an efficient, user-friendly, and organized platform for managing bus transportation and online ticket reservations.

The system reduces manual booking activities and makes the ticket reservation process easier for both passengers and administrators.

### **✨ Key Features**

### **👤 User Module**

* User Registration and Login
* Secure User Authentication
* Search Available Buses
* View Bus and Route Details
* Check Seat Availability
* Select Available Seats
* Book Bus Tickets
* View Booking History
* Download Tickets

### **🔐 Admin Module**

* Admin Login and Authentication
* Admin Dashboard
* Manage Bus Details
* Manage Routes
* Manage User Accounts
* Manage Passenger Bookings
* View Booking Information

### **⚙️ General Features**

* User-friendly Interface
* Responsive Web Design
* Database Integration
* Organized Project Structure
* Dynamic Data Management

---

### **🛠️ Technologies Used**

Technology	Purpose
PHP	Backend Development
MySQL	Database Management
HTML5	Webpage Structure
CSS3	Styling and Layout
JavaScript	Frontend Interactivity
Bootstrap	Responsive UI Components
XAMPP	Local Development Server
Git & GitHub	Version Control and Project Hosting

---

### **📂 Project Structure**

| Folder / File | Description |
|---|---|
| **admin/** | Contains all administrative modules and functionalities. |
| admin/bookings.php | Manages and displays passenger booking records. |
| admin/buses.php | Manages bus information and details. |
| admin/dashboard.php | Displays the administrative dashboard and overview. |
| admin/login.php | Provides admin login functionality. |
| admin/logout.php | Handles admin logout functionality. |
| admin/routes.php | Manages bus routes and route information. |
| admin/users.php | Manages registered user information. |
| **assets/** | Stores frontend design and interactive resources. |
| assets/css/ | Contains CSS stylesheets for application design. |
| assets/js/ | Contains JavaScript files for frontend functionality. |
| **database/** | Contains database scripts and migration files. |
| database/bus_management_system.sql | Contains the main MySQL database structure and data. |
| database/seat_selection_migration.sql | Contains database changes related to seat selection. |
| **includes/** | Contains common configuration and reusable layout files. |
| includes/config.php | Handles database configuration and connection. |
| includes/footer.php | Contains the common footer section. |
| includes/header.php | Contains the common header section. |
| **user/** | Contains user-side modules and functionalities. |
| user/book.php | Handles bus ticket booking. |
| user/download_ticket.php | Allows users to download booked tickets. |
| user/login.php | Provides user login functionality. |
| user/logout.php | Handles user logout functionality. |
| user/my_bookings.php | Displays the user's booking history. |
| user/register.php | Allows new users to register. |
| user/search.php | Allows users to search for available buses. |
| user/seat_availability.php | Displays available and booked seats. |
| user/ticket.php | Displays ticket information. |
| index.php | Main entry point and homepage of the application. |

---

### **💻 Installation and Setup**

Follow these steps to run BusFlow on your local computer.

**Step 1: Install XAMPP**

Download and install XAMPP on your computer.

Start the following services:

* Apache
* MySQL

**Step 2: Clone the Repository**

Open your terminal and execute:

git clone https://github.com/Nami-0512/BusFlow-Bus-Management-System.git

**Step 3: Move Project Folder**

Copy the project folder into the XAMPP htdocs directory.

**Example:**

C:\xampp\htdocs\BusFlow-Bus-Management-System

**Step 4: Create Database**

1. Open your browser.
2. Visit http://localhost/phpmyadmin
3. Create a database using the name configured in your project.
4. Select the Import option.
5. Import bus_management_system.sql from the database folder.
6. If required, run seat_selection_migration.sql after importing the main database.

**Step 5: Configure Database Connection**

Open:

includes/config.php

Update the database connection settings according to your local MySQL configuration.

Example:

$host = "localhost";
$username = "root";
$password = "";
$database = "bus_management_system";

**Note: Use the actual database name and connection settings defined in your project.**

**Step 6: Run the Application**

Open your browser and visit:

http://localhost/BusFlow-Bus-Management-System/

The BusFlow application should now be accessible locally.

---

### **📸 Application Screenshots**

Screenshots of the application to demonstrate the user interface and system functionality.

**User Dashboard** 
<img width="1916" height="961" alt="Bg1" src="https://github.com/user-attachments/assets/db8908f8-a34f-43b1-9700-324d16d5e7f9" />
<img width="1897" height="957" alt="Bg2" src="https://github.com/user-attachments/assets/6538b20a-4129-4df2-bb07-72075778426c" />

**User Registration and Login Page**
<img width="1917" height="958" alt="User Registration page" src="https://github.com/user-attachments/assets/ea90b7e8-1eba-468e-9cb1-ca5c7b2f154b" />
<img width="1912" height="901" alt="User Login page" src="https://github.com/user-attachments/assets/001e50a0-f640-4d93-89fa-593deb328954" />

**Bus Search**
<img width="1915" height="960" alt="bus search option" src="https://github.com/user-attachments/assets/acfb01cc-b69c-4f50-b1e0-dc001dd325f0" />

**Seat Selection**
<img width="1917" height="950" alt="User seat selection" src="https://github.com/user-attachments/assets/23a2f584-8f8f-42ec-a44b-db542a87df53" />

**Ticket Booking**
<img width="1908" height="961" alt="User confirm booking" src="https://github.com/user-attachments/assets/cfbe75ed-c226-4ddc-8967-af41d138f114" />

**Download Ticket print and view**
<img width="1917" height="956" alt="User ticket print" src="https://github.com/user-attachments/assets/b7019527-0e46-4abb-bebc-68d8f9ae9b36" />
<img width="1908" height="937" alt="User ticket view" src="https://github.com/user-attachments/assets/66e97ce9-e676-41a4-bf2e-b204a7f17a12" />

**User Bookings**
<img width="1915" height="956" alt="User Bookings" src="https://github.com/user-attachments/assets/19f90788-3652-4757-9a19-443ba086c901" />

**Admin Login Page**
<img width="1917" height="960" alt="Admin Login page" src="https://github.com/user-attachments/assets/d9119c28-f911-4459-a9b4-fc59ade3d7eb" />

**Admin Dashboard**
<img width="1913" height="953" alt="Admin dashboard" src="https://github.com/user-attachments/assets/7580c76a-212b-4738-90be-d531c4639afd" />
<img width="1916" height="955" alt="Admin dashboard (2)" src="https://github.com/user-attachments/assets/1420e7cf-001f-4a48-b334-98bb1679db67" />

**Manage Routes**
<img width="1917" height="956" alt="manage routes" src="https://github.com/user-attachments/assets/b5871db8-daf3-418e-a363-150aa9f01a77" />

**Manage Buses**
<img width="1917" height="953" alt="manage buses" src="https://github.com/user-attachments/assets/bf3e701b-73a2-4fc2-b273-3fce042b2a5f" />

**Manage Bookings & Payments**
<img width="1917" height="962" alt="Manage bookings   payments" src="https://github.com/user-attachments/assets/dbfd2039-ffbb-4e0d-a6cc-3610fb59c32b" />

**Registered User**
<img width="1917" height="953" alt="Registered user" src="https://github.com/user-attachments/assets/897f8c2f-c588-48c2-9c1d-3db7a68aa488" />

---

### **🎯 Project Objectives**

* To develop a web-based bus reservation platform.
* To simplify the bus searching and ticket booking process.
* To provide convenient seat selection and availability checking.
* To maintain organized passenger and booking records.
* To provide administrators with efficient management facilities.
* To improve the overall efficiency of bus reservation management.

---

### **🔮 Future Enhancements**

* Online Payment Gateway Integration
* Email and SMS Booking Notifications
* Real-Time Bus Tracking
* QR Code-Based Ticket Verification
* Customer Feedback and Rating System
* Advanced Booking Analytics
* Mobile Application Integration

---

### **🎓 Project Information**

Details	Information
Project Name	BusFlow – Bus Management System
Project Type	Web-Based Application
Project Domain	Web Development
Frontend	HTML, CSS, JavaScript, Bootstrap
Backend	PHP
Database	MySQL
Development Environment	XAMPP
Version Control	GitHub

---

### **📄 License**

This project is developed for educational and academic purposes.
