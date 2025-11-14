<!DOCTYPE html>
<html>
<head>
    <title>Register - SecureVote</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <h1>🔐 SecureVote</h1>
        <h2>Create an Account</h2>
        <form method="POST" action="register.php">
            <label>Full Name:</label>
            <input type="text" name="fullname" placeholder="Your Full Name" required>

            <label>Email:</label>
            <input type="email" name="email" placeholder="you@example.com" required>

            <label>Password:</label>
            <input type="password" name="password" placeholder="Create a password" required>

            <label>Role:</label>
            <select name="role" required>
                <option value="voter">Voter</option>
                <option value="candidate">Candidate</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit" name="register">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>

<?php
include('includes/db.php');
session_start();

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // No password hashing here per your earlier message
    $sql = "INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $fullname, $email, $password, $role);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful. Please login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error during registration');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
