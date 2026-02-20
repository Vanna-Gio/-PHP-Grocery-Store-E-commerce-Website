# PHP Grocery Store E-commerce Website

This is a full-featured e-commerce website for a grocery store, built with vanilla PHP. It includes a complete customer-facing storefront and a comprehensive admin panel for managing the store.

## Overview

The project is a simple online shopping platform where users can browse products, add them to a cart and wishlist, and place orders. It features a complete user authentication system and an admin panel to manage products, users, and orders.

## Features

### Customer-Facing Features
- **User Authentication:** Secure user registration and login system.
- **Profile Management:** Users can update their profile information.
- **Product Browsing:** View all products or shop by category (Fruits, Meat, Vegetables, Fish).
- **Product Search:** Search for specific products.
- **Product Details:** View detailed information for each product.
- **Wishlist:** Add or remove items from a personal wishlist.
- **Shopping Cart:** Add, remove, and manage items in the shopping cart.
- **Checkout Process:** Secure checkout to place orders.
- **Order History:** Users can view their past orders.
- **Contact Form:** A form for users to send messages to the admins.

### Admin Panel Features
- **Dashboard:** An overview of the store's statistics.
- **Product Management:** Add, update, and delete products.
- **Order Management:** View and manage customer orders.
- **User Management:** View and manage registered users.
- **Messages:** Read and reply to messages sent via the contact form.
- **Admin Profile:** Update the admin's own profile.

## Technologies Used

- **Backend:** PHP
- **Frontend:** HTML, CSS, JavaScript
- **Database:** MySQL (via PDO)

## Setup and Installation

To run this project locally, you will need a local server environment like XAMPP, MAMP, or similar.

1.  **Prerequisites:**
    *   A web server (Apache)
    *   PHP
    *   MySQL Database

2.  **Clone the Repository:**
    ```bash
    git clone <repository-url>
    ```
    Or download the project files and extract them.

3.  **Place Files in Server Root:**
    Move the entire project folder into your web server's document root directory (e.g., `htdocs` for XAMPP).

4.  **Database Setup:**
    *   Open your database management tool (like phpMyAdmin).
    *   Create a new database and name it `shop_db`.
    *   You will need to have a `.sql` file with the table structures. Import this file into the `shop_db` database. (Note: The SQL file is not included in this project, you would need to create it based on the queries in the code).

5.  **Configure Database Connection:**
    *   Open the `config.php` file.
    *   Ensure the database credentials match your environment. The default configuration is:
      ```php
      $db_name ="mysql:host=localhost;dbname=shop_db";
      $username = "root";
      $password = "";
      $conn = new PDO($db_name, $username, $password);
      ```
    *   Modify the `$username` and `$password` if they are different for your setup.

6.  **Run the Project:**
    *   Start your Apache and MySQL services from your local server control panel.
    *   Open your web browser and navigate to `http://localhost/Projectphp/`.

## Usage

- **User Access:** Navigate to `http://localhost/Projectphp/home.php` to access the main site. You can register a new account or log in with an existing one.
- **Admin Access:** To access the admin panel, you'll need to have a user with `user_type` set to `admin` in your `users` database table. Log in with that account and navigate to `http://Projectphp/admin_page.php`.
