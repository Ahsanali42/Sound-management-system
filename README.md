# SOUND Group Entertainment Portal

A PHP + MySQL based entertainment portal where users can listen to music, watch videos, and leave ratings and reviews.

## Features
- Admin panel for managing music, videos, categories, and users
- User registration, login, and profile management
- Search, rate, and review music/videos
- Responsive UI with Bootstrap

## Setup Instructions
1. **Clone or copy the project to your XAMPP `htdocs` directory.**
2. **Create a MySQL database** (e.g., `sound_portal`).
3. **Import the SQL schema:**
   - Open phpMyAdmin
   - Create a new database (e.g., `sound_portal`)
   - Import `sound_portal.sql` from the project root
4. **Configure database connection:**
   - Edit `includes/db.php` with your MySQL credentials
5. **Start Apache and MySQL in XAMPP.**
6. **Access the portal:**
   - Go to `http://localhost/cursor/` in your browser

## Folder Structure
- `admin/` - Admin panel files
- `user/` - User panel files
- `includes/` - Common PHP includes (DB, auth, header, footer, etc.)
- `uploads/` - Uploaded music, videos, and images
- `sound_portal.sql` - Database schema and sample data

## Default Admin Login
- Email: `admin@soundgroup.com`
- Password: `admin123` (set your own hash in the DB) 