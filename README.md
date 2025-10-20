# Location-Based Advertisement System (LBAS)

A web-based application that enables businesses to create and manage location-based advertising campaigns using geofencing technology. The system allows advertisers to target users based on their geographic location by setting up virtual perimeters (geofences) around specific areas.

## Features

### User Management
- **User Registration & Authentication**: Secure user registration with password hashing
- **Role-Based Access**: Separate interfaces for administrators and customers
- **Profile Management**: User profile with brand information and contact details

### Advertisement Campaign Management
- **Create Campaigns**: Design and launch advertisement campaigns with custom details
- **Ad Types Support**: 
  - Static Ads (Push Notifications)
  - Video Ads
  - Audio Ads
- **Campaign Tracking**: Monitor and manage active campaigns

### Geofencing Capabilities
- **Define Geographic Boundaries**: Set up geofences using latitude, longitude, and radius
- **Multiple Fence Management**: Create and manage multiple geofences per campaign
- **Fence Status Tracking**: Monitor the status of each geofence (pending, active, etc.)
- **Cost Management**: Track costs associated with each geofence

### Administrative Features
- **Admin Dashboard**: Comprehensive view of all campaigns and geofences
- **Fence Management**: Approve, modify, or remove geofences
- **User Management**: Oversee registered users and their campaigns

## Technology Stack

- **Frontend**: 
  - HTML5, CSS3
  - Bootstrap 4.3.1
  - JavaScript/jQuery
  - DataTables for data management

- **Backend**: 
  - PHP 7.x+
  - MySQL Database

- **Security**:
  - Password hashing using PHP `password_hash()`
  - Prepared statements to prevent SQL injection
  - Session management for authentication

## Prerequisites

Before running this application, ensure you have:

- **Web Server**: Apache/Nginx
- **PHP**: Version 7.0 or higher
- **MySQL**: Version 5.6 or higher
- **XAMPP/WAMP/LAMP** (recommended for local development)

## Installation

### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/Location-based-Advertisement-System.git
cd Location-based-Advertisement-System
```

### 2. Database Setup

Create a MySQL database and import the required tables:

```sql
CREATE DATABASE lbas;
USE lbas;

-- Create logins table
CREATE TABLE logins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customername VARCHAR(100) NOT NULL UNIQUE,
    brandname VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create campaign table
CREATE TABLE campaign (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    adname VARCHAR(100) NOT NULL,
    ad_type VARCHAR(50) NOT NULL,
    adfeaturing VARCHAR(200) NOT NULL,
    addescription TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES logins(id)
);

-- Create geofence1 table
CREATE TABLE geofence1 (
    fid INT AUTO_INCREMENT PRIMARY KEY,
    customerid INT NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    radius INT NOT NULL,
    cost DECIMAL(10, 2) DEFAULT 0.00,
    state VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customerid) REFERENCES logins(id)
);
```

### 3. Configure Database Connection

Edit `config.php` and update the database credentials:

```php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'your_username');
define('DB_PASSWORD', 'your_password');
define('DB_NAME', 'lbas');
```

### 4. Deploy to Web Server

- Copy all project files to your web server's root directory (e.g., `htdocs` for XAMPP, `www` for WAMP)
- Ensure proper file permissions are set
- Access the application through your browser: `http://localhost/LBAS/`

## Usage

### For Advertisers/Customers:

1. **Register**: Create a new account with username, brand name, email, and password
2. **Login**: Access your dashboard using your credentials
3. **Create Campaign**: 
   - Navigate to Campaign section
   - Enter ad details (name, type, featuring product, description)
4. **Setup Geofence**:
   - Define geographic boundaries using latitude and longitude
   - Set the radius of the geofence (in meters)
   - Submit to create the fence
5. **Manage Fences**: View, edit, or delete your active geofences

### For Administrators:

1. **Login**: Use admin credentials
2. **Review Campaigns**: View all customer campaigns and geofences
3. **Approve/Modify**: Manage geofence requests
4. **Monitor System**: Track overall system usage and performance

## Project Structure

```
LBAS/
├── config.php              # Database configuration
├── login.php              # User login page
├── register.php           # User registration page
├── logout.php             # Logout functionality
├── welcome.php            # Customer dashboard
├── adminwelcome.php       # Admin dashboard
├── campaign.php           # Campaign creation
├── geofence.php           # Geofence setup
├── update.php             # Update geofence details
├── delete.php             # Delete geofence
├── navbar.php             # Navigation bar component
├── custnavbar.php         # Customer navigation bar
└── README.md              # Project documentation
```

## Security Considerations

⚠️ **Important Security Notes:**

1. **Never commit `config.php` with real credentials** to version control
2. Use environment variables for sensitive configuration in production
3. Implement HTTPS in production environments
4. Add CSRF protection for forms
5. Implement rate limiting for authentication endpoints
6. Regular security audits and updates

## Future Enhancements

- [ ] Real-time geofence tracking using GPS
- [ ] Mobile application (Android/iOS)
- [ ] Analytics dashboard with campaign performance metrics
- [ ] Integration with mapping services (Google Maps API)
- [ ] Email notifications for campaign status
- [ ] Payment gateway integration for campaign costs
- [ ] Advanced targeting options (demographics, time-based)
- [ ] Multi-language support

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open source and available under the [MIT License](LICENSE).

## Contact

Project Maintainer: Murali Krishna

Project Link: [https://github.com/yourusername/Location-based-Advertisement-System](https://github.com/yourusername/Location-based-Advertisement-System)

## Acknowledgments

- Bootstrap for the responsive UI framework
- jQuery and DataTables for enhanced interactivity
- PHP community for excellent documentation and support

---

**Note**: This is an educational project demonstrating location-based advertising concepts. For production use, additional security measures and optimizations should be implemented.

