<?php
require 'includes/db.php';

// Allow guests to view leaderboard
$is_guest = !isset($_SESSION['user_id']);
$current_user_id = $is_guest ? 0 : $_SESSION['user_id'];

// Get time period filter
$period = isset($_GET['period']) ? $_GET['period'] : 'all';

// Base query
$sql = "SELECT 
    u.user_id,
    u.username,
    u.profile_pic,
    u.rating,
    u.reputation_points,
    u.jobs_completed,
    u.total_earnings,
    u.jobs_as_provider,
    (SELECT COUNT(*) FROM skill_likes sl 
     JOIN skills s ON sl.skill_id = s.skill_id 
     WHERE s.provider_id = u.user_id) as total_likes,
    (SELECT COUNT(*) FROM skills WHERE provider_id = u.user_id AND status = 'active') as active_skills
FROM users u
WHERE u.role = 'user'";

// Add period filter
switch($period) {
    case 'week':
        $sql .= " AND u.last_active >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        break;
    case 'month':
        $sql .= " AND u.last_active >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        break;
}

$sql .= " ORDER BY u.reputation_points DESC, u.rating DESC, u.jobs_completed DESC LIMIT 50";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$leaders = $stmt->fetchAll();

// Get current user's rank (if logged in)
$user_rank = null;
if (!$is_guest) {
    $rank_sql = "SELECT COUNT(*) + 1 as rank FROM users 
                 WHERE role = 'user' AND (
                     reputation_points > (SELECT reputation_points FROM users WHERE user_id = ?)
                     OR (reputation_points = (SELECT reputation_points FROM users WHERE user_id = ?) 
                         AND rating > (SELECT rating FROM users WHERE user_id = ?))
                 )";
    $stmt = $pdo->prepare($rank_sql);
    $stmt->execute([$current_user_id, $current_user_id, $current_user_id]);
    $user_rank = $stmt->fetch()['rank'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - SkillCreati</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .leaderboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .page-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .page-header p {
            color: #64748b;
            font-size: 1.1rem;
        }
        .period-tabs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }
        .period-tabs a {
            padding: 10px 24px;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            text-decoration: none;
            color: #64748b;
            font-weight: 600;
            transition: all 0.3s;
        }
        .period-tabs a.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }
        .period-tabs a:hover:not(.active) {
            border-color: #667eea;
            color: #667eea;
        }
        .user-rank-card {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        .user-rank-card h3 {
            margin: 0 0 10px 0;
        }
        .user-rank-card .rank {
            font-size: 3rem;
            font-weight: bold;
        }
        .podium {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
        }
        .podium-card {
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            flex: 1;
            max-width: 300px;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .podium-card.first {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            transform: scale(1.05);
        }
        .podium-card.second {
            background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
            color: white;
        }
        .podium-card.third {
            background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%);
            color: white;
        }
        .podium-rank {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .podium-card.first .podium-rank { color: #f59e0b; }
        .podium-card.second .podium-rank { color: #64748b; }
        .podium-card.third .podium-rank { color: #ea580c; }
        .podium-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 20px auto 15px;
            border: 4px solid white;
        }
        .podium-username {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .podium-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.3);
        }
        .podium-stats div {
            text-align: center;
        }
        .podium-stats .value {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .podium-stats .label {
            font-size: 0.8rem;
            opacity: 0.9;
        }
        .leaderboard-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .leaderboard-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .leaderboard-table th {
            background: #f8fafc;
            padding: 20px;
            text-align: left;
            font-weight: 600;
            color: #334155;
            border-bottom: 2px solid #e2e8f0;
        }
        .leaderboard-table td {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
        }
        .leaderboard-table tr:hover {
            background: #f8fafc;
        }
        .rank-cell {
            font-weight: bold;
            font-size: 1.2rem;
            color: #64748b;
            width: 60px;
        }
        .user-cell {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }
        .user-info {
            flex: 1;
        }
        .user-name {
            font-weight: 600;
            color: #1e293b;
        }
        .user-rating {
            color: #fbbf24;
            font-size: 0.9rem;
        }
        .stat-cell {
            text-align: center;
            font-weight: 600;
        }
        .points-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }
        .back-link {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            margin-bottom: 20px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="leaderboard-container">
        <a href="index.php<?php echo $is_guest ? '?guest=1' : ''; ?>" class="back-link">← Back to Dashboard</a>
        
        <div class="page-header">
            <h1>🏆 Leaderboard</h1>
            <p>Top teachers and learners in the SkillCreati community</p>
        </div>
        
        <?php if (!$is_guest && $user_rank): ?>
            <div class="user-rank-card">
                <h3>Your Current Rank</h3>
                <div class="rank">#<?php echo $user_rank; ?></div>
                <p>Keep teaching to climb the leaderboard!</p>
            </div>
        <?php endif; ?>
        
        <div class="period-tabs">
            <a href="leaderboard.php?period=all" class="<?php echo $period == 'all' ? 'active' : ''; ?>">All Time</a>
            <a href="leaderboard.php?period=month" class="<?php echo $period == 'month' ? 'active' : ''; ?>">This Month</a>
            <a href="leaderboard.php?period=week" class="<?php echo $period == 'week' ? 'active' : ''; ?>">This Week</a>
        </div>
        
        <?php if (count($leaders) >= 3): ?>
            <div class="podium">
                <!-- 2nd Place -->
                <div class="podium-card second">
                    <div class="podium-rank">2</div>
                    <img src="uploads/<?php echo e($leaders[1]['profile_pic']); ?>" class="podium-avatar">
                    <div class="podium-username"><?php echo e($leaders[1]['username']); ?></div>
                    <div class="user-rating">
                        <?php echo str_repeat('⭐', floor($leaders[1]['rating'])); ?>
                    </div>
                    <div class="podium-stats">
                        <div>
                            <div class="value"><?php echo $leaders[1]['reputation_points']; ?></div>
                            <div class="label">Points</div>
                        </div>
                        <div>
                            <div class="value"><?php echo $leaders[1]['jobs_completed']; ?></div>
                            <div class="label">Jobs</div>
                        </div>
                    </div>
                </div>
                
                <!-- 1st Place -->
                <div class="podium-card first">
                    <div class="podium-rank">1</div>
                    <img src="uploads/<?php echo e($leaders[0]['profile_pic']); ?>" class="podium-avatar">
                    <div class="podium-username"><?php echo e($leaders[0]['username']); ?></div>
                    <div class="user-rating">
                        <?php echo str_repeat('⭐', floor($leaders[0]['rating'])); ?>
                    </div>
                    <div class="podium-stats">
                        <div>
                            <div class="value"><?php echo $leaders[0]['reputation_points']; ?></div>
                            <div class="label">Points</div>
                        </div>
                        <div>
                            <div class="value"><?php echo $leaders[0]['jobs_completed']; ?></div>
                            <div class="label">Jobs</div>
                        </div>
                    </div>
                </div>
                
                <!-- 3rd Place -->
                <div class="podium-card third">
                    <div class="podium-rank">3</div>
                    <img src="uploads/<?php echo e($leaders[2]['profile_pic']); ?>" class="podium-avatar">
                    <div class="podium-username"><?php echo e($leaders[2]['username']); ?></div>
                    <div class="user-rating">
                        <?php echo str_repeat('⭐', floor($leaders[2]['rating'])); ?>
                    </div>
                    <div class="podium-stats">
                        <div>
                            <div class="value"><?php echo $leaders[2]['reputation_points']; ?></div>
                            <div class="label">Points</div>
                        </div>
                        <div>
                            <div class="value"><?php echo $leaders[2]['jobs_completed']; ?></div>
                            <div class="label">Jobs</div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="leaderboard-table">
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>User</th>
                        <th style="text-align: center;">Points</th>
                        <th style="text-align: center;">Jobs</th>
                        <th style="text-align: center;">Earnings</th>
                        <th style="text-align: center;">Likes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($leaders as $index => $leader): ?>
                        <tr>
                            <td class="rank-cell">#<?php echo $index + 1; ?></td>
                            <td>
                                <div class="user-cell">
                                    <img src="uploads/<?php echo e($leader['profile_pic']); ?>" class="user-avatar">
                                    <div class="user-info">
                                        <div class="user-name"><?php echo e($leader['username']); ?></div>
                                        <div class="user-rating">
                                            <?php echo str_repeat('⭐', floor($leader['rating'])); ?>
                                            (<?php echo number_format($leader['rating'], 1); ?>)
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="stat-cell">
                                <span class="points-badge"><?php echo $leader['reputation_points']; ?></span>
                            </td>
                            <td class="stat-cell"><?php echo $leader['jobs_completed']; ?></td>
                            <td class="stat-cell"><?php echo number_format($leader['total_earnings'], 0); ?> credits</td>
                            <td class="stat-cell">❤️ <?php echo $leader['total_likes']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
