# Typica Coffee

Typica Coffee is a PHP and MySQL web application for Ethiopian coffee
pre-orders. Customers can browse coffee products, manage an account balance,
submit pre-orders, and review their transactions.

The application displays estimated yields that may vary with market conditions.
These estimates are not guaranteed.

## Features

- Customer registration, login, and session-based account pages.
- Browse active coffee products and submit pre-orders using the account balance.
- Submit deposit requests with a receipt image for verification.
- Record withdrawals and view transaction history and statuses.
- CSRF tokens on account and transaction forms.

## Technology

- PHP with MySQLi
- MySQL
- HTML and CSS

## Requirements

- XAMPP or another local PHP and MySQL environment
- PHP with the MySQLi extension enabled
- MySQL

## Run locally with XAMPP

1. Copy the project folder into XAMPP's `htdocs` directory.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Create and seed the database by importing `setup.sql` in phpMyAdmin. The
   script creates the `typica_coffee_db` database and sample coffee products.
4. If needed, update the host, username, password, and database name in
   `config/database.php` to match your local MySQL settings.
5. Open `http://localhost/Typica%20coffee/` in your browser. If you rename the
   folder, update the URL to match.

## Project structure

```text
assets/css/    Stylesheets
config/        Database connection and application constants
includes/      Authentication, CSRF, and shared helper functions
modules/       User, product, preorder, and transaction logic
views/         Application pages
index.php      Front controller
setup.sql      Database schema and sample products
```

## Important notes

- Deposit requests are recorded as pending until they are verified. This
  project does not include an online payment gateway.
- Product yield estimates are subject to market and production conditions and
  must not be treated as guaranteed returns.
- Review the database credentials and financial configuration before deploying
  the application outside a local development environment.
  
