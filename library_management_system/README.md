# 📚 Library Management System

A modern, fully functional library management system built with PHP, MySQL, HTML, CSS, and JavaScript.

## ✨ Features

- **User Authentication**: Secure login and registration system
- **Book Management**: Add, view, and delete books
- **Issue/Return System**: Track book borrowing and returns
- **Dashboard**: Visual statistics and quick access
- **Search Functionality**: Find books easily
- **Responsive Design**: Works on desktop and mobile
- **Modern UI**: Clean, professional interface

## 🛠️ Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Server**: XAMPP (Apache + MySQL)

## 📁 Project Structure

```
library_management_system/
│
├── index.html              # Landing page
├── login.php              # User login
├── register.php           # User registration
├── dashboard.php          # Main dashboard (after login)
├── add_book.php           # Add new books
├── view_books.php         # View all books
├── issue_book.php         # Issue books to users
├── return_book.php        # Return issued books
├── logout.php             # Logout functionality
├── database_schema.sql    # Database creation script
│
├── includes/
│   └── db_connect.php     # Database connection
│
└── assets/
    ├── css/
    │   └── style.css      # All CSS styles
    └── js/
        └── script.js      # JavaScript validation & functions
```

## 🚀 Installation Guide (Step-by-Step for Beginners)

### Step 1: Install XAMPP

1. **Download XAMPP**:
   - Go to: https://www.apachefriends.org/
   - Download the version for your operating system (Windows/Mac/Linux)
   - Run the installer

2. **Install XAMPP**:
   - Follow the installation wizard
   - Default installation location: `C:\xampp` (Windows) or `/Applications/XAMPP` (Mac)
   - Make sure Apache and MySQL are selected during installation

### Step 2: Setup the Project

1. **Locate the htdocs folder**:
   - Windows: `C:\xampp\htdocs`
   - Mac: `/Applications/XAMPP/htdocs`
   - Linux: `/opt/lampp/htdocs`

2. **Copy the project**:
   - Extract the `library_management_system` folder
   - Copy it to the `htdocs` folder
   - Final path should be: `C:\xampp\htdocs\library_management_system`

### Step 3: Start XAMPP

1. **Open XAMPP Control Panel**:
   - Windows: Search for "XAMPP Control Panel" in Start Menu
   - Mac: Open XAMPP from Applications

2. **Start Services**:
   - Click "Start" next to **Apache**
   - Click "Start" next to **MySQL**
   - Both should turn green (running)

   **Common Issues**:
   - If Apache won't start, port 80 might be in use
   - Solution: Change Apache port to 8080 in XAMPP config
   - If MySQL won't start, port 3306 might be in use
   - Solution: Stop other MySQL services or change port

### Step 4: Create the Database

1. **Open phpMyAdmin**:
   - Open your web browser
   - Go to: `http://localhost/phpmyadmin`

2. **Create Database**:
   - Click on "New" in the left sidebar
   - Database name: `library_db`
   - Collation: `utf8mb4_general_ci`
   - Click "Create"

3. **Import Database Schema**:
   - Click on the `library_db` database you just created
   - Click on "Import" tab at the top
   - Click "Choose File"
   - Select `database_schema.sql` from your project folder
   - Click "Go" at the bottom
   - You should see "Import has been successfully finished"

   **Alternative Method** (Manual):
   - Click on the `library_db` database
   - Click "SQL" tab
   - Open `database_schema.sql` in a text editor
   - Copy all the SQL code
   - Paste it in the SQL box
   - Click "Go"

### Step 5: Run the Project

1. **Access the Application**:
   - Open your web browser
   - Go to: `http://localhost/library_management_system`
   - You should see the landing page

2. **Create an Account**:
   - Click "Register" or "Create Account"
   - Fill in your details:
     - Name: Your full name
     - Email: Any email (e.g., admin@test.com)
     - Phone: 10-digit number (e.g., 9876543210)
     - Password: At least 6 characters
   - Click "Register Now"

3. **Login**:
   - Use the email and password you just created
   - Click "Login Now"
   - You'll be redirected to the Dashboard

4. **Use Sample Data** (Optional):
   - The database includes sample books and users
   - Login credentials for sample users:
     - Email: `john@example.com`
     - Password: `password123`

## 📖 User Guide

### Adding Books

