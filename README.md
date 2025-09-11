# LunaRaDocs

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
  <a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About LunaRaDocs

LunaRaDocs is a comprehensive multi-tenant documentation and project management platform built with Laravel 12. It provides organizations with a powerful, scalable solution for managing documentation, tasks, events, and team collaboration in a secure multi-tenant environment.

## 🚀 Key Features

### 🏢 Multi-Tenancy
- **Complete Tenant Isolation**: Each organization gets its own isolated database, cache, and file storage
- **Domain-based Tenancy**: Support for custom domains and subdomains per tenant
- **Automatic Database Management**: Dynamic database creation and management for each tenant
- **Tenant-specific File Storage**: Isolated file systems for each organization
- **Cache Isolation**: Tenant-specific caching to prevent data leakage

### 👥 User Management & Authentication
- **Laravel Sanctum API Authentication**: Secure token-based authentication
- **Google 2FA Integration**: Two-factor authentication for enhanced security
- **User Impersonation**: Admin capability to impersonate users for support
- **Role-based Access Control**: Granular permissions system
- **Soft Deletes**: Safe user data management with soft deletion

### 📋 Task Management
- **Comprehensive Task System**: Full task lifecycle management
- **Task Status Tracking**: 
  - To Do
  - Doing
  - In Review
  - Done
  - Closed
- **Task Priority Levels**: Configurable priority system
- **Task Assignment**: Assign tasks to team members

### 📅 Event Management
- **Event Types**: Support for Physical and Virtual events
- **Event Privacy Controls**: Public and private event options
- **Event Genres**: Categorized event management
- **Event Scheduling**: Complete event lifecycle management

### 💳 Subscription & Billing
- **Flexible Subscription Plans**: Multiple subscription tiers
- **Subscription Details Tracking**: Detailed subscription management
- **Organization-based Billing**: Per-organization subscription handling
- **Subscription Status Management**: Active, inactive, and expired states

### 📁 File Management
- **Multi-purpose File System**: Support for various file types
- **Organization Avatars**: Profile image management
- **File Type Classification**: Organized file categorization
- **Secure File Storage**: Tenant-isolated file storage
- **File URL Generation**: Automatic URL generation for files

### 🔍 Search & Analytics
- **Laravel Scout Integration**: Full-text search capabilities
- **Activity Logging**: Comprehensive activity tracking with Spatie Activity Log
- **Searchable Models**: Organizations and other entities are searchable
- **Performance Monitoring**: Built-in performance tracking

### 🛡️ Security Features
- **CSRF Protection**: Built-in CSRF token validation
- **SQL Injection Prevention**: Eloquent ORM protection
- **XSS Protection**: Input sanitization and output escaping
- **Secure File Uploads**: Validated and secure file handling
- **API Rate Limiting**: Request throttling for API endpoints

## 🛠️ Technology Stack

### Backend
- **Laravel 12**: Latest Laravel framework with PHP 8.4 support
- **PHP 8.4**: Latest PHP version with modern features
- **MySQL/PostgreSQL**: Robust database support
- **Laravel Sanctum**: API authentication
- **Stancl Tenancy**: Multi-tenancy package

### Key Packages
- **Spatie Laravel Activity Log**: Activity tracking
- **Spatie Laravel Media Library**: Advanced file management
- **Laravel Scout**: Full-text search
- **Pragmarx Google2FA**: Two-factor authentication
- **Cviebrock Eloquent Sluggable**: URL-friendly slugs
- **Bacon QR Code**: QR code generation

### Development Tools
- **Pest PHP**: Modern testing framework
- **Laravel Pint**: Code style fixer
- **Laravel Sail**: Docker development environment
- **Mockery**: Testing utilities

## 📦 Installation

### Prerequisites
- PHP 8.4 or higher
- Composer
- MySQL/PostgreSQL
- Node.js & NPM (for frontend assets)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd lunaradocs
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup**
   ```bash
   # Configure your database in .env file
   php artisan migrate
   ```

6. **Tenant Database Setup**
   ```bash
   # Run tenant migrations
   php artisan tenants:migrate
   ```

