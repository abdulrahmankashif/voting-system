<?php
include('includes/db.php');
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_candidate'])){
    $name = $_POST['name'];
    $party = $_POST['party'];
    
    $stmt = $conn->prepare("INSERT INTO candidates (name, party) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $party);
    if($stmt->execute()){
        $msg = "Candidate added successfully.";
    } else {
        $msg = "Error adding candidate.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Candidate</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Add Candidate</h2>
<?php if(isset($msg)) echo "<p>$msg</p>"; ?>
<form method="POST">
    <input type="text" name="name" placeholder="Candidate Name" required>
    <input type="text" name="party" placeholder="Party Name" required>
    <button type="submit" name="add_candidate">Add Candidate</button>
</form>
<p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
