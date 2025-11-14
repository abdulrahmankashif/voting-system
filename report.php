<?php
include('includes/db.php');
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$sql = "SELECT candidates.name, candidates.party, COUNT(votes.id) AS total_votes
        FROM candidates
        LEFT JOIN votes ON candidates.id = votes.candidate_id
        GROUP BY candidates.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Voting Results</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Voting Results</h2>
<table>
    <tr><th>Candidate</th><th>Party</th><th>Total Votes</th></tr>
    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['party']); ?></td>
        <td><?php echo $row['total_votes']; ?></td>
    </tr>
    <?php } ?>
</table>
<p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
