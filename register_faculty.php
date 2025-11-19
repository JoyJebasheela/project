<?php
require 'config.php';

if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $faculty_id = $_POST['faculty_id'];
    $department = $_POST['department'];
    $college = $_POST['college'];
    $gender = $_POST['gender'];

    // Check duplicate faculty_id
    $check = $conn->prepare("SELECT id FROM faculty WHERE faculty_id=?");
    $check->bind_param("s", $faculty_id);
    $check->execute();
    $res = $check->get_result();
    if($res->num_rows > 0) {
        die("Error: This faculty ID already exists. Please use a different one.");
    }

    $stmt = $conn->prepare("INSERT INTO faculty (name, faculty_id, department, college, gender) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $faculty_id, $department, $college, $gender);

    if($stmt->execute()) {
        echo "Faculty registered successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<form method="post">
    Name: <input type="text" name="name" required><br>
    Faculty ID: <input type="text" name="faculty_id" required><br>
    Department: <input type="text" name="department" value="BSc Computer Science" required><br>
    College: <input type="text" name="college" value="St. Johns College" required><br>
    Gender: 
    <select name="gender">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select><br>
    <input type="submit" name="register" value="Register">
</form>