1. Click "Add Book" in the navigation
2. Fill in book details:
   - Title (required)
   - Author (required)
   - ISBN (required, unique)
   - Publisher (optional)
   - Publication Year (optional)
   - Category (dropdown)
   - Quantity (required, minimum 1)
3. Click "Add Book"

### Viewing Books

1. Click "View Books" in the navigation
2. Use the search box to find specific books
3. Delete books using the "Delete" button
4. Available count shows how many copies are available

### Issuing Books

1. Click "Issue Book" in the navigation
2. Select a book from the dropdown (only available books shown)
3. Select a user to issue the book to
4. Set issue date (defaults to today)
5. Set due date (defaults to 14 days from today)
6. Click "Issue Book"

### Returning Books

1. Click "Return Book" in the navigation
2. View all currently issued books
3. See overdue status and days remaining
4. Click "Return" button to process return
5. View return history at the bottom

## 🎨 Features Walkthrough

### Dashboard
- View total books, available books, issued books, and registered users
- Quick action cards for common tasks
- Recent activity table showing latest book issues

### Responsive Design
- Automatically adjusts to mobile screens
- Mobile menu toggle for small devices
- Touch-friendly buttons and controls

### Form Validation
- JavaScript validation for instant feedback
- PHP validation for security
- Clear error messages

### Search Functionality
- Real-time search in book tables
- Searches across all columns
- Instant results without page reload

## 🔧 Troubleshooting

### Common Beginner Mistakes

1. **"Connection failed" error**:
   - Make sure MySQL is running in XAMPP
   - Check database name in `db_connect.php` is `library_db`
   - Verify database was created in phpMyAdmin

2. **Blank white page**:
   - Check if Apache is running
   - Check PHP error logs in XAMPP
   - Make sure all PHP files are in htdocs

3. **CSS not loading**:
   - Check file path: `assets/css/style.css`
   - Make sure files are in correct folders
   - Clear browser cache (Ctrl+F5)

4. **"Call to undefined function mysqli_connect"**:
   - Enable mysqli extension in php.ini
   - Restart Apache after changes

5. **Can't access localhost**:
   - Check if Apache is running (green in XAMPP)
   - Try: `http://127.0.0.1/library_management_system`
   - Check firewall settings

6. **Login not working**:
   - Make sure you registered first
   - Check caps lock (email is case-sensitive)
   - Verify password is at least 6 characters

### How to Enable Error Display (for debugging)

Add this to the top of any PHP file to see errors:

```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
```

## 📊 Database Tables

### users
- `id`: Unique user ID
- `name`: User's full name
- `email`: User's email (unique)
- `phone`: 10-digit phone number
- `password`: Hashed password
- `created_at`: Registration timestamp

### books
- `id`: Unique book ID
- `title`: Book title
- `author`: Author name
- `isbn`: ISBN number (unique)
- `publisher`: Publisher name
- `publication_year`: Year of publication
- `category`: Book category
- `quantity`: Total copies available
- `created_at`: Addition timestamp

### issued_books
- `id`: Unique issue ID
- `book_id`: Reference to books table
- `user_id`: Reference to users table
- `issue_date`: Date book was issued
- `due_date`: Date book should be returned
- `return_date`: Actual return date (NULL if not returned)
- `status`: 'issued' or 'returned'
- `created_at`: Issue timestamp

## 🔒 Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention using `mysqli_real_escape_string()`
- Session management for authentication
- Input validation (client-side and server-side)
- XSS protection using `htmlspecialchars()`

## 🎯 Future Enhancements (Ideas for Learning)

- Fine calculation for overdue books
- Email notifications for due dates
- User profile management
- Advanced search filters
- Book reservation system
- Export data to PDF/Excel
- Admin vs. regular user roles

## 📝 License

This project is created for educational purposes. Feel free to use and modify as needed.

## 🆘 Need Help?

If you face any issues:
1. Check the troubleshooting section above
2. Verify all steps were followed correctly
3. Check XAMPP error logs
4. Make sure all files are in correct locations
5. Ensure database was imported successfully

## 📞 Support

For questions or issues:
- Check the README again carefully
- Review the code comments
- Test with sample data first
- Verify XAMPP services are running

---

**Happy Coding! 🚀**

Remember: Every expert was once a beginner. Take your time to understand each part!
