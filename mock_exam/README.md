# Product Management CRUD App

A simple PHP + MySQL product management application using PDO.

## Features
- Create products
- View all products
- Edit products
- Delete products
- Prepared statements for data-changing queries
- Escaped output using htmlspecialchars()

## Files
- `index.php` - list products (Read)
- `add.php` - add a product (Create)
- `edit.php` - edit a product (Update)
- `delete.php` - delete a product (Delete)
- `db.php` - PDO database connection
- `config.php` - database credentials (not committed to GitHub)
- `database.sql` - database and table setup
- `style.css` - page styling

## Setup
1. Open phpMyAdmin.
2. Import `database.sql` or run its SQL statements.
3. Edit `config.php` with your database host, database name, username and password.
4. Open `index.php` through your PHP server.

## Important
Do not upload `config.php` to GitHub. The `.gitignore` file excludes it. Create `config.php` separately on the college server using the credentials provided there.
