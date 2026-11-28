# Laravel POS System — IT0049 Midterm Project

This is a Laravel 13 implementation of the attached Complete Point-of-Sale System requirements. It includes product, customer, and staff management; staff login; image uploads; sale recording with an inventory check; and sales history. GitHub repository and hosting steps are intentionally omitted.

## Requirements

- PHP 8.3 or newer, with PDO MySQL, Fileinfo, Mbstring, OpenSSL, and XML extensions enabled
- Composer 2
- MySQL or MariaDB
- A browser

The interface uses plain CSS and does not require Node.js or a frontend build step. The `vendor/` framework dependencies are not included in this source package; Composer installs them.

## Step-by-step setup on your computer

1. Extract this ZIP to a folder such as `laravel-pos-system` and open a terminal in that folder.
2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Make a local environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows Command Prompt, use `copy .env.example .env`.

4. Create a MySQL database named `laravel_pos` (or set a different name in `.env`). Then edit `.env` and set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` for your local MySQL account.
5. Set the local application encryption key:

   ```bash
   php artisan key:generate
   ```

6. Create the database tables and the initial staff account:

   ```bash
   php artisan migrate --seed
   ```

7. Make uploaded product images and avatars viewable by the local app:

   ```bash
   php artisan storage:link
   ```

8. Start Laravel's local development server:

   ```bash
   php artisan serve
   ```

9. Open `http://127.0.0.1:8000` and sign in. The default local seed account is username `admin`, password `ChangeMe123!`. Change this password after signing in using Staff → Edit. You can set `POS_ADMIN_USERNAME`, `POS_ADMIN_NAME`, and `POS_ADMIN_PASSWORD` in `.env` before running the seeder to choose different initial credentials. The seeder will not overwrite an existing username.

> The default account is for local setup only. Before seeding a production database, set a unique `POS_ADMIN_PASSWORD` in the host's secret environment variables. The production seeder rejects the sample password. Never commit `.env`; commit `.env.example` instead.

## Step-by-step: how each requirement is implemented

1. **Create the Laravel application structure.** `composer.json`, `artisan`, `bootstrap/app.php`, `public/index.php`, and `routes/` are the Laravel entry points. Composer downloads Laravel itself; the app-specific source files in this folder are already provided.
2. **Create the relational database.** The four timestamped files in `database/migrations/` create `users`, `products`, `customers`, and `sales`. `sales.product_id` and `sales.sold_by` keep their parent rows from being deleted; `sales.customer_id` becomes null when a customer is deleted. Products add `is_active` so they can be archived while preserving sale history.
3. **Define the model relationships.** `app/Models/` contains `Product`, `Customer`, `User`, and `Sale`. The sale belongs to one product, an optional customer, and the staff member who recorded it.
4. **Add staff authentication.** `LoginController` checks username and password using Laravel's session authentication, regenerates the session after login, and invalidates it on logout. The `auth` middleware wraps every dashboard and management route in `routes/web.php`; the login pages use `guest` middleware.
5. **Build product management.** `ProductController` and `resources/views/products/` provide product listing, add, edit, and archive/restore actions. Product fields are validated before they reach the database.
6. **Build customer management.** `CustomerController` and `resources/views/customers/` provide list, create, edit, and delete. Deleting a customer keeps the sale but removes its optional customer link.
7. **Build staff management.** `StaffController` and `resources/views/staff/` provide list, create, edit, and delete. Passwords are hashed with Laravel's `Hash` facade. The signed-in account, the final staff account, and staff members with recorded sales cannot be deleted.
8. **Handle image uploads safely.** Product images and staff avatars accept JPG, PNG, or WebP files up to 2 MB. Laravel validates the uploaded image; `store(..., 'public')` assigns a generated filename instead of trusting the original name. The `public` disk and `storage:link` make the saved image available to the Blade views.
9. **Record a sale and update stock together.** `SaleController::store` validates the product, optional customer, and positive quantity. It opens a database transaction, locks the product row, checks that the product is active and has enough stock, decreases stock, and creates the sale. If a check fails, the transaction is rolled back and the user sees an error.
10. **Show sales history.** `SaleController::index` loads the related product, customer, and staff records and shows quantity, total, and date in `resources/views/sales/index.blade.php`.
11. **Run the local application.** Follow steps 1–9 in the setup section, then use the navigation bar to manage records, record a sale, and review transaction history.

## Main project files

| Requirement | Main files |
| --- | --- |
| Authentication and protected routes | `app/Http/Controllers/Auth/LoginController.php`, `config/auth.php`, `routes/web.php` |
| Product CRUD and archive | `app/Http/Controllers/ProductController.php`, `app/Models/Product.php`, `resources/views/products/` |
| Customer CRUD | `app/Http/Controllers/CustomerController.php`, `app/Models/Customer.php`, `resources/views/customers/` |
| Staff CRUD and password hashing | `app/Http/Controllers/StaffController.php`, `app/Models/User.php`, `resources/views/staff/` |
| Record sale and inventory update | `app/Http/Controllers/SaleController.php`, `app/Models/Sale.php`, `resources/views/sales/create.blade.php` |
| Sales history | `resources/views/sales/index.blade.php` |
| Database setup and starter account | `database/migrations/`, `database/seeders/` |
| Image storage | `config/filesystems.php`, product and staff controllers, `public/storage` symlink |

## Notes about the schema and workflow

- The supplied schema is preserved, with Laravel `created_at` and `updated_at` timestamps. It adds `is_active` to products to support the assignment's “delete (or archive)” option without breaking historical sales.
- This version records one product per sale row, matching the supplied `sales` table structure.
- The stock check is enforced in the server-side transaction even though the sale form also displays the current stock. The browser display is only a convenience; the database check is authoritative.
- Uploaded files are kept under `storage/app/public/products` and `storage/app/public/avatars`; only generated paths are stored in the database.
