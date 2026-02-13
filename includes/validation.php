<?php
/**
 * Input Validation Functions
 * Validates and sanitizes user input
 */

/**
 * Validate username
 */
function validate_username($username) {
    $username = trim($username);
    
    if (empty($username)) {
        return "Username is required";
    }
    
    if (strlen($username) < 3 || strlen($username) > 20) {
        return "Username must be 3-20 characters";
    }
    
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        return "Username can only contain letters, numbers and underscore";
    }
    
    return true;
}

/**
 * Validate email
 */
function validate_email($email) {
    $email = trim($email);
    
    if (empty($email)) {
        return "Email is required";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email address";
    }
    
    return true;
}

/**
 * Validate password
 */
function validate_password($password) {
    if (empty($password)) {
        return "Password is required";
    }
    
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters";
    }
    
    return true;
}

/**
 * Validate price
 */
function validate_price($price) {
    if (!is_numeric($price)) {
        return "Price must be a number";
    }
    
    if ($price < 1 || $price > 10000) {
        return "Price must be between 1 and 10,000 coins";
    }
    
    return true;
}

/**
 * Validate required field
 */
function validate_required($value, $field_name) {
    $value = trim($value);
    
    if (empty($value)) {
        return "$field_name is required";
    }
    
    return true;
}

/**
 * Sanitize string
 */
function sanitize_string($string) {
    return trim(htmlspecialchars($string, ENT_QUOTES, 'UTF-8'));
}

/**
 * Validate file upload
 */
function validate_image_upload($file, $max_size = 5242880) {
    // Check if file was uploaded
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'No file uploaded or upload error'];
    }
    
    // Check file size (5MB default)
    if ($file['size'] > $max_size) {
        return ['success' => false, 'error' => 'File too large. Max size: ' . ($max_size / 1048576) . 'MB'];
    }
    
    // Get real file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    // Validate MIME type
    $allowed_mimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif'
    ];
    
    if (!isset($allowed_mimes[$mime])) {
        return ['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, and GIF allowed'];
    }
    
    $ext = $allowed_mimes[$mime];
    
    // Generate secure filename
    $new_filename = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    
    // Upload directory
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $destination = $upload_dir . $new_filename;
    
    // Move file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $new_filename];
    } else {
        return ['success' => false, 'error' => 'Failed to save uploaded file'];
    }
}
?>
