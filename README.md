# PetCare - Online Pet Adoption & Care Management System

A comprehensive web application for pet adoption and care management, built with PHP, MySQL, and Bootstrap. Features both user-facing adoption platform and admin management system.

## 🌟 Features

### User Side (Frontend)
- **Authentication System**
  - User registration and login
  - Profile management
  - Password reset functionality
  - Social login ready (Google/Facebook)

- **Pet Discovery**
  - Responsive landing page with hero section
  - Advanced pet search and filtering
  - Pet detail pages with photo galleries
  - Favorite pets functionality

- **Adoption Process**
  - Comprehensive adoption application form
  - Application status tracking
  - In-app messaging with shelters
  - Document upload support

- **Services**
  - Veterinary appointment booking
  - Pet grooming services
  - Training programs
  - Consultation booking

- **Support Features**
  - Donation system
  - Volunteer registration
  - FAQ and help sections
  - Contact forms

### Admin Side (Backend)
- **Dashboard**
  - Real-time statistics
  - Recent activity monitoring
  - Quick action buttons

- **Pet Management**
  - Add/edit/delete pet profiles
  - Photo and document management
  - Medical record tracking
  - Status management

- **Application Management**
  - Review adoption applications
  - Approve/reject applications
  - Home check scheduling
  - Communication tools

- **User Management**
  - View registered users
  - Manage user accounts
  - Activity monitoring

- **Reporting**
  - Adoption statistics
  - Financial reports
  - User analytics

## 🎨 Design Features

### Mobile-First Responsive Design
- **Mobile View**: Native app-like experience with bottom navigation
- **Desktop View**: Professional website layout with sidebar navigation
- **Tablet View**: Optimized layouts for medium screens

### UI/UX Features
- Dark/Light mode toggle
- Smooth animations and transitions
- Bootstrap 5 components
- Modern card-based layouts
- Intuitive navigation
- Accessibility compliant (WCAG)

## 🛠️ Tech Stack

- **Frontend**: PHP, HTML5, CSS3, JavaScript
- **CSS Framework**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Backend**: PHP 8+
- **Database**: MySQL 8+
- **Server**: Apache (XAMPP)

## 📁 Project Structure

```
PET/
├── admin/                  # Admin panel
│   ├── index.php          # Admin dashboard
│   ├── pets.php           # Pet management
│   └── applications.php   # Application management
├── assets/                # Static assets
│   ├── css/
│   │   └── style.css      # Custom styles
│   ├── js/
│   │   └── main.js        # JavaScript functionality
│   └── images/            # Image assets
├── auth/                  # Authentication
│   ├── login.php          # Login page
│   ├── signup.php         # Registration page
│   └── logout.php         # Logout handler
├── config/                # Configuration
│   ├── config.php         # Main configuration
│   └── database.php       # Database connection
├── database/              # Database files
│   └── schema.sql         # Database schema
├── includes/              # Shared components
│   ├── header.php         # Site header
│   └── footer.php         # Site footer
├── uploads/               # File uploads
│   └── pets/              # Pet photos
├── index.php              # Homepage
├── pets.php               # Pet listings
├── pet-detail.php         # Pet details
├── apply.php              # Adoption application
├── applications.php       # User applications
├── profile.php            # User profile
├── services.php           # Pet services
├── donate.php             # Donation page
└── README.md              # This file
```

## 🚀 Installation

### Prerequisites
- XAMPP (Apache + MySQL + PHP 8+)
- Web browser
- Text editor/IDE

### Setup Steps

1. **Download and Install XAMPP**
   - Download from [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Install and start Apache and MySQL services

2. **Clone/Download Project**
   ```bash
   # Place the PET folder in your XAMPP htdocs directory
   # Path should be: C:\xampp\htdocs\PET\
   ```

3. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `petcare_db`
   - Import the schema: `database/schema.sql`
   - Or run the SQL commands from the schema file

4. **Configuration**
   - Update database credentials in `config/config.php` if needed
   - Default settings work with standard XAMPP installation

5. **File Permissions**
   - Ensure `uploads/` directory is writable
   - Create `uploads/pets/` directory if it doesn't exist

6. **Access the Application**
   - Open browser and go to: `http://localhost/PET`
   - Admin access: Login with admin@petcare.com (check schema for password)

## 👤 Default Admin Account

- **Email**: admin@petcare.com
- **Password**: password (hashed in database)
- **Role**: admin

## 📱 Mobile Features

### Bottom Navigation (Mobile)
- Home: Dashboard/landing page
- Pets: Browse available pets
- Applications: Track adoption status
- Profile: User account management

### Mobile Optimizations
- Touch-friendly buttons and inputs
- Swipeable image galleries
- Responsive card layouts
- Optimized forms for mobile input
- Fast loading with image optimization

## 🎯 Key Functionalities

### For Users
1. **Browse Pets**: Search and filter available pets
2. **Apply for Adoption**: Submit detailed adoption applications
3. **Track Applications**: Monitor application status
4. **Book Services**: Schedule vet appointments, grooming, etc.
5. **Donate**: Support the organization
6. **Profile Management**: Update personal information

### For Admins
1. **Pet Management**: Add, edit, and manage pet listings
2. **Application Review**: Process adoption applications
3. **User Management**: Manage registered users
4. **Analytics**: View adoption and user statistics
5. **Content Management**: Update site content and settings

## 🔒 Security Features

- Password hashing (PHP password_hash)
- SQL injection prevention (prepared statements)
- XSS protection (input sanitization)
- CSRF protection ready
- File upload validation
- Role-based access control
- Session management

## 🌐 Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

## 📊 Database Schema

### Main Tables
- `users`: User accounts and profiles
- `pets`: Pet information and photos
- `shelters`: Partner shelter information
- `adoption_applications`: Adoption applications
- `medical_records`: Pet medical history
- `bookings`: Service appointments
- `donations`: Donation records
- `messages`: User communications

## 🔧 Customization

### Styling
- Modify `assets/css/style.css` for custom styles
- Update CSS variables for theme colors
- Bootstrap classes can be overridden

### Configuration
- Update `config/config.php` for site settings
- Modify database connection settings
- Configure email settings for notifications

### Features
- Add new pet species in forms and filters
- Extend user profile fields
- Add new service types
- Customize application form fields

## 🚀 Deployment

### Local Development
- Use XAMPP for local development
- Enable error reporting during development
- Use browser developer tools for debugging

### Production Deployment
- Use a web hosting service with PHP/MySQL support
- Update database credentials for production
- Enable HTTPS for security
- Configure proper file permissions
- Set up regular database backups

## 📞 Support

For support and questions:
- Check the FAQ section in the application
- Review the code comments for implementation details
- Test with sample data provided in the schema

## 🤝 Contributing

To contribute to this project:
1. Follow the existing code structure
2. Maintain responsive design principles
3. Test on multiple devices and browsers
4. Document any new features
5. Follow security best practices

## 📄 License

This project is created for educational and demonstration purposes. Feel free to use and modify as needed for your projects.

---

**PetCare** - Connecting loving families with pets in need. Every adoption saves a life! 🐾❤️
