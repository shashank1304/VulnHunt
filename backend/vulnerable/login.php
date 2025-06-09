<?php
$conn = mysqli_connect("localhost", "root", "", "vulnhunt");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$showLoginForm = true;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $sql);
    
    if ($result === false) {
        die("Query failed: " . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($result) == 1) {
        $showLoginForm = false;
    } else {
        echo "<div class='message error'>Invalid credentials</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f2f5;
        }
        .card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            width: 300px;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #1a73e8;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1557b0;
        }
        .home-btn {
            background-color: #6c757d;
            margin-top: 10px;
        }
        .home-btn:hover {
            background-color: #5a6268;
        }
        .message {
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
            text-align: center;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .welcome-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            width: 300px;
            text-align: center;
            border-top: 4px solid #28a745;
        }
        .welcome-message {
            font-size: 1.5rem;
            color: #155724;
            margin-bottom: 1rem;
        }
        .user-name {
            font-weight: bold;
            color: #1a73e8;
        }
    </style>
</head>
<body>

    <?php if ($showLoginForm): ?>
        <div class="card">
            <h2 style="text-align: center; color: #1a73e8;">Login</h2>
            <form method="POST">
                <div class="form-group">
                    <input name="username" placeholder="Username" required />
                </div>
                <div class="form-group">
                    <input name="password" placeholder="Password" type="password" required />
                </div>
                <button type="submit">Login</button>
            </form>
            <a href="../../index.html">
                <button type="button" class="home-btn">Back to Home</button>
            </a>
        </div>

    <?php else: ?>
        <div class="welcome-card">
            <div class="welcome-message">
                Welcome, <span class="user-name"><?php echo $user; ?></span>!
            </div>
            <!-- <p>You have successfully logged in.</p> -->
            <a href="../../index.html">
                <button type="button" class="home-btn">Back to Home</button>
            </a>
        </div>
    <?php endif; ?>

</body>
</html>
