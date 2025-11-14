<?php
include('../includes/db.php');
session_start();

$elections = mysqli_query($conn, "SELECT * FROM elections ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Elections Overview</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: #2c3e50;
            color: white;
            padding: 1rem 0;
        }
        .navbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: auto;
            padding: 0 2rem;
        }
        .nav-title {
            font-weight: bold;
            font-size: 1.2rem;
        }
        .nav-links a {
            color: #ecf0f1;
            margin-left: 1.5rem;
            text-decoration: none;
            font-weight: 600;
        }
        .nav-links a:hover {
            color: #f1c40f;
        }
        .dashboard {
            max-width: 1200px;
            margin: auto;
            padding: 2rem;
        }
        .section-title {
            font-size: 2rem;
            color: #34495e;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        th, td {
            padding: 14px 20px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }
        th {
            background-color: #2980b9;
            color: #fff;
        }
        tr:hover {
            background-color: #f2f2f2;
        }
        .create-election-btn {
            display: block;
            margin: 1.5rem auto;
            padding: 12px 24px;
            background: #27ae60;
            color: white;
            text-align: center;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            width: fit-content;
        }
        .create-election-btn:hover {
            background: #219150;
        }
    </style>
</head>
<body>
<div class="navbar">
    <div class="navbar-container">
        <div class="nav-title">🗳️ Voting System Admin Panel</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="view_votes.php">View Votes</a>
            <a href="elections.php">Elections</a>
            <a href="create_election.php">Create Election</a>
            <a href="../logout.php">Logout</a>
        </div>
    </div>
</div>

<div class="dashboard">
    <h1 class="section-title">📋 Elections Overview</h1>
    <a href="create_election.php" class="create-election-btn">➕ Create New Election</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Election Title</th>
                <th>Status</th>
                <th>Created On</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($elections)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo ucfirst($row['status']); ?></td>
                <td><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
