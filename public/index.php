<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registration System</title>
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #00f2fe 100%);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
    }
    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    .home-container {
      max-width: 900px;
      width: 100%;
      padding: 60px 30px;
      text-align: center;
    }
    h1 {
      font-size: 3em;
      margin-bottom: 60px;
      color: #1a1a2e;
      font-weight: 800;
      text-shadow: 2px 2px 4px rgba(255,255,255,0.3);
      letter-spacing: -1px;
    }
    .cards-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 40px;
      margin-top: 50px;
    }
    .card {
      background: #ffffff;
      padding: 50px 35px;
      border-radius: 16px;
      border: 3px solid transparent;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15), 0 4px 8px rgba(0,0,0,0.1);
      text-decoration: none;
      color: #222;
      display: block;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #667eea, #764ba2);
      transform: scaleX(0);
      transition: transform 0.4s ease;
    }
    .card:first-child {
      border-color: #667eea;
    }
    .card:first-child::before {
      background: linear-gradient(90deg, #667eea, #764ba2);
    }
    .card:last-child {
      border-color: #4facfe;
    }
    .card:last-child::before {
      background: linear-gradient(90deg, #4facfe, #00f2fe);
    }
    .card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0,0,0,0.2), 0 8px 16px rgba(0,0,0,0.15);
      border-color: transparent;
    }
    .card:hover::before {
      transform: scaleX(1);
    }
    .card-title {
      font-size: 1.75em;
      font-weight: 700;
      margin-bottom: 18px;
      transition: color 0.3s ease;
    }
    .card:first-child .card-title {
      color: #667eea;
    }
    .card:last-child .card-title {
      color: #4facfe;
    }
    .card:hover .card-title {
      color: #1a1a2e;
    }
    .card-description {
      color: #555;
      font-size: 1.05em;
      line-height: 1.6;
    }
  </style>
</head>
<body>
  <div class="home-container">
    <h1>Registration System</h1>
    <div class="cards-container">
      <a href="view_users.php" class="card">
        <div class="card-title">View Registered Accounts</div>
        <div class="card-description">Browse all registered user accounts</div>
      </a>
      <a href="register.php" class="card">
        <div class="card-title">Create New Account</div>
        <div class="card-description">Register a new user account</div>
      </a>
    </div>
  </div>
</body>
</html>
