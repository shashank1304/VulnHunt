<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
echo "Welcome, " . htmlspecialchars($_SESSION['username']);
?>
<a href="search.php">Search</a> |
<a href="upload.php">Upload</a> |
<a href="logout.php">Logout</a>

