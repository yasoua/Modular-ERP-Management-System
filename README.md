# Al-Hamdaniya Education Management System

A Laravel-based education management system for Al-Hamdaniya schools, designed to manage employees, cadres, schools, and approval workflows.

## Features

- **Employee Management**: Full CRUD operations for employee records
- **Cadre Management**: Manage school cadres and staff assignments
- **School Management**: Track multiple schools and their types
- **Approval Workflow**: Streamlined approval processes for employee records
- **Authentication**: Built-in Laravel authentication system
- **Dashboard**: Overview of key metrics and data

## Technology Stack

- **Backend**: Laravel 10 (PHP 8.1+)
- **Frontend**: Blade templates, Bootstrap 5, Sass
- **Database**: MySQL
- **Authentication**: Laravel Sanctum
- **Build Tool**: Vite

## Installation

### Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js and npm
- MySQL database

### Setup

1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/al-hamdaniya-education.git
   cd al-hamdaniya-education
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install JavaScript dependencies:
   ```bash
   npm install
   ```

4. Copy the environment file:
   ```bash
   copy .env.example .env
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Configure your database in `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

7. Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```

8. Build frontend assets:
   ```bash
   npm run build
   ```

9. Start the development server:
   ```bash
   php artisan serve
   ```

## Project Structure

```
app/                    - Application logic (Controllers, Models, Providers)
config/                 - Configuration files
database/               - Migrations, factories, seeders
public/                 - Public assets (CSS, JS, images)
resources/              - Views, Sass, JavaScript
routes/                 - Route definitions
storage/                - Application storage (logs, cache, sessions)
tests/                  - Unit and feature tests
```

## Routes

| Route | Controller | Description |
|-------|------------|-------------|
| `/` | HomeController@index | Dashboard (auth required) |
| `/cadre` | SchoolController | Cadre management (resource) |
| `/employee` | EmployeeController | Employee management (resource) |
| `/approval` | ApprovalController | Approval workflow (resource) |
| `/users` | UserSessionController | User management |

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Contact

For questions or support, please open an issue on GitHub.
