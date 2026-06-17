<?php
// File: config/database.php
session_start();

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'blog_system_db';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to avoid encoding issues
mysqli_set_charset($conn, "utf8");

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Function to get all posts
function getAllPosts($conn, $limit = null) {
    $sql = "SELECT * FROM posts ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    return mysqli_query($conn, $sql);
}

// Function to get post by ID
function getPostById($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    $sql = "SELECT * FROM posts WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

// Function to increment post views
function incrementViews($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    mysqli_query($conn, "UPDATE posts SET views = views + 1 WHERE id = $id");
}
?>