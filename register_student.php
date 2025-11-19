<?php
require 'config.php';

if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $reg_no = $_POST['reg_no'];
    $department = $_POST['department'];
    $year = $_POST['year'];
    $college = $_POST['college'];
    $gender = $_POST['gender'];

    // Check if reg_no already exists
    $stmt_check = $conn->prepare("SELECT id FROM students WHERE reg_no = ?");
    $stmt_check->bind_param("s", $reg_no);
    $stmt_check->execute();
    $stmt_check->store_result();

    if($stmt_check->num_rows > 0){
        // Already exists -> update
        $stmt_update = $conn->prepare("UPDATE students SET name=?, dob=?, department=?, year=?, college=?, gender=? WHERE reg_no=?");
        $stmt_update->bind_param("sssssss", $name, $dob, $department, $year, $college, $gender, $reg_no);
        if($stmt_update->execute()){
            echo "Student info updated successfully!";
        } else {
            echo "Error: ".$stmt_update->error;
        }
        $stmt_update->close();
    } else {
        // Not exists -> insert
        $stmt_insert = $conn->prepare("INSERT INTO students (name, dob, reg_no, department, year, college, gender) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("sssssss", $name, $dob, $reg_no, $department, $year, $college, $gender);
        if($stmt_insert->execute()){
            echo "Student registered successfully!";
        } else {
            echo "Error: ".$stmt_insert->error;
        }
        $stmt_insert->close();
    }

    $stmt_check->close();
}
?>

<form method="post">
    Name: <input type="text" name="name" required><br>
    DOB: <input type="date" name="dob" required><br>
    Reg No: <input type="text" name="reg_no" required><br>
    Department: <input type="text" name="department" value="BSc Computer Science" required><br>
    Year: <input type="text" name="year" required><br>
    College: <input type="text" name="college" value="St. Johns College" required><br>
    Gender: 
    <select name="gender">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select><br>
    <input type="submit" name="register" value="Register">
</form>
