# Education Management ERP System

A comprehensive Enterprise Resource Planning (ERP) platform architected to serve 300+ active staff across multiple departments, integrating automated reporting dashboards, dynamic inventory analytics, and custom role-based permissions.

## Overview

This Education Management ERP system is a production-ready Laravel application designed to streamline administrative operations for educational institutions. The platform handles complex workflows including employee management, cadre administration, school operations, and approval processes with role-based access control.

## Key Features

### Employee Management
- Full CRUD operations for employee records with comprehensive data fields
- Multi-step approval workflows for employee transfers and status changes
- CSV export functionality for reporting and auditing
- Role-based access control for different user levels

### Cadre & School Administration
- Multi-cadre school management with dynamic filtering
- School type classification and inventory tracking
- Automated reporting dashboards with real-time analytics
- Dynamic inventory analytics for resource allocation

### Approval Workflow
- Custom role-based permission system for approval chains
- Automated notifications for pending approvals
- Transfer request management with status tracking
- Production-ready approval logging and audit trails

### User Management
- Secure authentication with Laravel Sanctum
- Custom role permissions and access levels
- User profile management and status tracking
- Session-based access control

## Technology Stack

| Component | Technology | Version |
|-----------|------------|---------|
| Backend Framework | Laravel | 10.x |
| PHP | PHP | 8.1+ |
| Database | MySQL | 8.0+ |
| Frontend | Blade Templates | - |
| CSS Framework | Bootstrap | 5.x |
| CSS Preprocessor | Sass | 1.56+ |
| Build Tool | Vite | 4.x |
| Authentication | Laravel Sanctum | 3.x |
| Testing | PHPUnit | 10.x |

## System Architecture

The application follows a modular MVC architecture with:

- **Controllers**: Handle HTTP requests and business logic with proper authorization middleware
- **Models**: Eloquent ORM models with defined relationships and validation
- **Migrations**: Database schema versioning with foreign key constraints
- **Views**: Blade templates with responsive Bootstrap 5 layouts
- **Routes**: RESTful resource routing with named routes and middleware groups

## Complexity & Scale

- **User Base**: Designed for 300+ concurrent staff users
- **Departments**: Multi-department support with isolated data access
- **Role Hierarchy**: Custom role-based permission system (Admin, Manager, Staff)
- **Production Ready**: Includes logging, caching, session management, and error handling
- **Notification System**: Real-time alerts for approval requests and status changes
- **Data Integrity**: Foreign key constraints, validation rules, and transaction safety

## Installation

### Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js and npm
- MySQL 8.0+

### Setup

1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/education-erp.git
   cd education-erp
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install JavaScript dependencies:
   ```bash
   npm install
   ```

4. Configure environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Configure database in `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```

7. Build frontend assets:
   ```bash
   npm run build
   ```

8. Start the application:
   ```bash
   php artisan serve
   ```

## Project Structure

```
app/
  Http/Controllers/    - Request handling and business logic
  Models/              - Eloquent ORM models
  Providers/           - Service providers
config/                - Application configuration
database/
  migrations/          - Database schema definitions
  seeders/             - Database seeders
resources/
  views/               - Blade templates
  sass/                - Stylesheets
routes/                - Route definitions
tests/                 - Unit and feature tests
```

## API Endpoints

| Route | Method | Description | Middleware |
|-------|--------|-------------|------------|
| `/` | GET | Dashboard | auth |
| `/cadre` | GET/POST | Cadre management | auth |
| `/employee` | GET/POST | Employee management | auth |
| `/approval` | GET/POST | Approval workflow | auth |
| `/users` | GET | User management | auth, role:admin |

## Security

- Role-based access control (RBAC)
- CSRF protection on all forms
- SQL injection prevention via Eloquent ORM
- Secure session management
- Input validation and sanitization

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/improvement`)
3. Commit your changes (`git commit -m 'Add improvement'`)
4. Push to the branch (`git push origin feature/improvement`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For questions or support, please open an issue on GitHub.
