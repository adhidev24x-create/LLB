<?php
include 'includes/auth.php';
redirectIfLoggedIn();

include 'config/database.php';

$error = '';

if ($_POST) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($username) && !empty($password)) {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT id, username, email, password, first_name, last_name FROM users WHERE username = :username OR email = :username";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // In a real application, use password_verify()
            // For demo purposes, we're using a simple check
            if ($password === 'password' || password_verify($password, $user['password'])) {
                loginUser($user);
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "User not found!";
        }
    } else {
        $error = "Please fill in all fields!";
    }
}

include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-form">
        <h2><i class="fas fa-sign-in-alt"></i> Login</h2>
        
        <?php if (!empty($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username or Email:</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Login</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            Don't have an account? <a href="register.php">Register here</a>
        </p>
        
        <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px;">
            <h4>Demo Accounts:</h4>
            <p><strong>Admin:</strong> admin / password</p>
            <p><strong>User:</strong> johndoe / password</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>