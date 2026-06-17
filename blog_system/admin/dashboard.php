<?php
// File: admin/dashboard.php
require_once '../config/database.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('../signin.php');
}

// Get statistics
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$totalPosts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM posts"))['count'];
$totalViews = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(views) as total FROM posts"))['total'];
$recentPosts = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BlogSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    
</head>
<body>
    <nav class="navbar">
        <div class="logo">Admin Panel - <?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="posts.php">Manage Posts</a>
            <a href="../index.php">View Site</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <h1 style="color: white; margin-bottom: 0.5rem;">Admin Dashboard</h1>
        <p style="color: rgba(255,255,255,0.9); margin-bottom: 2rem;">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalUsers; ?></div>
                <p>Total Users</p>
                <small>Registered members</small>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalPosts; ?></div>
                <p>Total Posts</p>
                <small>Blog articles</small>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalViews ?: 0; ?></div>
                <p>Total Views</p>
                <small>Page impressions</small>
            </div>
        </div>
        
        <div class="card" style="padding: 1.5rem;">
            <h3>📝 Recent Posts</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #eee;">
                        <th style="text-align: left; padding: 0.75rem;">Title</th>
                        <th style="text-align: left; padding: 0.75rem;">Category</th>
                        <th style="text-align: left; padding: 0.75rem;">Views</th>
                        <th style="text-align: left; padding: 0.75rem;">Date</th>
                        <th style="text-align: left; padding: 0.75rem;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($post = mysqli_fetch_assoc($recentPosts)): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 0.75rem;"><?php echo htmlspecialchars($post['title']); ?></td>
                        <td style="padding: 0.75rem;"><?php echo $post['category'] ?: 'General'; ?></td>
                        <td style="padding: 0.75rem;">👁️ <?php echo $post['views']; ?></td>
                        <td style="padding: 0.75rem;"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></td>
                        <td style="padding: 0.75rem;">
                            <a href="edit_post.php?id=<?php echo $post['id']; ?>" style="color: #667eea;">Edit</a> |
                            <a href="delete_post.php?id=<?php echo $post['id']; ?>" style="color: #c00;" onclick="return confirm('Delete this post permanently?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 2rem; text-align: center;">
            <a href="posts.php" class="btn">➕ Create New Post</a>
        </div>
    </div>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>