# KARI

**KARI** is a short-term rental web application built with PHP, MySQL, and Tailwind CSS. Travelers can browse stays, manage wishlists, book reservations, and leave reviews; hosts can publish, update, and delete property listings from a dedicated dashboard.

## Features

- **Authentication & Roles**: Sign up and log in as a **Traveler** or **Host**, with password hashing (`password_hash` / `password_verify`) and PHP session management.
- **Property Browsing & Details**: Home grid of available listings and detailed property pages showing host info, pricing, ratings, and reviews.
- **Reservations**: Travelers can book stays with check-in/check-out dates and cancel reservations from their Trips page.
- **Wishlists (Favorites)**: Add or remove rentals from favorites and view all saved properties.
- **Reviews & Ratings**: Leave star ratings and comments on rentals with live average rating and review count.
- **Host Dashboard**: Create, edit, and delete rental listings with image uploads.
- **Auto-Initialized Database**: Schema tables are created automatically on the first PDO connection if they do not already exist (`src/Database.php`), so deployments against an empty MySQL database work out of the box.

## Tech Stack

- **Backend**: PHP 8.2+ (OOP, PDO)
- **Database**: MySQL 8.0
- **Frontend**: HTML5, Tailwind CSS (CDN), Material Symbols, Plus Jakarta Sans
- **Containerization**: Docker & Docker Compose (`php:8.2-apache`, `mysql:8.0`)

## Project Structure

```text
KARI/
├── config/
│   └── database.php          # DB config (reads env vars with local defaults)
├── controllers/              # Form handlers (auth, rentals, reservations, reviews, favorites)
├── diagrammes/               # PlantUML use-case and class diagrams
├── images/                   # Uploaded rental images
├── src/
│   ├── Database.php          # PDO connection + idempotent schema initialization
│   ├── User.php              # Base user model (register, login, profile update)
│   ├── traveler.php          # Traveler model
│   ├── host.php              # Host model
│   ├── rentale.php           # Rental model (CRUD, images, ratings)
│   ├── reservation.php       # Reservation model
│   ├── review.php            # Review model
│   ├── favorite.php          # Favorite/wishlist model
│   └── db.sql                # Full SQL schema
├── view/                     # PHP views styled with the Walnut & Sand theme
├── index.php                 # Redirects / to /view/home.view.php
├── Dockerfile
├── docker-compose.yml
└── .dockerignore
```

## Quick Start (Docker)

1. Clone the repository:
   ```bash
   git clone https://github.com/abderrahim-ghmouch/KARI.git
   cd KARI
   ```

2. Build and start the containers:
   ```bash
   docker compose up --build
   ```

3. Open the app in your browser:
   ```text
   http://localhost:8080
   ```

## Environment Variables

Configure database credentials with the following environment variables (defaults shown):

| Variable | Default | Description |
| --- | --- | --- |
| `DB_HOST` | `localhost` (`db` in Compose) | MySQL host |
| `DB_NAME` | `KARI` | Database name |
| `DB_USER` | `abdo` | Database username |
| `DB_PASS` | `abdoabdo` | Database password |

## Database Schema

Tables created automatically by `src/Database.php` and defined in `src/db.sql`:

- `USERS` — user accounts and roles (`traveler`, `host`, `admin`)
- `Rental` — property listings linked to `USERS`
- `RESERVATION` — bookings with dates, total price, and status (`confirmed`, `canceled`, `pending`)
- `reviews` — ratings and comments per rental
- `favorites` — unique `(user_id, rental_id)` wishlist entries

## Running Without Docker

1. Import `src/db.sql` into your MySQL server (or create the database and let `src/Database.php` create the tables).
2. Update `config/database.php` or export `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`.
3. Start the built-in PHP server from the project root:
   ```bash
   php -S localhost:8000
   ```
4. Visit `http://localhost:8000`.
