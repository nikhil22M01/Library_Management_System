<?php
/**
 * View Books Page
 * Displays all books in the library with search and delete functionality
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

// Handle delete request
if (isset($_GET['delete'])) {
    $book_id = intval($_GET['delete']);
    
    // Check if book is currently issued
    $check_query = "SELECT * FROM issued_books WHERE book_id = $book_id AND status = 'issued'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error_message = "Cannot delete book - it is currently issued to a user";
    } else {
        $delete_query = "DELETE FROM books WHERE id = $book_id";
        if (mysqli_query($conn, $delete_query)) {
            $success_message = "Book deleted successfully";
        } else {
            $error_message = "Error deleting book";
        }
    }
}

// Get all books
$query = "SELECT * FROM books ORDER BY title ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books - Library Management System</title>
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
                <li><a href="add_book.php">Add Book</a></li>
                <li><a href="view_books.php" class="active">View Books</a></li>
                <li><a href="issue_book.php">Issue Book</a></li>
                <li><a href="return_book.php">Return Book</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- View Books Content -->
    <div class="container">
        <div class="page-content">
            <h1>📚 All Books</h1>
            <p style="color: var(--text-light); margin-bottom: 2rem;">
                Browse and manage all books in the library
            </p>

            <!-- Success/Error Messages -->
            <?php if (isset($success_message)): ?>
                <div class="success-message">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="error-alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Books Table -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Book Collection</h3>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <input type="text" 
                               id="searchInput" 
                               class="form-control" 
                               placeholder="Search books..." 
                               onkeyup="searchTable('searchInput', 'booksTable')"
                               style="width: 250px; margin: 0;">
                        <a href="add_book.php" class="btn btn-primary">+ Add New Book</a>
                    </div>
                </div>

                <?php if (mysqli_num_rows($result) > 0): ?>
                    <table id="booksTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>ISBN</th>
                                <th>Category</th>
                                <th>Publisher</th>
                                <th>Year</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $serial = 1;
                            while ($row = mysqli_fetch_assoc($result)): 
                                // Check if book is available
                                $book_id = $row['id'];
                                $issued_count_query = "SELECT COUNT(*) as issued FROM issued_books WHERE book_id = $book_id AND status = 'issued'";
                                $issued_count_result = mysqli_query($conn, $issued_count_query);
                                $issued_count = mysqli_fetch_assoc($issued_count_result)['issued'];
                                $available = $row['quantity'] - $issued_count;
                            ?>
                                <tr>
                                    <td><?php echo $serial++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                    <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td><?php echo htmlspecialchars($row['publisher']); ?></td>
                                    <td><?php echo htmlspecialchars($row['publication_year']); ?></td>
                                    <td><?php echo $row['quantity']; ?></td>
                                    <td>
                                        <?php if ($available > 0): ?>
                                            <span class="badge badge-success">Available (<?php echo $available; ?>)</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Not Available</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="view_books.php?delete=<?php echo $row['id']; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirmDelete('<?php echo htmlspecialchars($row['title']); ?>')">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: var(--text-light); padding: 3rem;">
                        No books found in the library. <a href="add_book.php">Add your first book</a>
                    </p>
                <?php endif; ?>
            </div>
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
