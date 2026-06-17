<?php
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$post = getPostById($conn, $_GET['id']);
if (!$post) {
    redirect('index.php');
}

// Increment views
incrementViews($conn, $post['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - BlogSphere</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">📝 BlogSphere</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="blog.php">All Posts</a>
            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                    <a href="admin/dashboard.php">Admin Panel</a>
                <?php else: ?>
                    <a href="user/dashboard.php">Dashboard</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="signin.php">Sign In</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <div class="container">
        <div class="card" style="padding: 2rem;">
            <?php if ($post['image']): ?>
                <img src="assets/uploads/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" style="width: 100%; border-radius: 15px; margin-bottom: 2rem;">
            <?php endif; ?>
            
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($post['title']); ?></h1>
            
            <div class="card-meta" style="margin-bottom: 2rem;">
                By <?php echo $post['author_name']; ?> • 
                <?php echo date('F d, Y', strtotime($post['created_at'])); ?> • 
                Category: <?php echo $post['category'] ?: 'General'; ?> • 
                👁️ <?php echo $post['views'] + 1; ?> views
            </div>
            
            <div style="line-height: 1.8; font-size: 1.1rem;">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>
            
            <div style="margin-top: 3rem;">
                <a href="blog.php" class="btn btn-outline">← Back to All Posts</a>
            </div>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>