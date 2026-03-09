Pharmahub 
Web-Based Pharmacy Medicine Delivery System

Pharmahub is a **web-based pharmacy management and medicine delivery platform** designed to simplify how customers search for medicines, place orders, and communicate with pharmacies online.

The system provides an intuitive interface for **customers and administrators**, enabling efficient medicine browsing, order placement, and inventory management.

Digital pharmacy platforms allow patients to **order medications online and receive them at home**, improving accessibility and saving time for customers who need regular prescriptions or healthcare products. ([App Store][1])

Project Overview

Pharmahub was developed to address common challenges in traditional pharmacy systems, including:

* Limited access to pharmacy services online
* Inefficient inventory management
* Manual order processing
* Difficulty accessing medicine information

The system provides a **centralized web application** where customers can browse medicines, place orders, and interact with pharmacies digitally.

Features

Customer Features

* User Registration and Login
* Browse Available Medicines
* View Detailed Medicine Information
* Add Medicines to Cart
* Place Medicine Orders
* Contact Pharmacy for inquiries

Admin Features

* Manage Medicine Inventory
* Approve or Process Orders
* Manage User Accounts
* Monitor system activity



# 🏗 System Architecture

Pharmahub follows a typical client–server web architecture:

User (Browser)
      │
      ▼
Frontend Interface
(HTML, CSS, JavaScript)
      │
      ▼
Backend Server
(PHP / Server Logic)
      │
      ▼
Database
(MySQL)

Components

| Component | Description                                               |
| --------- | --------------------------------------------------------- |
| Frontend  | User interface where customers interact with the platform |
| Backend   | Handles business logic and application processing         |
| Database  | Stores users, medicines, orders, and system data          |


Technologies Used

| Technology     | Purpose                    |
| -------------- | -------------------------- |
| HTML5          | Structure of the web pages |
| CSS3           | Styling and layout         |
| JavaScript     | Client-side interactions   |
| PHP            | Backend logic              |
| MySQL          | Database management        |
| Apache / XAMPP | Local development server   |
| Git            | Version control            |

 Project Structure

Example folder structure:

Pharmahub
│
├── css/
│   └── styles.css
│
├── js/
│   └── script.js
│
├── images/
│
├── includes/
│   ├── config.php
│   ├── header.php
│   └── footer.php
│
├── admin/
│   ├── dashboard.php
│   ├── manage-users.php
│   └── manage-medicines.php
│
├── user/
│   ├── login.php
│   ├── register.php
│   └── cart.php
│
└── index.php


These diagrams illustrate how users interact with the system and how the internal components communicate.

 Installation

Follow these steps to run the project locally.

1️⃣ Clone the Repository

bash
git clone https://github.com/AbrahamOssom/Pharmahub.git
2️⃣ Move Project to Web Server

Place the folder inside:

xampp/htdocs/

Example:

C:/xampp/htdocs/pharmahub
3️⃣ Start Local Server

Start the following services in XAMPP Control Panel

* Apache
* MySQL
4️⃣ Import Database

1. Open phpMyAdmin
2. Create a new database
pharmahub


3. Import the provided `.sql` file

5️⃣ Run the Application

Open your browser and go to:

http://localhost/pharmahub


(Add screenshots inside a `/screenshots` folder and link them here)

 User Roles

| Role     | Permissions                         |
| -------- | ----------------------------------- |
| Customer | Browse medicines, place orders      |
| Admin    | Manage inventory, users, and orders |

📈 Future Improvements

Planned enhancements include:

* Online payment integration
* Real-time order tracking
* Prescription upload
* Email and SMS notifications
* Mobile responsive improvements
* API integration with pharmacies

 Contributing

Contributions are welcome.

Steps to contribute:

1. Fork the repository
2. Create a new branch

git checkout -b feature-name


3. Commit your changes

git commit -m "Added new feature"

4. Push the branch

git push origin feature-name

5. Open a Pull Request

📄 License

This project is licensed under the MIT License.

👤 Author

Abraham Ossom

GitHub:
[https://github.com/AbrahamOssom](https://github.com/AbrahamOssom)



[1]: https://apps.apple.com/ng/app/pharmahub/id6468561422?utm_source=chatgpt.com "‎Pharmahub App - App Store"
