<?php
/**
 * Dashboard Page
 * Main page after login - shows statistics and quick links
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

// Get user information
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Get total books count
$books_query = "SELECT COUNT(*) as total FROM books";
$books_result = mysqli_query($conn, $books_query);
$total_books = mysqli_fetch_assoc($books_result)['total'];

// Get available books count
$available_query = "SELECT SUM(quantity) as available FROM books";
$available_result = mysqli_query($conn, $available_query);
$available_books = mysqli_fetch_assoc($available_result)['available'];

// Get total issued books count
$issued_query = "SELECT COUNT(*) as total FROM issued_books WHERE status = 'issued'";
$issued_result = mysqli_query($conn, $issued_query);
$issued_books = mysqli_fetch_assoc($issued_result)['total'];

// Get total users count
$users_query = "SELECT COUNT(*) as total FROM users";
$users_result = mysqli_query($conn, $users_query);
$total_users = mysqli_fetch_assoc($users_result)['total'];

// Get recent issued books
$recent_query = "SELECT ib.*, b.title as book_title, u.name as user_name 
                FROM issued_books ib 
                JOIN books b ON ib.book_id = b.id 
                JOIN users u ON ib.user_id = u.id 
                ORDER BY ib.issue_date DESC 
                LIMIT 5";
$recent_result = mysqli_query($conn, $recent_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Library Management System</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="add_book.php">Add Book</a></li>
                <li><a href="view_books.php">View Books</a></li>
                <li><a href="issue_book.php">Issue Book</a></li>
                <li><a href="return_book.php">Return Book</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container">
        <div class="page-content">
            <!-- Welcome Header -->
            <div style="margin-bottom: 2rem;">
                <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>! 👋</h1>
                <p style="color: var(--text-light); font-size: 1.1rem;">
                    Here's your library overview
                </p>
            </div>

            <!-- Statistics Cards -->
            <div class="dashboard-stats">
                <div class="stat-card" style="border-left-color: var(--primary-color);">
                    <div class="stat-icon" style="background: linear-gradient(135deg, var(--primary-color), #3d7fa0); color: white; border-radius: 10px;">
                        📚
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_books; ?></h3>
                        <p>Total Books</p>
                    </div>
                </div>

                <div class="stat-card" style="border-left-color: var(--success);">
                    <div class="stat-icon" style="background: linear-gradient(135deg, var(--success), #2ecc71); color: white; border-radius: 10px;">
                        ✅
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $available_books; ?></h3>
                        <p>Available Books</p>
                    </div>
                </div>

                <div class="stat-card" style="border-left-color: var(--warning);">
                    <div class="stat-icon" style="background: linear-gradient(135deg, var(--warning), #f1c40f); color: white; border-radius: 10px;">
                        📋
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $issued_books; ?></h3>
                        <p>Issued Books</p>
                    </div>
                </div>

                <div class="stat-card" style="border-left-color: var(--secondary-color);">
                    <div class="stat-icon" style="background: linear-gradient(135deg, var(--secondary-color), #4daf7c); color: white; border-radius: 10px;">
                        👥
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_users; ?></h3>
                        <p>Registered Users</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="cards-grid" style="margin-top: 3rem;">
                <div class="card">
                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">📖 Add New Book</h3>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">
                        Add a new book to the library collection
                    </p>
                    <a href="add_book.php" class="btn btn-primary">Add Book</a>
                </div>

                <div class="card">
                    <h3 style="color: var(--success); margin-bottom: 1rem;">📚 View All Books</h3>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">
                        Browse and manage all books in the library
                    </p>
                    <a href="view_books.php" class="btn btn-success">View Books</a>
                </div>

                <div class="card">
                    <h3 style="color: var(--warning); margin-bottom: 1rem;">📤 Issue Book</h3>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">
                        Issue a book to a registered user
                    </p>
                    <a href="issue_book.php" class="btn btn-success" style="background: linear-gradient(135deg, var(--warning), #f1c40f);">Issue Book</a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="table-container" style="margin-top: 3rem;">
                <div class="table-header">
                    <h3 class="table-title">Recent Book Issues</h3>
                </div>

                <?php if (mysqli_num_rows($recent_result) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Issued To</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($recent_result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['issue_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['due_date'])); ?></td>
                                    <td>
                                        <?php if ($row['status'] == 'issued'): ?>
                                            <span class="badge badge-warning">Issued</span>
                                        <?php else: ?>
                                            <span class="badge badge-success">Returned</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: var(--text-light); padding: 2rem;">
                        No recent book issues found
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
