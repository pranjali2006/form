<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

require_once __DIR__ . '/../inc/config.php';

$errors = [];
$old = [];

// CSRF
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $errors[] = 'Invalid CSRF token.';
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';
$college = trim($_POST['college_name'] ?? '');
$branch = trim($_POST['branch'] ?? '');

$old['username'] = $username;
$old['email'] = $email;
$old['college_name'] = $college;
$old['branch'] = $branch;

// Basic validation
if ($username === '' || strlen($username) > 50) {
    $errors[] = 'Username is required and must be 50 characters or fewer.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email is required.';
}
if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
}
if ($password !== $confirm) {
    $errors[] = 'Passwords do not match.';
}
if ($college === '' || strlen($college) > 255) {
    $errors[] = 'College name is required and must be 255 characters or fewer.';
}
if ($branch === '' || strlen($branch) > 100) {
    $errors[] = 'Branch is required and must be 100 characters or fewer.';
}

// Handle file upload (required)
$document_path = null;
$maxSize = 5 * 1024 * 1024; // 5MB

if (!isset($_FILES['document']) || $_FILES['document']['error'] === UPLOAD_ERR_NO_FILE) {
    $errors[] = 'Document upload is required.';
} else {
    $file = $_FILES['document'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Error uploading document.';
    } else {
        if ($file['size'] > $maxSize) {
            $errors[] = 'Document must be 5MB or smaller.';
        } else {
            $allowed = [
                'application/pdf' => 'pdf',
                'image/png' => 'png',
                'image/jpeg' => 'jpg',
            ];

            $mime = null;
            if (function_exists('finfo_open')) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
            } elseif (function_exists('mime_content_type')) {
                $mime = mime_content_type($file['tmp_name']);
            }

            $ext = null;
            if ($mime !== null && isset($allowed[$mime])) {
                $ext = $allowed[$mime];
            } else {
                // Fallback to extension check
                $extCandidate = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowedExts = array_values($allowed);
                if (in_array($extCandidate, $allowedExts, true)) {
                    $ext = $extCandidate;
                }
            }

            if ($ext === null) {
                $errors[] = 'Document must be a PDF, JPG/JPEG, or PNG.';
            } else {
                $base = bin2hex(random_bytes(8));
                $filename = $base . '.' . $ext;
                $destDir = __DIR__ . '/uploads';
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }
                $destPath = $destDir . DIRECTORY_SEPARATOR . $filename;
                if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                    $errors[] = 'Failed to move uploaded document.';
                } else {
                    $document_path = 'uploads/' . $filename;
                }
            }
        }
    }
}

if (empty($errors)) {
    // Check for existing username/email
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
    $stmt->execute(['username' => $username, 'email' => $email]);
    $existing = $stmt->fetch();
    if ($existing) {
        $errors[] = 'Username or email already in use.';
    }
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header('Location: register.php');
    exit;
}

// Insert user
$pw_hash = password_hash($password, PASSWORD_DEFAULT);
try {
    $insert = $pdo->prepare('INSERT INTO users (username, email, password_hash, college_name, branch, document_path) VALUES (:username, :email, :pw, :college, :branch, :doc)');
    $insert->execute([
        'username' => $username,
        'email' => $email,
        'pw' => $pw_hash,
        'college' => $college,
        'branch' => $branch,
        'doc' => $document_path
    ]);
} catch (Exception $e) {
    // If we moved an uploaded file but DB insert failed, remove the file
    if (!empty($document_path) && file_exists(__DIR__ . '/' . $document_path)) {
        @unlink(__DIR__ . '/' . $document_path);
    }
    $_SESSION['errors'] = ['Failed to create account. Please try again.'];
    $_SESSION['old'] = $old;
    header('Location: register.php');
    exit;
}

// Optionally clear CSRF token
unset($_SESSION['csrf_token']);

// Pass registration summary to success page so it can be displayed
$_SESSION['registered'] = [
    'username' => $username,
    'college_name' => $college,
    'branch' => $branch,
    'document_path' => $document_path
];

header('Location: success.php');
exit; 
