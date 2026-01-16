<?php
require __DIR__ . '/../inc/config.php';

try {
    $stmt = $pdo->query('SELECT username, email, college_name, branch, document_path, created_at FROM users ORDER BY created_at DESC');
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $users = [];
    $error = 'Failed to fetch users: ' . $e->getMessage();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registered Users</title>
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    body {
      padding: 30px 20px;
      min-height: 100vh;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #00f2fe 100%);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
    }
    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    .container {
      max-width: 1400px;
      margin: 0 auto;
    }
    h2 {
      text-align: center;
      margin-bottom: 40px;
      color: #1a1a2e;
      font-weight: 800;
      font-size: 2.5em;
      text-shadow: 2px 2px 4px rgba(255,255,255,0.3);
      letter-spacing: -1px;
    }
    .back-button {
      display: inline-block;
      margin-bottom: 30px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #fff;
      padding: 12px 28px;
      border-radius: 10px;
      text-decoration: none;
      border: none;
      cursor: pointer;
      font-weight: 600;
      font-size: 1em;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
      transition: all 0.3s ease;
    }
    .back-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
    .table-wrapper {
      background: #ffffff;
      border-radius: 16px;
      border: 3px solid rgba(102, 126, 234, 0.3);
      box-shadow: 0 15px 35px rgba(0,0,0,0.2), 0 5px 15px rgba(0,0,0,0.1);
      overflow: hidden;
      padding: 0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
    }
    thead {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #fff;
    }
    th {
      padding: 18px 20px;
      text-align: left;
      font-weight: 700;
      font-size: 1.05em;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    td {
      padding: 16px 20px;
      text-align: left;
      border-bottom: 1px solid #f0f0f0;
      transition: background-color 0.2s ease;
    }
    tbody tr {
      transition: all 0.2s ease;
    }
    tbody tr:hover {
      background: linear-gradient(90deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
      transform: scale(1.01);
    }
    tbody tr:last-child td {
      border-bottom: none;
    }
    .document-link {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 6px;
      background: rgba(102, 126, 234, 0.1);
      transition: all 0.2s ease;
      display: inline-block;
    }
    .document-link:hover {
      background: rgba(102, 126, 234, 0.2);
      color: #764ba2;
      transform: translateY(-1px);
    }
    .no-users {
      background: #ffffff;
      border-radius: 16px;
      border: 3px solid rgba(102, 126, 234, 0.3);
      box-shadow: 0 15px 35px rgba(0,0,0,0.2);
      text-align: center;
      padding: 60px 40px;
      color: #666;
      font-size: 1.2em;
    }
    .error-message {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
      color: #fff;
      padding: 18px 24px;
      border-radius: 12px;
      margin-bottom: 30px;
      box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
      font-weight: 600;
    }
    @media (max-width: 768px) {
      body {
        padding: 20px 10px;
      }
      h2 {
        font-size: 2em;
        margin-bottom: 30px;
      }
      .table-wrapper {
        overflow-x: auto;
      }
      table {
        min-width: 800px;
      }
      th, td {
        padding: 12px 15px;
        font-size: 0.9em;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <a href="index.php" class="back-button">← Back to Home</a>
    <h2>Registered Users</h2>

    <?php if (isset($error)): ?>
      <div class="error-message">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if (empty($users)): ?>
      <div class="no-users">
        <p>No registered users found.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Username</th>
              <th>Email</th>
              <th>College Name</th>
              <th>Branch</th>
              <th>Document</th>
              <th>Registered At</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $user): ?>
              <tr>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['college_name']) ?></td>
                <td><?= htmlspecialchars($user['branch']) ?></td>
                <td>
                  <?php if ($user['document_path']): ?>
                    <a href="<?= htmlspecialchars($user['document_path']) ?>" class="document-link" target="_blank">View Document</a>
                  <?php else: ?>
                    <span style="color: #999;">No document</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($user['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
