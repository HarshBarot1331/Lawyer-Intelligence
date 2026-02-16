# Lawyer Intelligence Platform

A centralized digital platform connecting consumers with legal professionals across specialties such as criminal defense, taxation, bankruptcy, and family law. The platform features online appointment scheduling, secure communication, and role-based access for customers, lawyers, and administrators. Developed in collaboration with legal professionals to enhance accessibility to legal services.

## 🎯 Overview

The Lawyer Intelligence Platform serves as a bridge between clients seeking legal assistance and qualified lawyers. It streamlines the process of finding legal representation, booking appointments, and maintaining communication throughout the legal consultation process.

## ✨ Key Features

### For Customers/Clients
- **Browse Lawyers by Specialty:** Search and filter lawyers based on legal expertise (criminal defense, taxation, bankruptcy, family law, etc.)
- **Lawyer Profiles:** View detailed profiles including credentials, experience, and specialization
- **Online Appointment Booking:** Schedule appointments with available lawyers
- **Secure Messaging:** Communicate with lawyers through the platform
- **Discussion Forum:** Participate in legal discussions and Q&A
- **Case Tracking:** Monitor appointment status and case updates

### For Lawyers
- **Professional Dashboard:** Manage profile, credentials, and availability
- **Appointment Management:** View, accept, and manage client appointments
- **Client Communication:** Respond to client inquiries and messages
- **Case Information:** Update and track case details
- **Discussion Participation:** Answer client questions in discussion forums

### For Administrators
- **User Management:** Manage customers and lawyer accounts
- **Appointment Oversight:** Monitor and manage platform appointments
- **Case Type Management:** Add and organize legal specialties
- **Platform Analytics:** Track usage and activity
- **Content Moderation:** Oversee discussions and communications

## 🛠️ Technology Stack

**Frontend:**
- **JavaScript** (Vanilla JS) - DOM manipulation, form validation, dynamic interactions
- **HTML5** - Semantic markup and structure
- **CSS3** - Responsive design and styling
- **AJAX** - Asynchronous data loading

**Backend:**
- **PHP** - Server-side logic, routing, and business logic
- **MySQL** - Relational database management

**Architecture:**
- **MVC Pattern** - Organized code structure with classes
- **Session Management** - Secure user authentication
- **RESTful Endpoints** - Web service API for data operations

## 🗂️ Project Structure
```
Lawyer-Intelligence/
├── Admin*.php              # Admin panel pages
├── Customer*.php           # Customer interface pages
├── Lawyer*.php             # Lawyer dashboard pages
├── Login.php               # Authentication page
├── Appointment.php         # Appointment booking
├── classes/                # PHP class definitions
├── connection/             # Database connection files
├── database/               # Database schema and SQL files
├── js/                     # JavaScript files
├── css/                    # Stylesheets
├── fonts/                  # Font files
├── images/                 # Static images
├── lawyer_pic/             # Lawyer profile images
├── webservice/             # API endpoints
├── android_pages/          # Mobile-specific pages
└── .gitignore
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/XAMPP/WAMP local server
- phpMyAdmin (for database management)

### Step-by-Step Installation

1. **Clone the repository**
```bash
git clone https://github.com/HarshBarot1331/Lawyer-Intelligence.git
cd Lawyer-Intelligence
```

2. **Set up the database**
   - Open phpMyAdmin
   - Create a new database named `lawyer_intelligence`
   - Import the SQL file from the `database/` folder
   - The database will create tables for users, lawyers, appointments, cases, etc.

3. **Configure database connection**
   - Navigate to the `connection/` folder
   - Open the database connection file
   - Update with your local credentials:
```php
   $servername = "localhost";
   $username = "root";
   $password = "";  // Your MySQL password
   $dbname = "lawyer_intelligence";
```

4. **Start your local server**
   - If using XAMPP: Start Apache and MySQL services
   - Place the project folder in `htdocs/` directory

5. **Access the application**
   - Open your browser
   - Navigate to: `http://localhost/Lawyer-Intelligence/`
   - Or: `http://localhost/Lawyer-Intelligence/Login.php`

## 👥 User Roles & Access Levels

The platform supports three user roles:

| Role | Access | Capabilities |
|------|--------|-------------|
| **Customer** | Public access after registration | Browse lawyers, book appointments, messaging |
| **Lawyer** | Requires admin approval | Manage profile, respond to clients, update cases |
| **Administrator** | Full system access | Manage users, oversee platform, analytics |

## 🔒 Security Features

- **Password Hashing:** Secure password storage
- **Session Management:** Secure user sessions with timeout
- **SQL Injection Prevention:** Prepared statements and input validation
- **Role-Based Access Control:** Restricted access based on user type
- **XSS Protection:** Input sanitization and output encoding
- **CSRF Protection:** Token-based form validation

## 📱 Responsive Design

The platform is built with responsive design principles:
- Mobile-friendly interface
- Adaptive layouts for tablets and desktops
- Touch-optimized controls
- Cross-browser compatibility

## 💾 Database Schema

Key tables include:
- **users:** Customer and lawyer account information
- **appointments:** Booking and scheduling data
- **cases:** Legal case information and types
- **discussions:** Forum posts and Q&A
- **messages:** Secure communication between users
- **lawyers:** Lawyer-specific profile data

## 🧪 Features Implemented

-  User registration and authentication  
-  Profile management for all user types  
-  Appointment booking system  
-  Real-time messaging between customers and lawyers  
-  Discussion forum functionality  
-  Admin dashboard for platform management  
-  Search and filter capabilities  
-  Responsive UI for mobile devices  

## 🎓 Project Context

This project was developed as part of my Computer Programming studies to demonstrate:
- Full-stack web development with PHP and MySQL
- Database design and relational modeling
- User authentication and session management
- Role-based access control implementation
- Frontend interactivity with vanilla JavaScript
- Secure coding practices

**Developed in collaboration with legal professionals** to understand real-world requirements for a legal services platform.

## 🔗 Related Projects

For modern framework implementations, see:
- [Hybrid App Portfolio](https://github.com/HarshBarot1331/HybridAppPortfolio) - TypeScript-based applications with REST APIs and database integration

## 📸 Screenshots

*[Consider adding screenshots of key pages: login, customer dashboard, lawyer profile, appointment booking]*

## 🚧 Future Enhancements

Potential improvements for future versions:
- Payment gateway integration
- Video consultation features
- Document upload and management
- Advanced search with AI recommendations
- Email notifications
- Calendar integration
- Rating and review system

## 📫 Contact & Connect

- **LinkedIn:** [linkedin.com/in/harshbarot54](https://linkedin.com/in/harshbarot54)
- **Email:** barotharsh1331@gmail.com
- **GitHub:** [@HarshBarot1331](https://github.com/HarshBarot1331)

## 📄 License

This is a learning project developed for educational purposes.

---

**Note:** This project demonstrates PHP/MySQL development capabilities and understanding of full-stack web application architecture. For production deployment, additional security hardening and performance optimization would be recommended.
