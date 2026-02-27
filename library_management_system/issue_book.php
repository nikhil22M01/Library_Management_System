<?php
/**
 * Issue Book Page
 * Allows issuing books to registered users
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

// Get all available books (with quantity > 0)
$books_query = "SELECT * FROM books WHERE quantity > 0 ORDER BY title ASC";
$books_result = mysqli_query($conn, $books_query);

// Get all users
$users_query = "SELECT * FROM users ORDER BY name ASC";
$users_result = mysqli_query($conn, $users_query);

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_id = intval($_POST['book_id']);
    $user_id = intval($_POST['user_id']);
    $issue_date = mysqli_real_escape_string($conn, $_POST['issue_date']);
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);
    
    // Validation
    $errors = array();
    
    if (empty($book_id)) {
        $errors[] = "Please select a book";
    }
    
    if (empty($user_id)) {
        $errors[] = "Please select a user";
    }
    
    if (empty($issue_date)) {
        $errors[] = "Issue date is required";
    }
    
    if (empty($due_date)) {
        $errors[] = "Due date is required";
    }
    
    // Check if book is available
    $check_book = "SELECT * FROM books WHERE id = $book_id";
    $book_data = mysqli_fetch_assoc(mysqli_query($conn, $check_book));
    
    // Count issued books
    $issued_count_query = "SELECT COUNT(*) as issued FROM issued_books WHERE book_id = $book_id AND status = 'issued'";
    $issued_count = mysqli_fetch_assoc(mysqli_query($conn, $issued_count_query))['issued'];
    
    if ($book_data['quantity'] <= $issued_count) {
        $errors[] = "This book is not available (all copies are issued)";
    }
    
    // Check if user already has this book
    $user_has_book = "SELECT * FROM issued_books WHERE book_id = $book_id AND user_id = $user_id AND status = 'issued'";
    if (mysqli_num_rows(mysqli_query($conn, $user_has_book)) > 0) {
        $errors[] = "This user has already borrowed this book";
    }
    
    if (empty($errors)) {
        // Insert issue record
        $insert_query = "INSERT INTO issued_books (book_id, user_id, issue_date, due_date, status, created_at) 
                        VALUES ($book_id, $user_id, '$issue_date', '$due_date', 'issued', NOW())";
        
        if (mysqli_query($conn, $insert_query)) {
            $success_message = "Book issued successfully!";
        } else {
            $error_message = "Error issuing book: " . mysqli_error($conn);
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
    <title>Issue Book - Library Management System</title>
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
                <li><a href="view_books.php">View Books</a></li>
                <li><a href="issue_book.php" class="active">Issue Book</a></li>
                <li><a href="return_book.php">Return Book</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Issue Book Form -->
    <div class="container">
        <div class="form-container" style="max-width: 600px;">
            <div class="form-header">
                <h2>📤 Issue Book</h2>
                <p style="color: var(--text-light);">Issue a book to a registered user</p>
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

            <!-- Issue Form -->
            <form method="POST" action="issue_book.php" onsubmit="return validateIssueForm()">
                <div class="form-group">
                    <label for="book_id">Select Book *</label>
                    <select id="book_id" name="book_id" class="form-control">
                        <option value="">-- Choose a Book --</option>
                        <?php while ($book = mysqli_fetch_assoc($books_result)): ?>
                            <?php
                            // Get available count
                            $bid = $book['id'];
                            $issued_q = "SELECT COUNT(*) as issued FROM issued_books WHERE book_id = $bid AND status = 'issued'";
                            $issued_c = mysqli_fetch_assoc(mysqli_query($conn, $issued_q))['issued'];
                            $avail = $book['quantity'] - $issued_c;
                            ?>
                            <?php if ($avail > 0): ?>
                                <option value="<?php echo $book['id']; ?>">
                                    <?php echo htmlspecialchars($book['title']); ?> 
                                    by <?php echo htmlspecialchars($book['author']); ?> 
                                    (Available: <?php echo $avail; ?>)
                                </option>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </select>
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="user_id">Select User *</label>
                    <select id="user_id" name="user_id" class="form-control">
                        <option value="">-- Choose a User --</option>
                        <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                            <option value="<?php echo $user['id']; ?>">
                                <?php echo htmlspecialchars($user['name']); ?> 
                                (<?php echo htmlspecialchars($user['email']); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="issue_date">Issue Date *</label>
                    <input type="date" 
                           id="issue_date" 
                           name="issue_date" 
                           class="form-control">
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="due_date">Due Date *</label>
                    <input type="date" 
                           id="due_date" 
                           name="due_date" 
                           class="form-control">
                    <div class="error-message"></div>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-success" style="flex: 1;">
                        Issue Book
                    </button>
                    <a href="return_book.php" class="btn btn-secondary" style="flex: 1; text-align: center; line-height: 1.5;">
                        Return Book
                    </a>
                </div>
            </form>
        </div>

        <!-- Recently Issued Books -->
        <?php
        $recent_issued = "SELECT ib.*, b.title, b.author, u.name as user_name 
                         FROM issued_books ib 
                         JOIN books b ON ib.book_id = b.id 
                         JOIN users u ON ib.user_id = u.id 
                         WHERE ib.status = 'issued'
                         ORDER BY ib.issue_date DESC 
                         LIMIT 10";
        $recent_result = mysqli_query($conn, $recent_issued);
        ?>

        <div class="table-container" style="margin-top: 3rem;">
            <div class="table-header">
                <h3 class="table-title">Currently Issued Books</h3>
            </div>

            <?php if (mysqli_num_rows($recent_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Author</th>
                            <th>Issued To</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($recent_result)): ?>
                            <?php
                            // Check if overdue
                            $is_overdue = strtotime($row['due_date']) < time();
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['author']); ?></td>
                                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['issue_date'])); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['due_date'])); ?></td>
                                <td>
                                    <?php if ($is_overdue): ?>
                                        <span class="badge badge-danger">Overdue</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Active</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: var(--text-light); padding: 2rem;">
                    No books currently issued
                </p>
            <?php endif; ?>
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
