# 🛒 Business Management System

Welcome to the **Business Management System**! 🚀 

This is a comprehensive, yet easy-to-use web-based application built with **Core PHP** and **MySQL**. It is designed to help small and medium-sized businesses manage their day-to-day operations seamlessly. From tracking inventory and sales to managing customer credit and generating insights, this system has got you covered!

## ✨ Key Features

Here is what this system can do for your business:
- **📦 Inventory Management:** Keep track of your products, categories, and stock quantities easily.
- **🛍️ Sales & Invoicing:** Process sales quickly, supporting both 'Cash' and 'Credit' payments.
- **👥 Customer Management:** Manage your customer base and keep an eye on their credit ledgers.
- **🚚 Supplier & Purchase Tracking:** Record purchases from suppliers and monitor total costs.
- **💸 Expense & Loan Tracking:** Record daily business expenses and keep track of loans efficiently.
- **📊 Reporting:** Get a clear overview of your business performance.
- **🔐 Secure Access:** Role-based access control with 'Admin' and 'Staff' accounts.

## 🛠️ Technology Stack

- **Backend:** Core PHP (using PDO for secure database interactions)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Bootstrap 5 (for a responsive, modern UI)

## 🚀 Getting Started

Follow these simple steps to get the project up and running on your local machine.

### Prerequisites
Make sure you have a local server environment installed, such as:
- [XAMPP](https://www.apachefriends.org/index.html)
- [WAMP](https://www.wampserver.com/en/) or [MAMP](https://www.mamp.info/)

### Installation

1. **Clone the repository:**
   Clone this project into your local server's root directory (e.g., `htdocs` for XAMPP).
   ```bash
   git clone <your-repository-url>
   ```

2. **Access the Setup Page:**
   Open your web browser and navigate to the setup file. Make sure your local server is running!
   ```text
   http://localhost/business-management-system/setup.php
   ```
   *(Note: Adjust the folder name in the URL if your project folder is named differently. E.g., `http://localhost/personl-menagment-system/setup.php`)*

3. **Install the Database:**
   Click the **"Install Database"** button on the setup page. This will automatically create the required database (`business_management`) and set up all the necessary tables.

4. **Log In:**
   Once setup is complete, you can log in to the system using the default admin credentials:
   - **Username:** `admin`
   - **Password:** `password`

   ⚠️ *Please make sure to change your admin password after logging in for the first time!*

## 📁 Project Structure

Here is a quick look at how the project is organized:

- `assets/` - Contains styles, scripts, and other assets.
- `auth/` - Handles user login and authentication.
- `includes/` - Reusable components like headers, footers, and database connections.
- `modules/` - All the core features of the system (sales, products, customers, suppliers, expenses, loans, reports).
- `setup.php` - One-click installation script for setting up the database.
- `database.sql` - The raw database schema and default SQL data.

## 🤝 Contributing

Contributions are always welcome! If you have any ideas, suggestions, or bug reports, feel free to open an issue or submit a pull request. Let's make this project even better together.

## 📄 License

This project is open-source and available under the MIT License.
