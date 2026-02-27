<?php
/**
 * Return Book Page
 * Handles book returns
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

// Handle return request
if (isset($_GET['return'])) {
    $issue_id = intval($_GET['return']);
    
    // Update status to returned
    $return_query = "UPDATE issued_books SET status = 'returned', return_date = NOW() WHERE id = $issue_id";
    
    if (mysqli_query($conn, $return_query)) {
        $success_message = "Book returned successfully!";
    } else {
        $error_message = "Error returning book";
    }
}

// Get all issued books
$query = "SELECT ib.*, b.title, b.author, b.isbn, u.name as user_name, u.email 
          FROM issued_books ib 
          JOIN books b ON ib.book_id = b.id 
          JOIN users u ON ib.user_id = u.id 
          WHERE ib.status = 'issued'
          ORDER BY ib.due_date ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Book - Library Management System</title>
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
                <li><a href="issue_book.php">Issue Book</a></li>
                <li><a href="return_book.php" class="active">Return Book</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Return Book Content -->
    <div class="container">
        <div class="page-content">
            <h1>📥 Return Book</h1>
            <p style="color: var(--text-light); margin-bottom: 2rem;">
                Process book returns and view all issued books
            </p>

            <!-- Success/Error Messages -->
            <?php if (!empty($success_message)): ?>
                <div class="success-message">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="error-alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Issued Books Table -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Currently Issued Books</h3>
                    <div>
                        <input type="text" 
                               id="searchInput" 
                               class="form-control" 
                               placeholder="Search..." 
                               onkeyup="searchTable('searchInput', 'issuedBooksTable')"
                               style="width: 250px; margin: 0;">
                    </div>
                </div>

                <?php if (mysqli_num_rows($result) > 0): ?>
                    <table id="issuedBooksTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>ISBN</th>
                                <th>Issued To</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Days Left</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $serial = 1;
                            while ($row = mysqli_fetch_assoc($result)): 
                                // Calculate days until due
                                $today = new DateTime();
                                $due_date = new DateTime($row['due_date']);
                                $days_diff = $today->diff($due_date)->days;
                                $is_overdue = $today > $due_date;
                            ?>
                                <tr>
                                    <td><?php echo $serial++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                    <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($row['user_name']); ?>
                                        <br>
                                        <small style="color: var(--text-light);">
                                            <?php echo htmlspecialchars($row['email']); ?>
                                        </small>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($row['issue_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['due_date'])); ?></td>
                                    <td>
                                        <?php if ($is_overdue): ?>
                                            <span style="color: var(--danger); font-weight: bold;">
                                                <?php echo $days_diff; ?> days overdue
                                            </span>
                                        <?php else: ?>
                                            <span style="color: var(--success);">
                                                <?php echo $days_diff; ?> days left
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($is_overdue): ?>
                                            <span class="badge badge-danger">Overdue</span>
                                        <?php else: ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="return_book.php?return=<?php echo $row['id']; ?>" 
                                           class="btn btn-success btn-sm"
                                           onclick="return confirmReturn('<?php echo htmlspecialchars($row['title']); ?>')">
                                            Return
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: var(--text-light); padding: 3rem;">
                        No books currently issued. <a href="issue_book.php">Issue a book</a>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Return History -->
            <?php
            $history_query = "SELECT ib.*, b.title, b.author, u.name as user_name 
                             FROM issued_books ib 
                             JOIN books b ON ib.book_id = b.id 
                             JOIN users u ON ib.user_id = u.id 
                             WHERE ib.status = 'returned'
                             ORDER BY ib.return_date DESC 
                             LIMIT 10";
            $history_result = mysqli_query($conn, $history_query);
            ?>

            <?php if (mysqli_num_rows($history_result) > 0): ?>
                <div class="table-container" style="margin-top: 3rem;">
                    <div class="table-header">
                        <h3 class="table-title">Recent Returns</h3>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Borrowed By</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($history_result)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['issue_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['due_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['return_date'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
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
