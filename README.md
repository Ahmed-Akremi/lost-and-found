# Lost and Found

A web-based Lost and Found application built with PHP. This system allows users to report lost items, search for found items, and manage their listings.

## Features

- **User Authentication:** Sign up, log in, and manage your profile.
- **Item Management:** Post new lost or found items, edit details, and delete listings.
- **Search:** Search for items easily.
- **Status Tracking:** Mark items as recovered once they are found and returned.
- **Dashboard:** View and manage all your reported items in one place.

## Tech Stack

- **Backend:** PHP
- **Frontend:** HTML, CSS

## Setup Instructions

1. Clone the repository to your local server environment (e.g., XAMPP, WAMP, LAMP):
   ```bash
   git clone https://github.com/Ahmed-Akremi/lost-and-found.git
   ```
2. Set up your web server to serve the project directory.
3. Import the necessary database schema (if a `.sql` file is provided or check `includes/db.php` for details).
4. Update `includes/db.php` with your local database credentials.
5. Open the project in your web browser.

## Project Structure

- `dashboard.php` - User dashboard for managing items
- `post_item.php` - Report a new lost or found item
- `search_items.php` - Search through reported items
- `mark_recovered.php` - Update the status of an item to recovered
- `login.php` / `signup.php` / `logout.php` - User authentication
- `includes/` - Contains database connection logic, header, footer, and helper functions
- `assets/` - Contains CSS and other static assets
