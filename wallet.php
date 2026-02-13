<?php
require 'includes/db.php';
require_login();

$user_id = $_SESSION['user_id'];

// Fetch coin logs
$stmt = $pdo->prepare("SELECT * FROM coin_logs WHERE user_id = ? ORDER BY log_id DESC");
$stmt->execute([$user_id]);
$logs = $stmt->fetchAll();

// Fetch user balance
$stmt = $pdo->prepare("SELECT coins FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wallet - SkillCreati</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
        }
        th { 
            text-align: left; 
            padding: 15px; 
            color: var(--text-light); 
            border-bottom: 2px solid #eee; 
            background: #f8fafc;
        }
        td { 
            padding: 15px; 
            border-bottom: 1px solid #f1f5f9; 
        }
        .amount-pos { 
            color: #10b981; 
            font-weight: bold; 
        }
        .amount-neg { 
            color: #ef4444; 
            font-weight: bold; 
        }
        .balance-card {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .balance-card h3 {
            margin: 0 0 10px 0;
            font-size: 1rem;
            opacity: 0.9;
        }
        .balance-card h1 {
            margin: 0;
            font-size: 3rem;
        }
        .balance-card small {
            opacity: 0.8;
        }
        .no-transactions {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar">
        <div class="brand"><span>●</span> SkillCreati</div>
        <ul class="nav-links">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="my_requests.php">My Transactions</a></li>
            <li><a href="wallet.php" class="active">Wallet</a></li>
            <li><a href="profile.php">My Profile</a></li>
            <li><a href="contact_support.php">🎧 Contact Support</a></li>
            <li><a href="logout.php" style="color: var(--danger);">Logout</a></li>
        </ul>
        <a href="post_skill.php" class="btn-upload">+ Post Skill</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h3>My Wallet</h3>
            <div class="header-actions">
                <a href="notifications.php" class="icon-btn">🔔</a>
                <a href="profile.php">
                    <?php
                    $stmt = $pdo->prepare("SELECT profile_pic FROM users WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                    $profile = $stmt->fetch();
                    ?>
                    <img src="uploads/<?php echo e($profile['profile_pic']); ?>" class="avatar">
                </a>
            </div>
        </div>

        <div class="balance-card">
            <h3>Current Balance</h3>
            <h1><?php echo number_format($user['coins'], 2); ?></h1>
            <small>Coins Available</small>
        </div>

        <div class="card">
            <h3>Transaction History</h3>
            
            <?php if (empty($logs)): ?>
                <div class="no-transactions">
                    <p>📭 No transactions yet</p>
                    <p style="font-size: 0.9rem;">Start offering your skills or hire someone to get started!</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th style="text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($logs as $log): ?>
                            <tr>
                                <td><?php echo date("M d, Y - h:i A", strtotime($log['transaction_date'])); ?></td>
                                <td><?php echo e($log['description']); ?></td>
                                <td style="text-align: right;" class="<?php echo ($log['amount'] >= 0) ? 'amount-pos' : 'amount-neg'; ?>">
                                    <?php echo ($log['amount'] > 0) ? '+' : ''; ?><?php echo number_format($log['amount'], 2); ?> coins
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
