# Counter POS TFA8

Counter POS is a Laravel point-of-sale account workspace carried forward from TA7. TFA8 refactors customer and user account management into Laravel resource controllers and adds session-based authentication with Breeze-compatible login and registration screens.

## TFA8 requirements covered

- `Route::resource('customers', CustomerController::class)` and `Route::resource('users', UserController::class)` are defined in `routes/web.php`.
- Customer and user controllers use Laravel's conventional `index`, `create`, `store`, `show`, `edit`, `update`, and `destroy` methods.
- Customer and user resource routes are grouped behind the `auth` middleware.
- Login, logout, registration, CSRF protection, session regeneration, rate limiting, and password hashing are implemented in the Breeze-style auth flow.
- Logged-out visitors are redirected to `/login` when they open `/customers` or `/users`.
- Authenticated users can create, view, edit, and delete customer and user records.
- SQLite migrations and a seeder are included. The seeder creates a predictable demo account for verification.

## Requirements

- PHP 8.2 or newer
- Composer 2
- PHP extensions: Fileinfo, GD, Mbstring, and PDO SQLite

No Node.js build is required for this version; the interface uses the checked-in stylesheet in `public/css/app.css`.

## Run on Windows

From the folder containing `artisan`:

```powershell
composer install
php scripts/setup.php
php artisan serve --host=127.0.0.1 --port=8000
```

Then open <http://127.0.0.1:8000>.

The setup script creates `.env` when needed, generates the application key, runs migrations, seeds sample data, and creates the public storage link. The included `setup-windows.bat` runs the same workflow on Windows.

## Screenshots

<img width="848" height="715" alt="Screenshot 2026-11-30 231715" src="https://github.com/user-attachments/assets/3936b748-b517-4d2b-9816-a9e16d576378" />
<img width="906" height="618" alt="Screenshot 2026-11-30 231732" src="https://github.com/user-attachments/assets/25341172-faae-413b-97cf-5f5085371e2b" />
<img width="880" height="571" alt="Screenshot 2026-11-30 231803" src="https://github.com/user-attachments/assets/99c3cec6-4f55-4727-9712-f688291d6e24" />
<img width="907" height="665" alt="Screenshot 2026-11-30 231858" src="https://github.com/user-attachments/assets/81290867-b151-462d-a9dc-e3d164aa1209" />




## Demo login

Use the seeded administrator account for the access-control check:

- Email: `admin@counterpos.test`
- Password: `password`

You can also use the registration page to create another active Cashier account. Registration generates a unique username from the registrant's name.

## Route map

| Method | URL | Access | Purpose |
| --- | --- | --- | --- |
| GET | `/` | Public | Home dashboard |
| GET | `/about` | Public | Project information |
| GET | `/login` | Guest | Sign-in form |
| POST | `/login` | Guest | Authenticate a user |
| GET | `/register` | Guest | Registration form |
| POST | `/register` | Guest | Create and sign in a user |
| POST | `/logout` | Authenticated | End the session |
| Resource routes | `/customers/*` | Authenticated | Customer account CRUD |
| Resource routes | `/users/*` | Authenticated | User account CRUD |

## Verification checklist

1. Open `/customers` in a private window. Laravel should redirect to `/login`.
2. Sign in with the demo account above.
3. Open Customers and Users. Both protected directories should load normally.
4. Create and edit one customer, then open its View page.
5. Create and edit one user, then open its View page.
6. Confirm that the navigation shows the signed-in user's name and a Sign out button.
7. Sign out and verify that protected routes redirect to `/login` again.

Run the included integration checks with:

```powershell
composer test
```

## Project structure

- `routes/web.php` - public pages, auth middleware, and both resource route registrations
- `routes/auth.php` - login, registration, and logout routes
- `app/Http/Controllers/CustomerController.php` - customer resource controller
- `app/Http/Controllers/UserController.php` - user resource controller
- `app/Http/Controllers/Auth/` - authenticated session and registration controllers
- `app/Http/Requests/Auth/LoginRequest.php` - throttled login validation
- `resources/views/auth/` - login and registration screens
- `database/migrations/` - users, customers, and avatar schema
- `database/seeders/DatabaseSeeder.php` - sample accounts and demo credentials

## Submission notes

Commit the raw project files, migrations, seeders, and the generated `composer.lock` to GitHub. Do not commit `.env`, `vendor/`, the local SQLite database, or uploaded avatar files. For a hosted submission, configure `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=file`, and `CACHE_STORE=file` on the hosting service.

### Push to a new GitHub repository

Create an empty GitHub repository without adding a README, `.gitignore`, or license. After extracting this project, run:

```powershell
git init -b main
git add .
git commit -m "Complete TFA8 resource controllers and authentication"
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPOSITORY.git
git push -u origin main
```

Replace the remote URL with the repository you create for TA8.

## References

- Laravel resource controllers: <https://laravel.com/docs/12.x/controllers#resource-controllers>
- Laravel starter kits: <https://laravel.com/docs/12.x/starter-kits>
- Laravel authentication: <https://laravel.com/docs/12.x/authentication>
- Laravel route middleware: <https://laravel.com/docs/12.x/routing#route-group-middleware>
