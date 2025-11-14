<?php
include('../includes/db.php');
session_start();

$query = "SELECT votes.id, users.name as voter_name, candidates.name as candidate_name, candidates.party 
          FROM votes
          JOIN users ON votes.user_id = users.id
          JOIN candidates ON votes.candidate_id = candidates.id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Votes</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 2rem;
        }
        h1 {
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        table th, table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #3498db;
            color: white;
        }
    </style>
</head>
<body>
    <h1>🗳️ View All Votes</h1>
    <table>
        <thead>
            <tr>
                <th>Vote ID</th>
                <th>Voter Name</th>
                <th>Candidate Name</th>
                <th>Party</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['voter_name']; ?></td>
                    <td><?php echo $row['candidate_name']; ?></td>
                    <td><?php echo $row['party']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
