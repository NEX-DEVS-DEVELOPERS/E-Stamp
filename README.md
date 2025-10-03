# E-Stamp Online

A modern PHP-based digital stamp issuing system that allows users to create, manage, and track digital stamps online.

## Features

- **User Authentication**: Secure login and registration system
- **E-Stamp Management**: Create, view, and track digital stamps
- **Dashboard**: User-friendly dashboard with statistics and recent activity
- **Responsive Design**: Modern, mobile-friendly interface using Bootstrap 5
- **Database Integration**: MySQL database with proper schema and relationships
- **File Upload**: Secure file upload functionality for documents
- **Admin Panel**: Administrative controls for system management

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer (for dependency management)
- Web server (Apache/Nginx)

### PHP Extensions Required

- PDO
- PDO_MySQL
- JSON
- cURL
- mbstring
- GD

## Installation

### 1. Clone or Download the Project

```bash
git clone <repository-url>
cd "E Stamp Online"
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Database Setup

1. Create a MySQL database:

```sql
CREATE DATABASE estamp_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import the database schema:

```bash
mysql -u root -p estamp_db < database/schema.sql
```

### 4. Environment Configuration

1. Copy the environment configuration file:

```bash
cp config.env.example .env
```

2. Edit the `.env` file with your configuration:

```env
# Database Configuration
DB_HOST=localhost
DB_PORT=3306
DB_NAME=estamp_db
DB_USER=your_username
DB_PASS=your_password

# Application Configuration
APP_NAME="E-Stamp Online"
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000

# Security (Generate strong keys)
JWT_SECRET=your-jwt-secret-key-here
ENCRYPTION_KEY=your-encryption-key-here

# Email Configuration
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
```

### 5. Set Permissions

```bash
chmod -R 755 public/
chmod -R 755 assets/
chmod -R 777 storage/ (if using file uploads)
```

### 6. Start Development Server

```bash
# Using PHP built-in server
composer serve

# Or manually
php -S localhost:8000 -t public
```

## Project Structure

```
E Stamp Online/
├── public/                 # Web-accessible files
│   └── index.php          # Main entry point
├── src/                   # Application source code
│   ├── Controllers/       # MVC Controllers
│   ├── Database/          # Database classes
│   └── Models/            # Data models
├── templates/             # View templates
├── includes/              # Common includes
├── config/                # Configuration files
├── database/              # Database schemas and migrations
├── assets/                # Static assets
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── images/            # Images and icons
├── admin/                 # Admin panel files
├── composer.json          # Composer dependencies
├── config.env.example     # Environment configuration template
└── README.md              # This file
```

## Default Login

After installation, you can login with the default admin account:

- **Username**: admin
- **Email**: admin@estamp.com
- **Password**: password

**Important**: Change the default password immediately after first login!

## Usage

### Creating a New User

1. Login to your account at `/login`
2. Verify your email (if email verification is enabled)
3. Login to access your dashboard

### Creating an E-Stamp

1. Login to your account
2. Go to Dashboard
3. Click "Create New E-Stamp"
4. Fill in the required information
5. Upload supporting documents
6. Submit for review

### Admin Functions

1. Login with admin credentials
2. Access admin panel (if implemented)
3. Review and approve/reject E-Stamp applications
4. Manage users and system settings

## Development

### Adding New Features

1. Create controller in `src/Controllers/`
2. Add routes in `includes/app.php`
3. Create templates in `templates/`
4. Update navigation in `templates/header.php`

### Database Changes

1. Update schema in `database/schema.sql`
2. Create migration files for version control
3. Update models accordingly

### Styling

- Main stylesheet: `assets/css/style.css`
- Uses Bootstrap 5 for responsive design
- Custom CSS variables for theming

## API Endpoints

The application includes basic routing for:

- `/` - Home page
- `/login` - User login
- `/dashboard` - User dashboard
- `/logout` - User logout
- `/admin/*` - Admin panel (if implemented)

## Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- CSRF protection (recommended to implement)
- File upload validation
- Session management

## Troubleshooting

### Common Issues

1. **Database Connection Error**

   - Check database credentials in `.env`
   - Ensure MySQL server is running
   - Verify database exists

2. **File Upload Issues**

   - Check directory permissions
   - Verify `upload_max_filesize` in php.ini
   - Ensure upload directory exists

3. **Session Issues**
   - Check session configuration in php.ini
   - Ensure session directory is writable

### Error Logs

Check PHP error logs for detailed error information:

```bash
tail -f /var/log/php_errors.log
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For support and questions:

- Create an issue in the repository
- Contact: admin@estamp.com

## Changelog

### Version 1.0.0

- Initial release
- Basic user authentication
- E-Stamp creation and management
- Dashboard with statistics
- Responsive design
- Database integration
