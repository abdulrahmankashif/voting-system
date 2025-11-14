<?php
include('includes/db.php');
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Check if user already voted
$user_id = $_SESSION['user_id'];
$check = $conn->prepare("SELECT id FROM votes WHERE user_id=?");
$check->bind_param("i", $user_id);
$check->execute();
$check->store_result();

if($check->num_rows > 0){
    $voted = true;
} else {
    $voted = false;
}

if(isset($_POST['vote']) && !$voted){
    $candidate_id = $_POST['candidate'];
    $stmt = $conn->prepare("INSERT INTO votes (user_id, candidate_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $candidate_id);
    if($stmt->execute()){
        $voted = true;
        $msg = "Your vote has been cast.";
    } else {
        $msg = "Error casting vote.";
    }
}

$candidates = $conn->query("SELECT * FROM candidates");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vote</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Vote</h2>
<?php
if(isset($msg)) echo "<p>$msg</p>";
if($voted){
    echo "<p>You have already voted.</p>";
} else {
?>
<form method="POST">
    <?php while($row = $candidates->fetch_assoc()) { ?>
        <input type="radio" name="candidate" value="<?php echo $row['id']; ?>" required>
        <?php echo htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['party']) . ")"; ?><br>
    <?php } ?>
    <button type="submit" name="vote">Cast Vote</button>
</form>
<?php } ?>
<p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>

