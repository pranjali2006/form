<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
  <div class="container">
    <h2>Register</h2>

    <?php if (!empty($errors)): ?>
      <div class="errors">
        <ul>
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="process_register.php" novalidate enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

      <div class="form-group">
        <label for="username">Username <span class="required">*</span></label>
        <input id="username" name="username" required maxlength="50" placeholder="e.g., johndoe" value="<?= htmlspecialchars($old['username'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="email">Email <span class="required">*</span></label>
        <input id="email" type="email" name="email" required maxlength="255" placeholder="you@example.com" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="password">Password <span class="required">*</span></label>
        <input id="password" type="password" name="password" required minlength="8" placeholder="At least 8 characters">
      </div>

      <div class="form-group">
        <label for="confirm_password">Confirm Password <span class="required">*</span></label>
        <input id="confirm_password" type="password" name="confirm_password" required minlength="8" placeholder="Re-enter password">
      </div>

      <div class="form-group">
        <label for="college_name">College Name <span class="required">*</span></label>
        <input id="college_name" type="text" class="highlight-input" name="college_name" autocomplete="organization" required maxlength="255" placeholder="Your college name" value="<?= htmlspecialchars($old['college_name'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="branch">Branch <span class="required">*</span></label>
        <input id="branch" type="text" class="highlight-input" name="branch" autocomplete="organization-title" required maxlength="100" placeholder="e.g., Computer Science" value="<?= htmlspecialchars($old['branch'] ?? '') ?>">
      </div>

      <div class="form-group file-group">
        <label for="document">Upload Document <span class="required">*</span></label>
        <div class="file-row">
          <input id="document" type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required>
          <span id="file-name" class="file-name">No file chosen</span>
        </div>
      </div>

      <button type="submit" class="button">Register</button>
    </form>
  </div>

  <script>
    // Show selected file name
    document.addEventListener('DOMContentLoaded', function () {
      var fileInput = document.getElementById('document');
      var fileName = document.getElementById('file-name');
      if (!fileInput || !fileName) return;
      fileInput.addEventListener('change', function () {
        var val = fileInput.files && fileInput.files.length ? fileInput.files[0].name : 'No file chosen';
        fileName.textContent = val;
      });
    });
  </script>
</body>
</html> 