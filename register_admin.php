<?php
require 'config.php';

if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $password = $_POST['password'];

    // Optional: hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Check duplicate admin name
    $check = $conn->prepare("SELECT id FROM admins WHERE name=?");
    $check->bind_param("s", $name);
    $check->execute();
    $res = $check->get_result();
    if($res->num_rows > 0) {
        die("Error: This admin name already exists.");
    }

    $stmt = $conn->prepare("INSERT INTO admins (name, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $hashed);

    if($stmt->execute()) {
        echo "Admin registered successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<form method="post">
    Name: <input type="text" name="name" required><br>
    Password: <input type="password" name="password" required><br>
    <input type="submit" name="register" value="Register">
</form>
