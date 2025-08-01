# CSR Donation Platform

A modern Corporate Social Responsibility donation platform built for **ACME Corp** to enable employee engagement and community involvement through fundraising campaigns and donations.

![Platform Status](https://img.shields.io/badge/Status-Production%20Ready-brightgreen)
![Laravel](https://img.shields.io/badge/Laravel-10.x-red)
![Vue.js](https://img.shields.io/badge/Vue.js-3.x-green)
![PEST](https://img.shields.io/badge/Testing-PEST-blue)
![PHPStan](https://img.shields.io/badge/PHPStan-Level%208-purple)

## Features

### **Campaign Management**
- Create and manage fundraising campaigns
- Rich text descriptions with image support
- Campaign categories and tags
- Goal tracking with progress visualization
- Admin approval workflow
- Featured campaigns system

### **Donation System**
- Secure donation processing
- Multiple payment methods (Stripe, PayPal, Bank Transfer)
- Anonymous and named donation options
- Donation confirmation and receipts
- Real-time progress updates

### 👥 **User Management**
- Employee authentication with role-based access
- Profile management and donation history
- Admin panel for user management
- Campaign creator dashboard

### 📊 **Admin Dashboard**
- Beautiful modern admin interface
- Campaign approval and moderation
- User management and statistics
- Platform analytics and reporting
- Real-time donation tracking

## 🛠️ Technology Stack

### **Backend**
- **Framework**: Laravel 10.x (PHP 8.2+)
- **Database**: PostgreSQL (primary), MySQL/MariaDB supported
- **Authentication**: Laravel Sanctum with JWT tokens
- **Testing**: PEST with comprehensive test coverage
- **Code Quality**: PHPStan Level 8 static analysis

### **Frontend**
- **Framework**: Vue.js 3.x with Composition API
- **State Management**: Pinia
- **Routing**: Vue Router 4
- **Styling**: Tailwind CSS with custom components
- **Build Tool**: Vite for fast development and optimized builds

### **Development Tools**
- **Package Management**: Composer (PHP), npm (JavaScript)
- **Code Formatting**: Laravel Pint, Prettier
- **Testing**: PEST for backend, Vitest for frontend
- **Deployment**: Docker support included

## Architecture

### **Design Principles**
- **API-First**: RESTful API design for scalability and future mobile integration
- **Separation of Concerns**: Clear backend/frontend separation
- **Security by Design**: Input validation, CSRF protection, rate limiting
- **Performance Optimized**: Database indexing, caching, lazy loading

### **Database Schema**
```
Users (employees)
├── Campaigns (fundraising campaigns)
│   ├── CampaignCategories
│   └── Donations
├── UserProfiles
└── AdminSettings
```

### **Authentication Flow**
1. **Employee Login** → Laravel Sanctum token
2. **Role-based Access** → Employee/Admin permissions
3. **API Authentication** → Bearer token for all requests

### **Payment Processing**
- **Abstract Payment Interface** for multiple providers
- **Secure Processing** with PCI compliance considerations
- **Transaction Logging** for audit trails

## Screenshots

###  **Homepage**
- Modern landing page with featured campaigns
- Real-time donation progress tracking
- Clean, professional design

###  **Campaign Detail**
- Beautiful campaign presentation
- Donation modal with multiple payment options
- Progress visualization and donor recognition

###  **Admin Dashboard**
- Comprehensive admin interface
- Campaign approval workflow
- User management and analytics

###  **Mobile Responsive**
- Fully responsive design
- Touch-friendly interface
- Optimized for all devices

## Quick Start

### **Prerequisites**
- **PHP**: 8.2+ with extensions (pdo, pgsql, mbstring, openssl, tokenizer, xml, ctype, json)
- **Composer**: Latest version
- **Node.js**: 18+ with npm
- **Database**: PostgreSQL 13+ (recommended) or MySQL 8.0+
- **Web Server**: Apache/Nginx (for production)

### **Installation**

#### **1. Clone Repository**
```bash
git clone <repository-url>
cd csr-donation-platform
```

#### **2. Backend Setup**
```bash
# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=optimy
# DB_USERNAME=postgres
# DB_PASSWORD=password
```

#### **3. Database Setup**
```bash
# Run migrations
php artisan migrate

# Seed with sample data
php artisan db:seed

# Create admin user (optional)
php artisan make:admin
```

#### **4. Frontend Setup**
```bash
# Install JavaScript dependencies
npm install

# Build for development
npm run dev

# Or build for production
npm run build
```

#### **5. Start Development Server**
```bash
# Backend server (API)
php artisan serve

# Frontend development server (in another terminal)
npm run dev
```

### **Development Commands**

| Command | Description |
|---------|-------------|
| `php artisan serve` | Start Laravel development server |
| `npm run dev` | Start Vite development server with HMR |
| `npm run build` | Build production assets |
| `composer test` | Run PEST test suite |
| `composer analyse` | Run PHPStan static analysis |
| `php artisan migrate:fresh --seed` | Reset database with fresh data |

## Project Structure

```
csr-donation-platform/
├── app/                     # Laravel Application
│   ├── Http/Controllers/       # API Controllers
│   │   ├── AuthController.php  # Authentication
│   │   ├── CampaignController.php # Campaign CRUD
│   │   ├── DonationController.php # Donation processing
│   │   └── AdminController.php # Admin operations
│   ├── Models/                 # Eloquent Models
│   │   ├── User.php           # User/Employee model
│   │   ├── Campaign.php       # Campaign model
│   │   ├── Donation.php       # Donation model
│   │   └── CampaignCategory.php # Categories
│   ├── Services/              # Business Logic
│   └── Policies/              # Authorization
├── database/               # Database Layer
│   ├── migrations/            # Database schema
│   ├── seeders/              # Sample data
│   └── factories/            # Test data factories
├── resources/              # Frontend Application
│   ├── js/                   # Vue.js Application
│   │   ├── components/       # Reusable components
│   │   ├── views/           # Page components
│   │   ├── stores/          # Pinia state management
│   │   └── router/          # Vue Router configuration
│   ├── css/                 # Stylesheets (Tailwind CSS)
│   └── views/               # Blade templates
├── routes/                 # Application Routes
│   ├── api.php              # API endpoints
│   └── web.php              # Web routes
├── tests/                  # Test Suite (PEST)
│   ├── Feature/             # Integration tests
│   └── Unit/                # Unit tests
└── public/                # Public Assets
```

##  API Documentation

### **Authentication Endpoints**
```http
POST /api/login              # Employee login
POST /api/logout             # Logout
GET  /api/user               # Get current user
PUT  /api/user/profile       # Update profile
PUT  /api/user/password      # Change password
```

### **Campaign Endpoints**
```http
GET  /api/campaigns          # List active campaigns
POST /api/campaigns          # Create campaign (auth required)
GET  /api/campaigns/{slug}   # Get campaign details
PUT  /api/campaigns/{id}     # Update campaign (owner only)
GET  /api/user/campaigns     # User's campaigns
GET  /api/campaigns/categories # Campaign categories
```

### **Donation Endpoints**
```http
POST /api/donations          # Make donation (auth required)
GET  /api/user/donations     # User's donation history
```

### **Admin Endpoints**
```http
GET  /api/admin/dashboard    # Admin dashboard stats
GET  /api/admin/campaigns    # Manage campaigns
PUT  /api/admin/campaigns/{id}/approve # Approve campaign
PUT  /api/admin/campaigns/{id}/reject  # Reject campaign
GET  /api/admin/users        # User management
PUT  /api/admin/users/{id}/status # Update user status
```

## Testing

### **Test Coverage**
- **Authentication**: Login, logout, profile management
- **Campaigns**: CRUD operations, validation, authorization
- **Admin Functions**: Campaign approval, user management
- **API Security**: Authentication, authorization, validation

### **Running Tests**
```bash
# Run all tests
composer test

# Run with coverage
composer test-coverage

# Run specific test file
vendor/bin/pest tests/Feature/AuthTest.php

# Run static analysis
composer analyse
```

### **Test Database**
Tests use a separate PostgreSQL database (`optimy_test`) to avoid affecting development data.

## Deployment

### **Production Checklist**
- [ ] Configure production database
- [ ] Set up SSL certificates
- [ ] Configure payment gateways
- [ ] Set up email service
- [ ] Configure file storage (S3/local)
- [ ] Set up monitoring and logging
- [ ] Configure backup strategy

### **Environment Variables**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=pgsql
DB_HOST=your-db-host
DB_DATABASE=optimy_production

MAIL_MAILER=smtp
# ... other production settings
```

## Contributing

### **Development Guidelines**
1. **Code Standards**: Follow PSR-12 coding standards
2. **Testing**: Write tests for new features (PEST)
3. **Static Analysis**: Ensure PHPStan Level 8 compliance
4. **Documentation**: Update API documentation for changes
5. **Git Flow**: Use feature branches and pull requests

### **Code Quality Tools**
- **Laravel Pint**: Code formatting
- **PHPStan**: Static analysis (Level 8)
- **PEST**: Testing framework
- **ESLint**: JavaScript linting

---
