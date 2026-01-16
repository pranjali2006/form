<?php
session_start();
$reg = $_SESSION['registered'] ?? null;
// Remove the data so it does not persist on refresh
unset($_SESSION['registered']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registration Successful</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
  <div class="container">
    <h2>✅ Registration Successful</h2>
    <?php if ($reg): ?>
      <div class="debug-banner">
        <p><strong>Username:</strong> <?= htmlspecialchars($reg['username']) ?></p>
        <p><strong>College:</strong> <?= htmlspecialchars($reg['college_name']) ?></p>
        <p><strong>Branch:</strong> <?= htmlspecialchars($reg['branch']) ?></p>
        <?php if (!empty($reg['document_path'])): ?>
          <p><strong>Uploaded document:</strong> <a class="button" href="<?= htmlspecialchars($reg['document_path']) ?>" target="_blank" rel="noopener">View</a></p>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <p>Thank you! You can now log in (login not implemented in this demo).</p>
    <?php endif; ?>
    <a class="button" href="register.php">Back</a>
  </div>
</body>
</html>