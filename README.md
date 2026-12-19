# Food Fusion

Food Fusion is a PHP web application for discovering and sharing recipes and food-related knowledge. Visitors can explore recipes, community posts, culinary guides, and educational resources. Registered users can manage a profile and contribute content; administrators have a dashboard for managing users and site content.

> **Project type:** This repository is a PHP/MySQL web application, not a Go backend.

## What the application includes

- Recipe browsing, search, categories, and recipe details.
- User registration, login, and profile management.
- Community posts that signed-in users can create and manage.
- Culinary and education resource libraries.
- A contact form and an admin area for managing users, recipes, categories, posts, resources, and contact messages.
- A MySQL schema for accounts, recipes, posts, resources, and contact messages.

## Technology

- PHP with PDO for database access.
- MySQL or a compatible MariaDB server.
- Apache URL rewriting for the application routes.
- JavaScript and CSS source bundled with esbuild. The JavaScript dependencies include Alpine.js, Axios, Day.js, and Quill.

## Run locally with XAMPP

The checked-in setup notes target XAMPP on Windows. The same requirements apply to other local Apache/PHP/MySQL environments, with paths adjusted for your setup.

1. Create a database named `foodfusion` in phpMyAdmin (or your MySQL client).
2. Select that database and run [`database/migrations/base_schema.sql`](database/migrations/base_schema.sql).
3. Place the project at `htdocs/foodfusion` (for example, `C:\xampp\htdocs\foodfusion`).
4. In `configs.php`, keep `$is_production = false` for local development and set `$xamp_project_folder_name` to the project path under the web root, such as `/foodfusion`.
5. Set the root `.htaccess` `RewriteBase` to the same path. For the example above, use `RewriteBase /foodfusion`.
6. Update the database host, username, password, and database name in `configs.php` to match your local MySQL setup. The checked-in values assume a local `root` account with no password.
7. From the project directory, optionally install the JavaScript packages and rebuild the frontend assets:

   ```sh
   npm ci
   npm run build
   ```

8. Open `http://localhost/foodfusion` in your browser.

To populate sample records during local development, visit `/debug` and use the populate action once. **Do not expose development or population tools on a production site.**

## Admin access

For local testing, the original setup notes describe registering a normal account and changing its `role` to `admin` in the `users` table. Only promote an account you control. Do not use this manual shortcut as a production admin-provisioning process.

## Project layout

```text
public/                 Web entry point and published assets
src/                    Controllers, models, middleware, and services
  auth/                 Authentication and user management
  community/            Community posts
  core/                 Routing, database, uploads, sessions, and middleware
  culinary_resource/    Culinary resource pages and administration
  education_resource/   Education resource pages and administration
  receipe/              Recipe and category pages and administration
views/                  PHP page templates, layouts, CSS, and JavaScript source
database/migrations/    Initial database schema
configs.php             Application and local database configuration
router.php              Route declarations
```

The request entry point is `public/index.php`; it loads the shared application code and route definitions before dispatching the request. Frontend source lives in `views/css` and `views/js`; `npm run build` writes the bundled files under `public/assets`.

## Deployment notes

- Replace the local database settings and configure production URLs and paths before deployment.
- Do not deploy with development defaults, real secrets committed in `configs.php`, or public access to `/debug` and the sample-data population route.
- Serve the application over HTTPS and ensure the web server can write to the configured upload directory.
