<?php
require_once '../config/database.php';

if (!isLoggedIn() || isAdmin()) {
    redirect('../signin.php');
}

$myPosts = mysqli_query($conn, "SELECT * FROM posts WHERE author_id = {$_SESSION['user_id']} ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - BlogSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">📝 My Dashboard</div>
        <div class="nav-links">
            <a href="../index.php">Home</a>
            <a href="../blog.php">All Posts</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <h1 style="color: white;">Welcome, <?php echo $_SESSION['full_name']; ?>!</h1>
        <p style="color: rgba(255,255,255,0.9); margin-bottom: 2rem;">Your personal blog dashboard</p>
        
        <div class="card" style="padding: 1.5rem;">
            <h3>Your Published Posts</h3>
            
            <?php if (mysqli_num_rows($myPosts) == 0): ?>
                <p>You haven't published any posts yet. As a user, you can read and comment on posts!</p>
            <?php else: ?>
                <?php while ($post = mysqli_fetch_assoc($myPosts)): ?>
                    <div style="border-bottom: 1px solid #eee; padding: 1rem 0;">
                        <h4><?php echo htmlspecialchars($post['title']); ?></h4>
                        <p style="color: #888;">
                            Published: <?php echo date('M d, Y', strtotime($post['created_at'])); ?> • 
                            👁️ <?php echo $post['views']; ?> views
                        </p>
                        <a href="../post.php?id=<?php echo $post['id']; ?>" class="btn btn-outline" style="padding: 0.3rem 1rem; font-size: 0.9rem;">Read Post</a>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        
        <div class="card" style="padding: 1.5rem; margin-top: 1.5rem;">
            <h3>Quick Stats</h3>
            <p>📊 Total posts you've written: <?php echo mysqli_num_rows($myPosts); ?></p>
            <p>🎯 Keep reading and engaging with the community!</p>
        </div>
    </div>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>