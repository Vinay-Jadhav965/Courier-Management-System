# Courier Management System

A comprehensive web-based application developed in PHP and MySQL for managing courier operations, tracking shipments, and streamlining delivery processes.

## 🚀 Features

### 👤 User Panel
- **Track courier consignments** by tracking ID
- **View shipment details** and delivery status
- **Real-time tracking** with complete history
- **Responsive design** for mobile and desktop

### 👨‍💼 Staff Panel
- **Secure login** for staff members
- **Manage assigned consignments**
- **Update courier delivery status**
- **View complete history** of handled consignments
- **Dashboard** with statistics and quick actions

### 👨‍💼 Admin Panel
- **Secure admin login**
- **Complete user management** (add/edit/delete staff)
- **Comprehensive consignment management**
- **Assign consignments** to staff members
- **Generate tracking IDs** automatically
- **View complete shipment history**
- **Reports and analytics**
- **System configuration**

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Icons**: Font Awesome 6
- **Security**: Password hashing, SQL injection prevention

## 📋 Installation Instructions

### Prerequisites
- XAMPP/WAMP/MAMP (or similar PHP/MySQL environment)
- Web browser (Chrome, Firefox, Safari, Edge)

### Step 1: Download & Setup
1. Download the project files
2. Extract the files to your web server directory:
   - **XAMPP**: `C:/xampp/htdocs/`
   - **WAMP**: `C:/wamp/www/`
3. Rename the folder to `courier` (optional)

### Step 2: Database Setup
1. Start your Apache and MySQL servers
2. Open **phpMyAdmin** (http://localhost/phpmyadmin)
3. Create a new database named: `courier_db`
4. Import the provided SQL file:
   - Select the `courier_db` database
   - Click on **Import** tab
   - Choose the `courier_db.sql` file from the project folder
   - Click **Go**

### Step 3: Configure Database Connection
1. Open `config/database.php` file
2. Verify database credentials:
   ```php
   $host = 'localhost';
   $username = 'root';
   $password = '';  // Leave empty for XAMPP default
   $database = 'courier_db';
   ```

### Step 4: Run the Application
1. Open your web browser
2. Navigate to: `http://localhost/courier/`
3. The application should load successfully

## 🔑 Default Login Credentials

### Admin Login
- **Username**: `admin`
- **Password**: `admin123`

### Staff Login
- **Username**: `staff`
- **Password**: `staff123`

> **Note**: You can add more staff accounts from the admin panel

## 📁 Project Structure

```
Courier Management System/
├── index.php                 # Main landing page
├── config/
│   └── database.php         # Database configuration
├── admin/                   # Admin panel
│   ├── login.php
│   ├── dashboard.php
│   ├── consignments.php
│   ├── staff.php
│   └── logout.php
├── staff/                   # Staff panel
│   ├── login.php
│   ├── dashboard.php
│   ├── my_consignments.php
│   ├── update_status.php
│   └── logout.php
├── user/                    # User panel
│   ├── index.php           # Tracking interface
│   └── track.php
├── courier_db.sql          # Database schema and sample data
└── README.md              # This file
```

## 🎯 Sample Tracking IDs

You can use these tracking IDs to test the tracking feature:

- `CRT2024ABC12345` - In Transit
- `CRT2024DEF67890` - Delivered
- `CRT2024GHI11111` - Out for Delivery

## 📊 Database Schema

### Main Tables

1. **admins** - Administrator accounts
2. **staff** - Staff member accounts
3. **consignments** - Courier consignment details
4. **tracking_history** - Complete tracking timeline

### Key Features

- **Automatic tracking ID generation**
- **Status tracking** (Pending → Picked → In Transit → Out for Delivery → Delivered)
- **Staff assignment** system
- **Complete audit trail**
- **Real-time status updates**

## 🔧 Configuration Options

### Customization
- Modify colors and styling in CSS files
- Add new delivery types in consignment forms
- Configure notification settings
- Customize tracking ID format

### Security Features
- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session-based authentication
- Input sanitization and validation

## 📱 Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🆘 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify MySQL server is running
   - Check database credentials in `config/database.php`
   - Ensure database `courier_db` exists

2. **404 Error**
   - Verify files are in correct directory
   - Check Apache is running
   - Ensure .htaccess is properly configured

3. **Login Issues**
   - Verify default credentials
   - Check database tables are populated
   - Clear browser cookies

### Getting Help

1. Check error logs in Apache
2. Verify database import was successful
3. Ensure all PHP files have correct permissions

## 📈 Future Enhancements

- SMS/Email notifications
- Mobile app integration
- Payment gateway integration
- Advanced reporting dashboard
- Multi-branch support
- API integration for external systems

## 📄 License

This project is for educational purposes. Feel free to modify and distribute according to your needs.

## 👥 Support

For support and customization:
- Email: support@courier-system.com
- Documentation: Check inline code comments
- Community: Join our developer forum

---

**Developed with ❤️ using PHP, MySQL, and Bootstrap**
