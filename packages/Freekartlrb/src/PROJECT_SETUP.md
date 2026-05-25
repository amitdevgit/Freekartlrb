# Laravel CRUD Setup

Project folder: `laravel_crud`  
Database: `corephp_db`

## Features

- Register
- Login
- Logout
- Add Item
- Edit Item
- Delete Item
- Change Password

## Run

1. Make sure MySQL database `corephp_db` exists.
2. Update DB username/password in `.env` if needed.
3. Run migrations:
   ```bash
   php artisan migrate
   ```
4. Start server:
   ```bash
   php artisan serve
   ```
5. Open:
   `http://127.0.0.1:8000`

Note: if `users` and `items` tables already exist from the Core PHP project, migration will skip recreating them and still run remaining Laravel migrations.

