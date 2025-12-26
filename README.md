# MediShop - E-commerce Medicine Store

A complete e-commerce website for an online medicine shop built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features

### Frontend
- **Responsive Design**: Mobile-friendly interface with modern UI/UX
- **Product Catalog**: Browse medicines by categories with search functionality
- **Shopping Cart**: Add, remove, and update items in cart
- **User Authentication**: Login, registration, and profile management
- **Order Management**: Place orders and track order status
- **Form Validation**: Client-side and server-side validation

### Backend
- **PHP MVC Architecture**: Clean, organized code structure
- **MySQL Database**: Complete database schema with relationships
- **Session Management**: Secure user sessions with cookies
- **CRUD Operations**: Full Create, Read, Update, Delete functionality
- **Admin Panel**: Complete admin interface for managing products and orders
- **Security Features**: Password hashing, input validation, SQL injection prevention

### Database Features
- **User Management**: User registration, authentication, and profiles
- **Product Management**: Medicine catalog with categories
- **Order System**: Complete order processing and tracking
- **Cart System**: Persistent shopping cart functionality
- **Admin Controls**: Full administrative capabilities

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Composer (optional, for dependency management)

### Setup Instructions

1. **Clone or Download the Project**
   ```bash
   git clone [repository-url]
   cd php_project
   ```

2. **Database Setup**
   - Create a MySQL database named `medicine_shop`
   - Import the database schema:
   ```bash
   mysql -u root -p medicine_shop < database/schema.sql
   ```

3. **Configure Database Connection**
   - Edit `config/database.php`
   - Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'medicine_shop');
   ```

4. **Set Up Web Server**
   - Point your web server document root to the project directory
   - Ensure PHP is enabled
   - Make sure mod_rewrite is enabled (for clean URLs)

5. **Set Permissions**
   ```bash
   chmod 755 assets/
   chmod 644 config/database.php
   ```

6. **Access the Application**
   - Open your browser and navigate to your domain
   - Default admin credentials:
     - Username: `admin`
     - Password: `admin123`

## Project Structure

```
php_project/
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   └── script.js          # JavaScript functionality
│   └── images/                # Image assets
├── config/
│   └── database.php           # Database configuration
├── includes/
│   ├── auth.php              # Authentication class
│   ├── medicine.php          # Medicine management class
│   ├── cart.php              # Shopping cart class
│   └── order.php             # Order management class
├── ajax/
│   ├── add_to_cart.php       # AJAX cart operations
│   ├── remove_from_cart.php
│   ├── update_cart_quantity.php
│   └── get_cart_count.php
├── admin/
│   ├── index.php             # Admin dashboard
│   ├── medicines.php         # Medicine management
│   ├── orders.php            # Order management
│   └── categories.php        # Category management
├── database/
│   └── schema.sql            # Database schema
├── index.php                 # Homepage
├── shop.php                  # Product catalog
├── cart.php                  # Shopping cart
├── checkout.php              # Checkout process
├── orders.php                # User orders
├── profile.php               # User profile
├── login.php                 # User login
├── register.php              # User registration
├── logout.php                # User logout
├── about.php                 # About page
├── contact.php               # Contact page
└── README.md                 # This file
```

## Key Features Explained

### Authentication System
- Secure user registration and login
- Password hashing using PHP's `password_hash()`
- Session management with remember me functionality
- Role-based access control (Admin/Customer)

### Shopping Cart
- Persistent cart using database storage
- AJAX-powered cart operations
- Real-time cart count updates
- Quantity management

### Order Management
- Complete order processing workflow
- Order status tracking
- Admin order management
- Order history for users

### Admin Panel
- Dashboard with statistics
- Medicine CRUD operations
- Order management
- Category management
- User management

### Security Features
- SQL injection prevention using prepared statements
- XSS protection with `htmlspecialchars()`
- CSRF protection
- Input validation and sanitization
- Password strength requirements

## Database Schema

### Tables
- **users**: User accounts and profiles
- **categories**: Medicine categories
- **medicines**: Product catalog
- **cart**: Shopping cart items
- **orders**: Order information
- **order_items**: Individual order items

### Key Relationships
- Users can have multiple orders
- Orders contain multiple order items
- Medicines belong to categories
- Cart items are linked to users and medicines

## API Endpoints

### AJAX Endpoints
- `ajax/add_to_cart.php` - Add item to cart
- `ajax/remove_from_cart.php` - Remove item from cart
- `ajax/update_cart_quantity.php` - Update item quantity
- `ajax/get_cart_count.php` - Get cart item count

## Customization

### Adding New Features
1. Create new PHP classes in `includes/` directory
2. Add corresponding database tables
3. Create frontend pages with proper styling
4. Implement AJAX handlers if needed

### Styling
- Main stylesheet: `assets/css/style.css`
- Responsive design with CSS Grid and Flexbox
- Custom color scheme can be modified in CSS variables

### Database
- Modify `database/schema.sql` for schema changes
- Update `config/database.php` for connection settings

## Security Considerations

1. **Always use prepared statements** for database queries
2. **Validate and sanitize** all user inputs
3. **Use HTTPS** in production
4. **Regular security updates** for PHP and MySQL
5. **Backup database** regularly
6. **Monitor logs** for suspicious activity

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `config/database.php`
   - Ensure MySQL service is running
   - Verify database exists

2. **Session Issues**
   - Check PHP session configuration
   - Ensure session directory is writable

3. **AJAX Not Working**
   - Check browser console for JavaScript errors
   - Verify file paths are correct
   - Ensure user is logged in for cart operations

4. **Permission Errors**
   - Check file permissions
   - Ensure web server has read access

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

For support and questions:
- Email: info@medishop.com
- Phone: +1 (555) 123-4567

## Changelog

### Version 1.0.0
- Initial release
- Complete e-commerce functionality
- Admin panel
- User authentication
- Shopping cart
- Order management



