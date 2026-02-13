<?php
require 'includes/db.php';

// Security & User Data
if (!isset($_SESSION['user_id'])) {
    if (isset($_GET['guest'])) { 
        $user_id = 0; 
        $is_guest = true; 
    } else { 
        header("Location: login.php"); 
        exit(); 
    }
} else {
    $user_id = $_SESSION['user_id'];
    $is_guest = false;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// FETCH SKILLS + LIKE COUNTS (with prepared statements)
$sql = "SELECT skills.*, users.username, users.profile_pic,
        (SELECT COUNT(*) FROM skill_likes WHERE skill_id = skills.skill_id) as like_count
        FROM skills 
        JOIN users ON skills.provider_id = users.user_id 
        WHERE skills.status = 'active'";

$params = [];

if (!$is_guest) {
    $sql .= " AND skills.provider_id != ?";
    $params[] = $user_id;
}

if ($search) {
    $sql .= " AND (skills.title LIKE ? OR skills.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY skills.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$feed = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SkillCreati</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .action-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-top: 15px; 
            padding-top: 10px; 
            border-top: 1px solid #f1f5f9; 
        }
        .action-btn { 
            display: flex; 
            align-items: center; 
            gap: 5px; 
            cursor: pointer; 
            color: var(--text-main);
            text-decoration: none;
        }
        .action-btn:hover { 
            color: var(--primary); 
        }
        .no-skills {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }
        .no-skills h3 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar">
        <div class="brand"><span>●</span> SkillCreati</div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Dashboard</a></li>
            
            <?php if(!$is_guest): ?>
                <li><a href="my_requests.php">My Transactions</a></li>
                <li><a href="wallet.php">Wallet</a></li>
                <li><a href="leaderboard.php">🏆 Leaderboard</a></li>
                <li><a href="profile.php">My Profile</a></li>
                <li><a href="contact_support.php">🎧 Contact Support</a></li>
                <li><a href="logout.php" style="color: var(--danger);">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Sign Up</a></li>
            <?php endif; ?>
        </ul>
        
        <?php if(!$is_guest): ?>
            <a href="post_skill.php" class="btn-upload">+ Post Skill</a>
        <?php endif; ?>
    </div>

    <div class="main-content">
        <div class="header">
            <form class="search-box" method="GET">
                <input type="text" name="search" placeholder="Search skills..." value="<?php echo e($search); ?>">
                <?php if($is_guest): ?>
                    <input type="hidden" name="guest" value="1">
                <?php endif; ?>
            </form>
            
            <?php if(!$is_guest): ?>
                <div class="header-actions">
                    <a href="notifications.php" class="icon-btn">
                        🔔
                        <?php
                        // Check unread notifications
                        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
                        $stmt->execute([$user_id]);
                        $unread = $stmt->fetch()['count'];
                        if ($unread > 0):
                        ?>
                            <div class="badge-dot"></div>
                        <?php endif; ?>
                    </a>
                    <a href="profile.php">
                        <img src="uploads/<?php echo e($user['profile_pic']); ?>" class="avatar">
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <h3 style="margin-bottom: 20px;">
            <?php if($search): ?>
                Search Results for "<?php echo e($search); ?>"
            <?php else: ?>
                Explore Skills
            <?php endif; ?>
        </h3>
        
        <?php if (empty($feed)): ?>
            <div class="no-skills">
                <?php if($search): ?>
                    <h3>No skills found</h3>
                    <p>Try different keywords or <a href="index.php<?php echo $is_guest ? '?guest=1' : ''; ?>">browse all skills</a></p>
                <?php else: ?>
                    <h3>No skills available yet</h3>
                    <p>Be the first to post a skill!</p>
                    <?php if(!$is_guest): ?>
                        <a href="post_skill.php" class="btn btn-primary" style="margin-top: 20px;">Post Your First Skill</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach($feed as $skill): ?>
                    <div class="col card" style="min-width: 300px;">
                        <img src="uploads/<?php echo e($skill['image']); ?>" 
                             style="width:100%; height:180px; object-fit:cover; border-radius:12px; margin-bottom:10px;"
                             alt="<?php echo e($skill['title']); ?>">
                        
                        <div style="display:flex; align-items:center; gap:10px; margin-bottom:5px;">
                            <img src="uploads/<?php echo e($skill['profile_pic']); ?>" 
                                 class="avatar" style="width:30px; height:30px;">
                            <span style="font-weight:bold; font-size:0.9rem;">
                                <?php echo e($skill['username']); ?>
                            </span>
                        </div>

                        <h4 style="margin: 5px 0;"><?php echo e($skill['title']); ?></h4>
                        <p class="text-muted" style="font-size:0.9rem; margin-bottom: 10px;">
                            <?php echo e(substr($skill['description'], 0, 60)); ?>...
                        </p>
                        
                        <!-- DEBUG: Show skill_id -->
                        <small style="color: #999;">ID: <?php echo $skill['skill_id']; ?></small>

                        <div class="action-bar">
                            <span style="color: var(--seeker); font-weight:bold;">
                                <?php echo number_format($skill['price'], 0); ?> Coins
                            </span>
                            
                            <div style="display: flex; gap: 15px;">
                                <?php if(!$is_guest): ?>
                                    <a href="actions.php?action=like&id=<?php echo $skill['skill_id']; ?>" class="action-btn">
                                        ❤️ <?php echo $skill['like_count']; ?>
                                    </a>
                                    <a href="view_post.php?id=<?php echo $skill['skill_id']; ?>" class="action-btn">
                                        💬 Comment
                                    </a>
                                    <a href="request_service.php?id=<?php echo $skill['skill_id']; ?>" 
                                       class="btn btn-primary" style="padding: 5px 15px; font-size: 0.8rem;">
                                        Hire
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.8rem;">
                                        Login to Hire
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>