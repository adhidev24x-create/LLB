<?php
include 'includes/auth.php';
redirectIfNotLoggedIn();

include 'config/database.php';

// Get user profile data
$database = new Database();
$db = $database->getConnection();

$user_query = "SELECT u.*, p.bio, p.location, p.website 
               FROM users u 
               LEFT JOIN user_profiles p ON u.id = p.user_id 
               WHERE u.id = :user_id";
$user_stmt = $db->prepare($user_query);
$user_stmt->bindParam(':user_id', $_SESSION['user_id']);
$user_stmt->execute();
$user_data = $user_stmt->fetch(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="dashboard-header">
    <h1 class="welcome-message">
        Welcome, <?php echo htmlspecialchars($user_data['first_name'] . ' ' . $user_data['last_name']); ?>!
    </h1>
    <p>Here's your personalized dashboard</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <i class="fas fa-chart-line"></i>
        <div class="stat-number">1,254</div>
        <div class="stat-label">Total Visits</div>
    </div>
    
    <div class="stat-card">
        <i class="fas fa-users"></i>
        <div class="stat-number">524</div>
        <div class="stat-label">Active Users</div>
    </div>
    
    <div class="stat-card">
        <i class="fas fa-shopping-cart"></i>
        <div class="stat-number">89</div>
        <div class="stat-label">New Orders</div>
    </div>
    
    <div class="stat-card">
        <i class="fas fa-dollar-sign"></i>
        <div class="stat-number">$12,548</div>
        <div class="stat-label">Revenue</div>
    </div>
</div>

<div class="dashboard-content">
    <div class="content-grid">
        <div class="content-card">
            <h3><i class="fas fa-user"></i> Profile Information</h3>
            <div class="profile-info">
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user_data['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user_data['email']); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user_data['first_name'] . ' ' . $user_data['last_name']); ?></p>
                <?php if (!empty($user_data['bio'])): ?>
                    <p><strong>Bio:</strong> <?php echo htmlspecialchars($user_data['bio']); ?></p>
                <?php endif; ?>
                <?php if (!empty($user_data['location'])): ?>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($user_data['location']); ?></p>
                <?php endif; ?>
                <?php if (!empty($user_data['website'])): ?>
                    <p><strong>Website:</strong> <a href="<?php echo htmlspecialchars($user_data['website']); ?>" target="_blank"><?php echo htmlspecialchars($user_data['website']); ?></a></p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="content-card">
            <h3><i class="fas fa-chart-bar"></i> Recent Activity</h3>
            <ul class="activity-list">
                <li>Logged in successfully</li>
                <li>Updated profile information</li>
                <li>Viewed dashboard analytics</li>
                <li>Completed security check</li>
            </ul>
        </div>
    </div>
</div>

<style>
.content-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.content-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.content-card h3 {
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #667eea;
    padding-bottom: 10px;
}

.profile-info p {
    margin-bottom: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}

.activity-list {
    list-style: none;
}

.activity-list li {
    padding: 10px 0;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 20px;
}

.activity-list li:before {
    content: "•";
    color: #667eea;
    font-weight: bold;
    position: absolute;
    left: 0;
}

@media (max-width: 768px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>