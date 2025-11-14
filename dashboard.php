<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?></h2>
<nav>
    <a href="add_candidate.php">Add Candidate</a>
    <a href="vote.php">Vote</a>
    <a href="report.php">View Results</a>
    <a href="logout.php">Logout</a>
</nav>
</body>
</html>
