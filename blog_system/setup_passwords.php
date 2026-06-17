<?php
// File: setup_passwords.php
// Run this file once to get correct password hashes
// Access: http://localhost/blog_system/setup_passwords.php

echo "<!DOCTYPE html>
<html>
<head>
    <title>Password Setup - Blog System</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        code { background: #333; color: #0f0; padding: 10px; display: block; margin: 10px 0; border-radius: 5px; }
        .success { color: green; }
        .error { color: red; }
        pre { background: #f4f4f4; padding: 15px; overflow-x: auto; border-radius: 5px; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔐 Blog System - Password Setup</h1>";

// Generate password hashes
$admin_password = 'admin123';
$user_password = 'user123';

$admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);
$user_hash = password_hash($user_password, PASSWORD_DEFAULT);

echo "<h2>Generated Password Hashes</h2>";
echo "<p><strong>Admin Password:</strong> 'admin123'</p>";
echo "<p><strong>Admin Hash:</strong> <code>" . htmlspecialchars($admin_hash) . "</code></p>";
echo "<p><strong>User Password:</strong> 'user123'</p>";
echo "<p><strong>User Hash:</strong> <code>" . htmlspecialchars($user_hash) . "</code></p>";

echo "<h2>✅ Complete SQL to Run in phpMyAdmin</h2>";
echo "<p>Copy and run this SQL in phpMyAdmin:</p>";

$sql = "
-- First, clear existing data
TRUNCATE TABLE posts;
TRUNCATE TABLE users;

-- Insert Admin with correct hash
INSERT INTO users (username, password, full_name, email, role) 
VALUES ('admin', '" . $admin_hash . "', 'Administrator', 'admin@blog.com', 'admin');

-- Insert Regular User
INSERT INTO users (username, password, full_name, email, role) 
VALUES ('john', '" . $user_hash . "', 'John Doe', 'john@example.com', 'user');

-- Insert sample posts
INSERT INTO posts (title, content, author_id, author_name, category, views) 
VALUES 
('Welcome to Our Blog', 'This is your first blog post. Start sharing your amazing content with the world!', 1, 'Administrator', 'Announcement', 120),
('Web Development Tips', 'Learn the best practices for modern web development...', 1, 'Administrator', 'Technology', 85),
('Travel Adventures', 'Explore amazing destinations and travel tips...', 1, 'Administrator', 'Travel', 200);
";

echo "<pre style='background:#333;color:#0f0;padding:15px;overflow:auto;'>" . htmlspecialchars($sql) . "</pre>";

echo "<h2>📝 Manual Setup Instructions</h2>
<ol>
    <li>Copy the SQL code above</li>
    <li>Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>
    <li>Select 'blog_system_db' database</li>
    <li>Click on 'SQL' tab</li>
    <li>Paste the SQL code</li>
    <li>Click 'Go' button</li>
    <li>Return to login page: <a href='signin.php'>signin.php</a></li>
</ol>";

echo "<h2>🎯 Test Credentials</h2>
<ul>
    <li><strong>Admin:</strong> username = 'admin' | password = 'admin123'</li>
    <li><strong>User:</strong> username = 'john' | password = 'user123'</li>
</ul>";

echo "<hr>";
echo "<a href='signin.php' style='display: inline-block; background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page →</a>";

echo "</div></body></html>";
?>