# 🐾 PetCare - Complete Pet Management System

A modern, responsive Laravel-based pet care management system with role-based access for Pet Owners, Veterinarians, and Shelter Managers.

## 🌟 Features

### 🏠 **For Pet Owners**
- **Pet Management**: Add, edit, and manage pet profiles
- **Appointment Booking**: Schedule veterinary appointments
- **Medical Records**: View pet health history
- **Product Shopping**: Browse and purchase pet products
- **Adoption Services**: Browse available pets for adoption

### 🩺 **For Veterinarians**
- **Appointment Management**: View and manage appointments
- **Medical Records**: Create and update pet medical records
- **Treatment Logging**: Log treatments, prescriptions, and observations
- **Pet History Access**: Access medical history of pets
- **Profile Management**: Manage professional profile and availability

### 🏠 **For Shelter Managers**
- **Pet Registration**: Add and manage shelter pets
- **Adoption Management**: Process adoption requests
- **Pet Logs**: Track pet activities and care
- **Profile Management**: Manage shelter information

### 👨‍💼 **For Administrators**
- **User Management**: Manage all user accounts
- **System Overview**: Dashboard with system statistics
- **Contact Management**: View and manage contact submissions

## 🚀 Quick Start

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- Node.js & NPM (for asset compilation)
- XAMPP/WAMP/LAMP (for local development)

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd Techwiz-PetCare-Php-with-Laravel
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Configuration**
   - Create a MySQL database named `petcare_db`
   - Update `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=petcare_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run Database Migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the Database (Optional)**
   ```bash
   php artisan db:seed
   ```

8. **Compile Assets**
   ```bash
   npm run dev
   # or for production
   npm run build
   ```

9. **Start the Development Server**
   ```bash
   php artisan serve
   ```

10. **Access the Application**
    - Open your browser and go to: `http://localhost:8000`

## 📋 Database Migrations

### Core Tables
```bash
# Run all migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Rollback all migrations
php artisan migrate:reset

# Fresh migration (drops all tables and re-runs)
php artisan migrate:fresh

# Fresh migration with seeding
php artisan migrate:fresh --seed
```

### Key Migration Files
- `create_users_table.php` - User accounts and authentication
- `create_pets_table.php` - Pet profiles and information
- `create_products_table.php` - Pet products and inventory
- `create_appointments_table.php` - Appointment scheduling
- `create_adoption_table.php` - Pet adoption system
- `enhance_veterinarian_features.php` - Medical records and treatment logs

## 🔐 User Registration & Roles

### Registration Process
1. **Visit**: `http://localhost:8000/signup`
2. **Select Role**: Choose from dropdown:
   - ❤️ Pet Owner
   - 🩺 Veterinarian  
   - 🏠 Shelter Manager
3. **Fill Form**: Complete registration details
4. **Submit**: Get assigned appropriate role automatically

### Role-Based Access

| Role | Dashboard | Key Features |
|------|-----------|--------------|
| **Pet Owner** | `/` (Homepage) | Pet management, appointments, shopping |
| **Veterinarian** | `/veterinator/home` | Medical records, appointments, treatments |
| **Shelter Manager** | `/shelter/home` | Pet adoption, shelter management |
| **Admin** | `/admin/` | System administration, user management |

## 🛠️ Development Commands

### Laravel Commands
```bash
# Clear application cache
php artisan cache:clear

# Clear configuration cache
php artisan config:clear

# Clear route cache
php artisan route:clear

# Clear view cache
php artisan view:clear

# Generate optimized autoloader
composer dump-autoload

# Run tests
php artisan test

# Create new controller
php artisan make:controller ControllerName

# Create new model
php artisan make:model ModelName

# Create new migration
php artisan make:migration create_table_name

# Create new seeder
php artisan make:seeder SeederName
```

### Asset Compilation
```bash
# Development build (with file watching)
npm run dev

# Production build (minified)
npm run build

# Watch for changes
npm run watch
```

## 📁 Project Structure

```
Techwiz-PetCare-Php-with-Laravel/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/              # Eloquent models
│   └── ...
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── public/
│   ├── assets/             # Static assets (CSS, JS, images)
│   └── ...
├── resources/
│   ├── views/              # Blade templates
│   │   ├── AdminPanel/     # Admin dashboard views
│   │   ├── OwnerPanel/     # Pet owner views
│   │   ├── Veterinator/    # Veterinarian views
│   │   ├── Shelter/        # Shelter manager views
│   │   └── ...
│   └── ...
├── routes/
│   └── web.php             # Web routes
└── ...
```

## 🎨 UI/UX Features

### Modern Design Elements
- **Responsive Design**: Works on all devices (mobile, tablet, desktop)
- **Glassmorphism Effects**: Modern backdrop blur and transparency
- **Gradient Backgrounds**: Beautiful color gradients throughout
- **Smooth Animations**: CSS transitions and hover effects
- **Custom Icons**: FontAwesome icons for better visual appeal

### Color Scheme
- **Primary**: Purple gradient (`#667eea` to `#764ba2`)
- **Secondary**: Orange gradient (`#ff6b6b` to `#ff8c42`)
- **Success**: Green (`#28a745`)
- **Warning**: Yellow (`#ffc107`)
- **Danger**: Red (`#dc3545`)

## 🔧 Configuration

### Environment Variables
```env
APP_NAME=PetCare
APP_ENV=local
APP_KEY=base64:your-app-key
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petcare_db
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

## 🐛 Troubleshooting

### Common Issues

1. **"Class not found" errors**
   ```bash
   composer dump-autoload
   ```

2. **Database connection errors**
   - Check database credentials in `.env`
   - Ensure MySQL service is running
   - Verify database exists

3. **Permission errors**
   ```bash
   chmod -R 755 storage/
   chmod -R 755 bootstrap/cache/
   ```

4. **Asset compilation errors**
   ```bash
   npm install
   npm run dev
   ```

5. **Migration errors**
   ```bash
   php artisan migrate:fresh
   ```

## 📞 Support

### Contact Information
- **Email**: support@petcare.com
- **Phone**: +1 (555) 123-4567
- **Website**: https://petcare.com

### Documentation
- **API Documentation**: `/api/docs`
- **User Guide**: Available in the application
- **Developer Guide**: This README file

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Laravel Framework
- Bootstrap CSS Framework
- FontAwesome Icons
- Modern UI/UX Design Patterns

---

**Made with ❤️ for Pet Lovers Everywhere**