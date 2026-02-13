<?php
require 'includes/db.php';
require 'includes/csrf.php';
require 'includes/validation.php';
require_login();

$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_csrf_token();
    
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    $category = $_POST['category'] ?? 'Other';
    $teaching_method = $_POST['teaching_method'] ?? 'Any';
    
    // Validate inputs
    $valid = validate_required($title, 'Title');
    if ($valid !== true) $errors[] = $valid;
    
    $valid = validate_required($description, 'Description');
    if ($valid !== true) $errors[] = $valid;
    
    $valid = validate_price($price);
    if ($valid !== true) $errors[] = $valid;
    
    // Handle image upload
    $image_filename = 'skill_default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_result = validate_image_upload($_FILES['image']);
        if ($upload_result['success']) {
            $image_filename = $upload_result['filename'];
        } else {
            $errors[] = $upload_result['error'];
        }
    }
    
    // Insert skill if no errors
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO skills (provider_id, title, description, category, teaching_method, price, image, status, created_at) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, 'active', NOW())");
            $stmt->execute([$user_id, $title, $description, $category, $teaching_method, $price, $image_filename]);
            
            $success = "Skill posted successfully!";
            
            // Clear form
            $title = $description = $price = '';
            
        } catch (PDOException $e) {
            error_log("Skill post error: " . $e->getMessage());
            $errors[] = "An error occurred. Please try again.";
        }
    }
}

// Categories
$categories = [
    'Programming & Tech',
    'Design & Creative',
    'Writing & Translation',
    'Music & Audio',
    'Business & Marketing',
    'Tutoring & Education',
    'Lifestyle & Hobbies',
    'Other'
];

// Teaching methods
$teaching_methods = [
    'Any' => '🌐 Any Method',
    'Video Call' => '📹 Video Call (Zoom, Meet)',
    'Chat/Text' => '💬 Chat/Text Only',
    'Screen Share' => '🖥️ Screen Sharing',
    'Workshop' => '👥 Group Workshop',
    'Voice Call' => '📞 Voice Call',
    'Shared Docs' => '📄 Shared Documents',
    'In-Person' => '🤝 In-Person (if possible)'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Skill - SkillCreati</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .post-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .form-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .form-card h2 {
            margin-bottom: 10px;
        }
        .form-card p {
            color: #64748b;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 600;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        .form-group small {
            display: block;
            margin-top: 5px;
            color: #64748b;
            font-size: 13px;
        }
        .teaching-method-preview {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
        }
        .teaching-method-preview.show {
            display: block;
        }
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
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
        .alert-error ul {
            margin: 0;
            padding-left: 20px;
        }
        .alert-success {
            background: #dcfce7;
            color: #16a34a;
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
        .info-box {
            background: #e0e7ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .info-box h4 {
            margin: 0 0 8px 0;
            color: #4338ca;
        }
        .info-box p {
            margin: 0;
            font-size: 14px;
            color: #4338ca;
        }
    </style>
</head>
<body>
    <div class="post-container">
        <a href="index.php" class="back-link">← Back to Dashboard</a>
        
        <div class="form-card">
            <h2>Post a New Skill</h2>
            <p>Share your skills and start earning credits!</p>
            
            <div class="info-box">
                <h4>💡 Tip: Be Specific!</h4>
                <p>Clear titles and descriptions attract more students. Specify your preferred teaching method!</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo e($success); ?> 
                    <a href="index.php">View your skill</a> or 
                    <a href="post_skill.php">Post another</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <?php echo csrf_token_field(); ?>
                
                <div class="form-group">
                    <label for="title">Skill Title *</label>
                    <input type="text" id="title" name="title" value="<?php echo e($title ?? ''); ?>" 
                           placeholder="e.g., Python Programming for Beginners" required>
                    <small>Be specific and descriptive</small>
                </div>
                
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo e($cat); ?>" <?php echo (isset($category) && $category == $cat) ? 'selected' : ''; ?>>
                                <?php echo e($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="teaching_method">Preferred Teaching Method *</label>
                    <select id="teaching_method" name="teaching_method" required>
                        <?php foreach ($teaching_methods as $value => $label): ?>
                            <option value="<?php echo e($value); ?>" <?php echo (isset($teaching_method) && $teaching_method == $value) ? 'selected' : ''; ?>>
                                <?php echo e($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small>How do you prefer to teach this skill?</small>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required 
                              placeholder="What will you teach? What should students expect? Any prerequisites?"><?php echo e($description ?? ''); ?></textarea>
                    <small>Include what you'll cover, requirements, and expected outcomes</small>
                </div>
                
                <div class="form-group">
                    <label for="price">Price (Credits) *</label>
                    <input type="number" id="price" name="price" min="1" max="10000" 
                           value="<?php echo e($price ?? ''); ?>" placeholder="20" required>
                    <small>Set a fair price between 1 and 10,000 credits</small>
                </div>
                
                <div class="form-group">
                    <label for="image">Skill Image</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif">
                    <small>Upload an attractive image (JPG, PNG, or GIF, max 5MB) - Optional</small>
                </div>
                
                <button type="submit" class="btn-submit">📤 Post Skill</button>
            </form>
        </div>
    </div>
    
    <script>
    // Preview teaching method
    const methodSelect = document.getElementById('teaching_method');
    const preview = document.querySelector('.teaching-method-preview');
    
    methodSelect.addEventListener('change', function() {
        if (this.value !== 'Any') {
            preview.classList.add('show');
        } else {
            preview.classList.remove('show');
        }
    });
    </script>
</body>
</html>
