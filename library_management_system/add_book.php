<?php
/**
 * Add Book Page
 * Allows adding new books to the library
 */

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Include database connection
require_once 'includes/db_connect.php';

// Initialize variables
$success_message = '';
$error_message = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data and sanitize
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $author = mysqli_real_escape_string($conn, trim($_POST['author']));
    $isbn = mysqli_real_escape_string($conn, trim($_POST['isbn']));
    $publisher = mysqli_real_escape_string($conn, trim($_POST['publisher']));
    $publication_year = mysqli_real_escape_string($conn, trim($_POST['publication_year']));
    $category = mysqli_real_escape_string($conn, trim($_POST['category']));
    $quantity = intval($_POST['quantity']);
    
    // Server-side validation
    $errors = array();
    
    if (empty($title)) {
        $errors[] = "Book title is required";
    }
    
    if (empty($author)) {
        $errors[] = "Author name is required";
    }
    
    if (empty($isbn)) {
        $errors[] = "ISBN is required";
    }
    
    // Check if ISBN already exists
    $isbn_check = "SELECT * FROM books WHERE isbn = '$isbn'";
    $isbn_result = mysqli_query($conn, $isbn_check);
    if (mysqli_num_rows($isbn_result) > 0) {
        $errors[] = "A book with this ISBN already exists";
    }
    
    if ($quantity < 1) {
        $errors[] = "Quantity must be at least 1";
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        $insert_query = "INSERT INTO books (title, author, isbn, publisher, publication_year, category, quantity, created_at) 
                        VALUES ('$title', '$author', '$isbn', '$publisher', '$publication_year', '$category', $quantity, NOW())";
        
        if (mysqli_query($conn, $insert_query)) {
            $success_message = "Book added successfully!";
            // Clear form
            $title = $author = $isbn = $publisher = $publication_year = $category = '';
            $quantity = 1;
        } else {
            $error_message = "Error adding book: " . mysqli_error($conn);
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book - Library Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="dashboard.php" class="nav-brand">
                📚 LibraryMS
            </a>
            <button class="menu-toggle">☰</button>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="add_book.php" class="active">Add Book</a></li>
                <li><a href="view_books.php">View Books</a></li>
                <li><a href="issue_book.php">Issue Book</a></li>
                <li><a href="return_book.php">Return Book</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Add Book Form -->
    <div class="container">
        <div class="form-container" style="max-width: 700px;">
            <div class="form-header">
                <h2>📖 Add New Book</h2>
                <p style="color: var(--text-light);">Add a new book to the library collection</p>
            </div>

            <!-- Success Message -->
            <?php if (!empty($success_message)): ?>
                <div class="success-message">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <!-- Error Message -->
            <?php if (!empty($error_message)): ?>
                <div class="error-alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Add Book Form -->
            <form method="POST" action="add_book.php" onsubmit="return validateBookForm()">
                <div class="form-group">
                    <label for="title">Book Title *</label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           class="form-control" 
                           placeholder="Enter book title"
                           value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>">
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="author">Author Name *</label>
                    <input type="text" 
                           id="author" 
                           name="author" 
                           class="form-control" 
                           placeholder="Enter author name"
                           value="<?php echo isset($author) ? htmlspecialchars($author) : ''; ?>">
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="isbn">ISBN *</label>
                    <input type="text" 
                           id="isbn" 
                           name="isbn" 
                           class="form-control" 
                           placeholder="Enter ISBN (e.g., 978-3-16-148410-0)"
                           value="<?php echo isset($isbn) ? htmlspecialchars($isbn) : ''; ?>">
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="publisher">Publisher</label>
                    <input type="text" 
                           id="publisher" 
                           name="publisher" 
                           class="form-control" 
                           placeholder="Enter publisher name"
                           value="<?php echo isset($publisher) ? htmlspecialchars($publisher) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="publication_year">Publication Year</label>
                    <input type="number" 
                           id="publication_year" 
                           name="publication_year" 
                           class="form-control" 
                           placeholder="e.g., 2023"
                           min="1900"
                           max="<?php echo date('Y'); ?>"
                           value="<?php echo isset($publication_year) ? htmlspecialchars($publication_year) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" class="form-control">
                        <option value="Fiction" <?php echo (isset($category) && $category == 'Fiction') ? 'selected' : ''; ?>>Fiction</option>
                        <option value="Non-Fiction" <?php echo (isset($category) && $category == 'Non-Fiction') ? 'selected' : ''; ?>>Non-Fiction</option>
                        <option value="Science" <?php echo (isset($category) && $category == 'Science') ? 'selected' : ''; ?>>Science</option>
                        <option value="Technology" <?php echo (isset($category) && $category == 'Technology') ? 'selected' : ''; ?>>Technology</option>
                        <option value="History" <?php echo (isset($category) && $category == 'History') ? 'selected' : ''; ?>>History</option>
                        <option value="Biography" <?php echo (isset($category) && $category == 'Biography') ? 'selected' : ''; ?>>Biography</option>
                        <option value="Children" <?php echo (isset($category) && $category == 'Children') ? 'selected' : ''; ?>>Children</option>
                        <option value="Other" <?php echo (isset($category) && $category == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" 
                           id="quantity" 
                           name="quantity" 
                           class="form-control" 
                           placeholder="Enter quantity"
                           min="1"
                           value="<?php echo isset($quantity) ? $quantity : '1'; ?>">
                    <div class="error-message"></div>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-success" style="flex: 1;">
                        Add Book
                    </button>
                    <a href="view_books.php" class="btn btn-secondary" style="flex: 1; text-align: center; line-height: 1.5;">
                        View All Books
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Library Management System. All rights reserved.</p>
    </footer>

    <!-- JavaScript -->
    <script src="assets/js/script.js"></script>
</body>
</html>
