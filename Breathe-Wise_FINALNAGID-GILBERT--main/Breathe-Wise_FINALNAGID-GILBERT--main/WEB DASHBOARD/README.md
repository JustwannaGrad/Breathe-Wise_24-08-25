# BreatheWise - IoT Air Quality Dashboard

A comprehensive IoT air quality monitoring dashboard with secure user authentication and real-time data visualization.

## Features

- 🔐 **Secure Authentication System** - User and admin role-based access
- 🌓 **Light/Dark Mode** - Eye-friendly themes with smooth transitions
- 📊 **Real-time Dashboard** - Live air quality metrics and sensor data
- 📱 **Responsive Design** - Works on all devices and screen sizes
- 🎨 **Futuristic UI** - Modern design with neon green accents
- 🔒 **Session Management** - Secure session handling with timeout
- 📈 **Data Visualization** - Charts and graphs for trend analysis

## Database Setup

### Prerequisites
- XAMPP installed and running
- Apache and MySQL services started
- PHP 7.4+ with PDO extension

### Installation Steps

1. **Start XAMPP Services**
   ```bash
   # Start Apache and MySQL in XAMPP Control Panel
   ```

2. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Import the database schema: `database/schema.sql`
   - Or run the SQL commands manually

3. **Database Configuration**
   - Default XAMPP settings:
     - Host: `localhost`
     - Database: `breathewise_db`
     - Username: `root`
     - Password: `` (empty)
   - Update `database/config.php` if using different credentials

4. **File Permissions**
   - Ensure PHP has write permissions to the project directory
   - Check that session storage is writable

## User Accounts

### Registration System
- **Self-Registration**: Users can create their own accounts via the registration page
- **Email Verification**: Each user must provide a unique email address
- **Password Security**: Minimum 8 characters with bcrypt hashing
- **Role Assignment**: New users are automatically assigned 'user' role

### Default Admin Account (for initial setup)
- **Email**: `admin@breathewise.com`
- **Password**: `admin123`
- **Role**: Administrator

*Note: The default admin account is provided for initial system setup. For production use, change the admin password immediately after first login.*

## Project Structure

```
WEB DASHBOARD/
├── assets/                 # CSS, JS, and image files
├── auth/                   # Authentication classes
│   └── Auth.php           # Main authentication logic
├── database/               # Database configuration
│   ├── config.php         # Database connection settings
│   └── schema.sql         # Database schema
├── api/                    # API endpoints
│   ├── login.php          # Login API
│   ├── logout.php         # Logout API
│   └── check-session.php  # Session validation API
├── index.html             # Main dashboard
├── login.html             # Login page
└── README.md              # This file
```

## Security Features

### Password Security
- **Bcrypt Hashing** - Industry-standard password hashing
- **Salt Generation** - Automatic salt generation for each password
- **Secure Storage** - Passwords never stored in plain text

### Session Security
- **Secure Tokens** - 32-byte random session tokens
- **Database Sessions** - Session data stored in database
- **Automatic Expiry** - Sessions expire after 1 hour
- **CSRF Protection** - Built-in CSRF protection

### Account Protection
- **Login Attempt Tracking** - Monitor failed login attempts
- **Account Locking** - Temporary lockout after 5 failed attempts
- **IP Logging** - Track login attempts by IP address
- **Session Validation** - Verify sessions on each request

## API Endpoints

### Authentication
- `POST /api/login.php` - User login
- `POST /api/logout.php` - User logout
- `GET /api/check-session.php` - Session validation

### Request Format
```json
{
  "email": "user@example.com",
  "password": "userpassword"
}
```

### Response Format
```json
{
  "success": true,
  "message": "Login successful",
  "user": {
    "id": 1,
    "email": "user@example.com",
    "role": "user",
    "username": "user",
    "first_name": "Default",
    "last_name": "User"
  },
  "redirect": "index.html"
}
```

## Usage

### Login Process
1. Navigate to `login.html`
2. Select user role (User/Admin)
3. Enter credentials
4. System validates against database
5. Creates secure session
6. Redirects to dashboard

### Dashboard Access
- **Users**: Access to view air quality data
- **Admins**: Full access including user management
- **Session Timeout**: Automatic logout after 1 hour of inactivity

### Logout Process
1. Click logout button in dashboard
2. System destroys session
3. Clears local storage
4. Redirects to login page

## Customization

### Adding New Users
```php
$auth = new Auth();
$result = $auth->createAccount(
    'newuser',
    'newuser@example.com',
    'password123',
    'user',
    'John',
    'Doe'
);
```

### Changing Passwords
```php
$result = $auth->changePassword(
    $user_id,
    'current_password',
    'new_password'
);
```

### User Management (Admin Only)
```php
// Get all users
$users = $auth->getAllUsers();

// Update user status
$result = $auth->updateUserStatus($user_id, false);
```

## Troubleshooting

### Common Issues

1. **Database Connection Failed**
   - Check XAMPP services are running
   - Verify database credentials in `config.php`
   - Ensure database exists

2. **Login Not Working**
   - Check database tables are created
   - Verify default accounts exist
   - Check PHP error logs

3. **Session Issues**
   - Ensure PHP sessions are enabled
   - Check file permissions
   - Verify session storage path

### Error Logs
- **PHP Errors**: Check XAMPP error logs
- **Database Errors**: Check MySQL error logs
- **Application Errors**: Check browser console

## Development

### Adding New Features
1. Create necessary database tables
2. Add methods to `Auth` class
3. Create API endpoints
4. Update frontend JavaScript
5. Test thoroughly

### Security Considerations
- Always validate input data
- Use prepared statements for queries
- Implement proper access control
- Log security events
- Regular security updates

## License

This project is developed for educational and demonstration purposes.

## Support

For technical support or questions:
- Check the troubleshooting section
- Review error logs
- Ensure all prerequisites are met
- Verify database setup is correct

---

**Note**: This is a demonstration system. For production use, implement additional security measures such as HTTPS, rate limiting, and comprehensive input validation. 