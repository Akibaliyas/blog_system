<?php
require_once 'config/database.php';

$posts = getAllPosts($conn, 6);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogSphere - Modern Blog Platform</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title><?php echo $title ?? 'BlogSphere - Modern Blog Platform'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="">BlogSphere</div>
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
                <a href="signup.php">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <div class="container">
        <div style="text-align: center; margin: 3rem 0;">
            <h1 style="font-size: 3rem; color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">
                Welcome to BlogSphere
            </h1>
            <p style="font-size: 1.2rem; color: rgba(255,255,255,0.9); margin-top: 1rem;">
                Share your thoughts with the world
            </p>
        </div>
        
        <div class="posts-grid">
            <?php while ($post = mysqli_fetch_assoc($posts)): ?>
                <div class="card">
                    <?php if ($post['image']): ?>
                        <img src="assets/uploads/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" class="card-image">
                    <?php else: ?>
                        <img src="https://picsum.photos/400/250?random=<?php echo $post['id']; ?>" alt="Blog image" class="card-image">
                    <?php endif; ?>
                    <div class="card-content">
                        <div class="card-meta">
                            By <?php echo $post['author_name']; ?> • 
                            <?php echo date('M d, Y', strtotime($post['created_at'])); ?> • 
                            👁️ <?php echo $post['views']; ?> views
                        </div>
                        <h2 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h2>
                        <p class="card-excerpt">
                            <?php echo substr(htmlspecialchars($post['content']), 0, 120); ?>...
                        </p>
                        <a href="post.php?id=<?php echo $post['id']; ?>" class="btn">Read More →</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>