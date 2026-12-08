<?php include 'db.php'; ?> <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $portal_name; ?> | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Welcome to <?php echo $portal_name; ?></h2> 
        
        <p>Register to start your assessment</p>

        <form action="auth.php" method="POST">
            <input type="text" name="username" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="register">Enter Portal</button>
        </form>
    </div>
</body>
</html>