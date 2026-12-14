# Maison Penthouse

A small Laravel property showcase and listing manager with local authentication.

## Requirements

- PHP 8.1
- Composer 2
- MySQL 8
- Laragon

The frontend uses local CSS and JavaScript, so no npm build is required.

## Run locally

1. Create a MySQL database named \`tugas_laravel_praktek\`.
2. Copy \`.env.example\` to \`.env\` if needed, then set your MySQL username and password.
3. Install the Laravel 10 dependencies:

   \`\`\`powershell
   composer install --no-dev --no-security-blocking
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   \`\`\`

4. Open the local URL shown by Artisan. Register an account to manage your own listings.

Composer blocks the Laravel 10 dependency line because it is out of security support. The command above bypasses that Composer block for this local practice project. Do not deploy this dependency set publicly; update the PHP runtime and Laravel version before deployment.

## Features

- Public Maison Penthouse landing page and published property detail pages
- Registration, login, session regeneration, logout, and throttled login/register routes
- Authenticated dashboard and owner-scoped property CRUD
- Draft and published listing states, featured listings, validation, and pagination
- Local Clash Display, Melodrama, Dancing Script, and Bevellier fonts with their licenses
- Fade and stagger entrance motion, hover and click feedback, smooth scrolling, and reduced-motion support
