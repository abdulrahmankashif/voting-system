<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login to SecureVote</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }
    body {
      background-color: #f9fafb;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .container {
      background-color: #fff;
      padding: 2.5rem;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
      text-align: center;
    }
    .icon {
      font-size: 3rem;
      color: #111827;
    }
    h2 {
      margin: 1rem 0;
      font-weight: 600;
      color: #1f2937;
    }
    .tabs {
      display: flex;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      border-radius: 8px;
      overflow: hidden;
      background-color: #f3f4f6;
    }
    .tabs button {
      flex: 1;
      padding: 0.75rem;
      background: none;
      border: none;
      font-weight: 600;
      cursor: pointer;
      color: #374151;
    }
    .tabs button.active {
      background-color: #fff;
      color: #111827;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      text-align: left;
    }
    label {
      font-weight: 500;
      font-size: 0.9rem;
      color: #374151;
    }
    input, select {
      padding: 0.75rem;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 0.95rem;
      outline: none;
    }
    button[type="submit"] {
      background-color: #3b82f6;
      color: white;
      padding: 0.75rem;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
    }
    .forgot {
      text-align: center;
      font-size: 0.85rem;
      color: #6b7280;
      margin-top: 1rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="icon">🔓</div>
    <h2>Login to SecureVote</h2>
    <div class="tabs">
      <button class="active" onclick="showTab('login')">Login</button>
      <button onclick="location.href='register.php'">Register</button>
    </div>
    <form method="POST" action="login.php">
      <label for="email">Email</label>
      <input type="email" name="email" placeholder="you@example.com" required>

      <label for="password">Password</label>
      <input type="password" name="password" placeholder="********" required>

      <label for="role">Role</label>
      <select name="role" required>
        <option value="voter">Voter</option>
        <option value="candidate">Candidate</option>
        <option value="admin">Admin</option>
      </select>

      <button type="submit">Login</button>
    </form>
    <div class="forgot">Forgot Password?</div>
  </div>
</body>
</html>
