<?php
require 'includes/db.php';
require 'includes/csrf.php';
require_login();

$user_id = $_SESSION['user_id'];
$skill_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$msg = "";
$msg_type = "";

// Fetch Skill
$stmt = $pdo->prepare("SELECT * FROM skills WHERE skill_id = ?");
$stmt->execute([$skill_id]);
$skill = $stmt->fetch();

if (!$skill) {
    die("Skill not found.");
}

// Check if user is trying to hire themselves
if ($skill['provider_id'] == $user_id) {
    die("You cannot hire yourself!");
}

// Fetch User Balance
$stmt = $pdo->prepare("SELECT coins FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// HANDLE TRANSACTION
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_csrf_token();
    
    // Check sufficient balance
    if ($user['coins'] < $skill['price']) {
        $msg = "Insufficient funds! You need " . number_format($skill['price'] - $user['coins'], 2) . " more coins.";
        $msg_type = "error";
    } else {
        $pdo->beginTransaction();
        try {
            // 1. Deduct from Seeker (Escrow Hold)
            $stmt = $pdo->prepare("UPDATE users SET coins = coins - ? WHERE user_id = ?");
            $stmt->execute([$skill['price'], $user_id]);
            
            // 2. Create Request (Status: Pending)
            $stmt = $pdo->prepare("INSERT INTO requests (seeker_id, provider_id, skill_id, amount, status, created_at) 
                                   VALUES (?, ?, ?, ?, 'pending', NOW())");
            $stmt->execute([$user_id, $skill['provider_id'], $skill_id, $skill['price']]);
            $req_id = $pdo->lastInsertId();

            // 3. Log transaction
            $stmt = $pdo->prepare("INSERT INTO coin_logs (user_id, amount, description, transaction_date) 
                                   VALUES (?, ?, ?, NOW())");
            $stmt->execute([$user_id, -$skill['price'], "Escrow payment for job #$req_id"]);
            
            // 4. Notify Provider
            $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type, message, link, created_at) 
                                   VALUES (?, 'order', ?, ?, NOW())");
            $stmt->execute([
                $skill['provider_id'], 
                "New job request for: " . $skill['title'],
                "my_requests.php"
            ]);

            $pdo->commit();
            header("Location: my_requests.php");
            exit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Transaction error: " . $e->getMessage());
            $msg = "System Error. Please try again.";
            $msg_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - SkillCreati</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        .checkout-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .skill-preview {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
        }
        .skill-preview img {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .skill-preview h3 {
            margin: 10px 0;
        }
        .price-tag {
            font-size: 2rem;
            color: var(--primary);
            font-weight: bold;
            margin: 10px 0;
        }
        .balance-info {
            background: #e0e7ff;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .balance-info p {
            margin: 5px 0;
            display: flex;
            justify-content: space-between;
        }
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-error {
            background: #fee2e2;
            color: #dc2626;
        }
        .alert-success {
            background: #dcfce7;
            color: #16a34a;
        }
        .btn-confirm {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        .btn-cancel {
            display: block;
            text-align: center;
            color: #64748b;
            margin-top: 15px;
            text-decoration: none;
        }
        .btn-cancel:hover {
            color: #334155;
        }
    </style>
</head>
<body>
    <div class="checkout-card">
        <h2>Confirm Order</h2>
        
        <?php if($msg): ?>
            <div class="alert alert-<?php echo $msg_type; ?>">
                <?php echo e($msg); ?>
            </div>
        <?php endif; ?>
        
        <div class="skill-preview">
            <img src="uploads/<?php echo e($skill['image']); ?>" alt="<?php echo e($skill['title']); ?>">
            <h3><?php echo e($skill['title']); ?></h3>
            <div class="price-tag"><?php echo number_format($skill['price'], 0); ?> Coins</div>
            <p class="text-muted">Will be held in escrow until job completion</p>
        </div>
        
        <div class="balance-info">
            <p>
                <span><strong>Current Balance:</strong></span>
                <span><?php echo number_format($user['coins'], 2); ?> coins</span>
            </p>
            <p>
                <span><strong>After Purchase:</strong></span>
                <span><?php echo number_format($user['coins'] - $skill['price'], 2); ?> coins</span>
            </p>
        </div>
        
        <form method="POST">
            <?php echo csrf_token_field(); ?>
            <button class="btn-confirm" type="submit">
                Confirm & Pay <?php echo number_format($skill['price'], 0); ?> Coins
            </button>
        </form>
        
        <a href="index.php" class="btn-cancel">← Cancel and go back</a>
    </div>
</body>
</html>
