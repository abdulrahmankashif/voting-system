<?php
include('../includes/db.php');
session_start();

// Count voters
$voters = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='voter'");
$voter_count = mysqli_fetch_assoc($voters)['total'];

// Count candidates
$candidates = mysqli_query($conn, "SELECT COUNT(*) as total FROM candidates");
candidate_count = mysqli_fetch_assoc($candidates)['total'];

// Count votes
$votes = mysqli_query($conn, "SELECT COUNT(*) as total FROM votes");
vote_count = mysqli_fetch_assoc($votes)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: #34495e;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .dashboard {
            padding: 2rem;
        }
        .stats {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .card {
            background: #ffffff;
            padding: 1.5rem;
            border-left: 6px solid #3498db;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            flex: 1;
            text-align: center;
        }
        .card h2 {
            margin: 0;
            font-size: 2.5rem;
            color: #2c3e50;
        }
        .card p {
            color: #888;
            font-size: 1.1rem;
        }
        .nav-links a {
            margin-left: 1.2rem;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
        .section-title {
            font-size: 1.6rem;
            margin-top: 3rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }
        .panel {
            background: #fff;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }
    </style>
</head>
<body>
<div class="navbar">
    <div><strong>🗳️ Voting System Admin Panel</strong></div>
    <div class="nav-links">
        <a href="view_votes.php">View Votes</a>
        <a href="elections.php">Elections</a>
        <a href="create_election.php">Create Election</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="dashboard">
    <h1>Welcome, Admin</h1>
    <div class="stats">
        <div class="card">
            <h2><?php echo $voter_count; ?></h2>
            <p>Total Voters</p>
        </div>
        <div class="card">
            <h2><?php echo $candidate_count; ?></h2>
            <p>Total Candidates</p>
        </div>
        <div class="card">
            <h2><?php echo $vote_count; ?></h2>
            <p>Total Votes Cast</p>
        </div>
    </div>

    <div class="panel">
        <h2 class="section-title">Dashboard Overview</h2>
        <p>Use the navigation links above to manage votes, view ongoing elections, or create new elections.</p>
    </div>
</div>
</body>
</html>