7. **Storage Setup**
   ```bash
   php artisan storage:link
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

## 🏗️ Project Structure

```
lunaradocs/
├── app/
│   ├── Enums/              # Application enums
│   ├── Helpers/            # Helper functions
│   ├── Http/
│   │   ├── Controllers/    # API controllers
│   │   ├── Middleware/     # Custom middleware
│   │   ├── Requests/       # Form request validation
│   │   └── Resources/      # API resources
│   ├── Mail/               # Email templates
│   ├── Models/             # Eloquent models
│   ├── Providers/          # Service providers
│   ├── Repositories/       # Repository pattern
│   ├── Rules/              # Custom validation rules
│   └── Traits/             # Reusable traits
├── config/                 # Configuration files
├── database/
│   ├── migrations/         # Central database migrations
│   └── migrations/tenant/  # Tenant-specific migrations
├── routes/
│   ├── api.php            # API routes
│   ├── tenant/            # Tenant-specific routes
│   └── web.php            # Web routes
└── tests/                 # Test suites
```

## 🔧 Configuration

### Multi-Tenancy Setup

The application uses Stancl Tenancy for multi-tenancy. Key configuration:

- **Database Prefix**: `lunaradocs_` (configurable in `config/tenancy.php`)
- **Central Domains**: Configure your central domains
- **Tenant Bootstrappers**: Database, Cache, Filesystem, and Queue isolation

### Environment Variables

Key environment variables to configure:

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lunaradocs_central
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Tenancy
TENANCY_DATABASE_PREFIX=lunaradocs_
TENANCY_CENTRAL_DOMAINS=localhost,127.0.0.1

# File Storage
FILESYSTEM_DISK=local
```

## 🧪 Testing

The application uses Pest PHP for testing:

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run with coverage
php artisan test --coverage
```

## 📚 API Documentation

### Authentication
- **POST** `/api/auth/login` - User login
- **POST** `/api/auth/register` - User registration
- **POST** `/api/auth/logout` - User logout
- **POST** `/api/auth/2fa/verify` - 2FA verification

### Organizations
- **GET** `/api/organizations` - List organizations
- **POST** `/api/organizations` - Create organization
- **GET** `/api/organizations/{id}` - Get organization
- **PUT** `/api/organizations/{id}` - Update organization
- **DELETE** `/api/organizations/{id}` - Delete organization

### Tasks
- **GET** `/api/tasks` - List tasks
- **POST** `/api/tasks` - Create task
- **GET** `/api/tasks/{id}` - Get task
- **PUT** `/api/tasks/{id}` - Update task
- **DELETE** `/api/tasks/{id}` - Delete task

### Events
- **GET** `/api/events` - List events
- **POST** `/api/events` - Create event
- **GET** `/api/events/{id}` - Get event
- **PUT** `/api/events/{id}` - Update event
- **DELETE** `/api/events/{id}` - Delete event

## 🔒 Security Considerations

- All API endpoints are protected with authentication middleware
- CSRF protection is enabled for web routes
- File uploads are validated and sanitized
- Database queries use Eloquent ORM to prevent SQL injection
- Sensitive data is properly hashed and encrypted
- Tenant isolation ensures data separation

## 🚀 Deployment

### Production Deployment

1. **Server Requirements**
   - PHP 8.4+
   - MySQL 8.0+ or PostgreSQL 13+
   - Redis (recommended for caching)
   - Nginx or Apache

2. **Deployment Steps**
   ```bash
   # Install dependencies
   composer install --optimize-autoloader --no-dev
   
   # Run migrations
   php artisan migrate --force
   php artisan tenants:migrate --force
   
   # Cache configuration
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   
   # Optimize autoloader
   composer dump-autoload --optimize
   ```

3. **Queue Workers**
   ```bash
   php artisan queue:work --daemon
   ```

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:
- Create an issue in the repository
- Check the documentation
- Review the Laravel documentation for framework-specific questions

## 🙏 Acknowledgments

- Laravel Framework and its community
- Spatie for excellent Laravel packages
- Stancl for the tenancy package
- All contributors and maintainers

---

**Built with ❤️ using Laravel 12**