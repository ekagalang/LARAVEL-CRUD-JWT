# Laravel CRUD with JWT Authentication

A modern and elegant CRUD (Create, Read, Update, Delete) application built with Laravel 11, featuring JWT authentication for API endpoints and session-based authentication for web interface.

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=flat&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=flat&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap)

## Features

### 🎯 Core Features
- **User Management**: Complete CRUD operations for user data
- **Hobbies Management**: Multiple hobbies per user with dynamic form
- **Dual Authentication**:
  - Session-based authentication for web interface
  - JWT authentication for API endpoints
- **Admin Panel**: Secure admin dashboard with protected routes
- **Responsive Design**: Modern UI with Tailwind-inspired color scheme

### 🎨 UI/UX Features
- Clean and minimal design with cyan accent colors
- Sticky navigation bar
- Smooth transitions and hover effects
- Form validation with user-friendly error messages
- Alert notifications for user actions
- Pagination for large datasets

### 🔐 Security Features
- Password hashing with bcrypt
- CSRF protection
- JWT token-based API authentication
- Route middleware protection
- Input validation and sanitization

## Tech Stack

- **Framework**: Laravel 11
- **PHP**: 8.2+
- **Database**: MySQL
- **Authentication**:
  - Laravel Session (Web)
  - JWT (tymon/jwt-auth) for API
- **Frontend**:
  - Bootstrap 5.3
  - Bootstrap Icons
  - Custom CSS

## Requirements

- PHP >= 8.2
- Composer
- MySQL >= 5.7
- Node.js & NPM (optional, for asset compilation)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd laravel-crud-jwt
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

```bash
cp .env.example .env
```

Edit `.env` file and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=user_db
DB_USERNAME=root
DB_PASSWORD=your_password

SESSION_DRIVER=file
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Generate JWT Secret

```bash
php artisan jwt:secret
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Seed Database (Optional)

```bash
php artisan db:seed
```

This will create a default admin user:
- **Email**: admin@example.com
- **Password**: password123

### 8. Start Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Usage

### Web Interface

#### Login
1. Navigate to `http://localhost:8000/login`
2. Use default credentials:
   - Email: `admin@example.com`
   - Password: `password123`

#### User Management
- **View Users**: Navigate to `/users`
- **Create User**: Click "Add New User" button
- **Edit User**: Click edit icon on user row
- **View Details**: Click view icon on user row
- **Delete User**: Click delete icon (with confirmation)

#### Managing Hobbies
- When creating or editing a user, you can add multiple hobbies
- Click "Add More" to add additional hobby fields
- Leave fields empty to skip adding hobbies

### API Endpoints

#### Authentication

**Login**
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "admin@example.com",
    "password": "password123"
}
```

**Response**
```json
{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "bearer",
    "expires_in": 3600
}
```

**Get Authenticated User**
```http
GET /api/auth/me
Authorization: Bearer {token}
```

**Logout**
```http
POST /api/auth/logout
Authorization: Bearer {token}
```

**Refresh Token**
```http
POST /api/auth/refresh
Authorization: Bearer {token}
```

#### Users CRUD

**List Users**
```http
GET /api/users
Authorization: Bearer {token}
```

**Create User**
```http
POST /api/users
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "08123456789",
    "address": "123 Main St"
}
```

**Get User**
```http
GET /api/users/{id}
Authorization: Bearer {token}
```

**Update User**
```http
PUT /api/users/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "John Doe Updated",
    "email": "john@example.com",
    "phone": "08123456789",
    "address": "123 Main St"
}
```

**Delete User**
```http
DELETE /api/users/{id}
Authorization: Bearer {token}
```

## Project Structure

```
laravel-crud-jwt/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   └── UserController.php
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   └── UserController.php
│   │   └── Middleware/
│   │       └── AdminAuthenticated.php
│   └── Models/
│       ├── Admin.php
│       ├── User.php
│       └── Hobby.php
├── config/
│   ├── auth.php
│   └── jwt.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php
│       ├── layouts/
│       │   └── app.blade.php
│       └── users/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
└── routes/
    ├── web.php
    └── api.php
```

## Database Schema

### Admins Table
```sql
- id (bigint, primary key)
- name (varchar)
- email (varchar, unique)
- password (varchar)
- remember_token (varchar, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Users Table
```sql
- id (bigint, primary key)
- name (varchar)
- email (varchar, unique)
- phone (varchar, nullable)
- address (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Hobbies Table
```sql
- id (bigint, primary key)
- user_id (bigint, foreign key)
- hobby_name (varchar)
- created_at (timestamp)
- updated_at (timestamp)
```

## Configuration

### Authentication Guards

The application uses two authentication guards:

1. **admin** (Session-based): For web interface
2. **api** (JWT-based): For API endpoints

Configuration in `config/auth.php`:

```php
'guards' => [
    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],
    'api' => [
        'driver' => 'jwt',
        'provider' => 'admins',
    ],
],
```

### Session Configuration

Sessions are stored in files by default. You can change this in `.env`:

```env
SESSION_DRIVER=file  # Options: file, database, redis, etc.
```

## Troubleshooting

### Clear Cache

If you encounter issues, try clearing all caches:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Permission Issues

If you have permission issues with storage:

```bash
chmod -R 775 storage bootstrap/cache
```

### Database Connection Issues

Make sure your database credentials in `.env` are correct and the database exists:

```bash
mysql -u root -p
CREATE DATABASE user_db;
```

## Development

### Running Tests

```bash
php artisan test
```

### Code Style

This project follows PSR-12 coding standards.

## Screenshots

### Login Page
Modern and clean login interface with cyan accent colors.

### Users Dashboard
Responsive table with pagination, search, and action buttons.

### Create/Edit Forms
User-friendly forms with validation and dynamic hobby fields.

## Color Palette

The application uses a modern, minimal color scheme:

- **Primary**: Cyan/Teal (#06b6d4, #0891b2)
- **Background**: Light Gray (#f8fafc)
- **Text**: Slate (#1e293b, #475569)
- **Borders**: Gray (#e2e8f0)
- **Cards**: White (#ffffff)

## Security

If you discover any security-related issues, please email the maintainers instead of using the issue tracker.

## Credits

- [Laravel Framework](https://laravel.com)
- [JWT Auth (tymon/jwt-auth)](https://github.com/tymondesigns/jwt-auth)
- [Bootstrap 5](https://getbootstrap.com)
- [Bootstrap Icons](https://icons.getbootstrap.com)

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support, please open an issue in the repository or contact the maintainers.

---

**Built with ❤️ using Laravel 11**
