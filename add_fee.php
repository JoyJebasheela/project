<?php
session_start();
require 'config.php';

// Only admin can access
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin'){
    header("Location: login.php");
    exit;
}

// Create upload folder if it doesn't exist
$upload_dir = 'uploads/receipts/';
if(!is_dir($upload_dir)){
    mkdir($upload_dir, 0777, true); // recursive = true
}

// Handle form submission
if(isset($_POST['submit'])){
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];

    $receipt_path = ''; // default empty
    if(isset($_FILES['receipt']) && $_FILES['receipt']['error'] == 0){
        $file_name = time().'_'.basename($_FILES['receipt']['name']);
        $target = $upload_dir . $file_name;
        if(move_uploaded_file($_FILES['receipt']['tmp_name'], $target)){
            $receipt_path = $file_name; // store filename
        }
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO fees (student_id, amount, status, receipt_path) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $student_id, $amount, $status, $receipt_path);

    if($stmt->execute()){
        echo "<p style='color:green;'>Fee added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: ".$conn->error."</p>";
    }
}
?>

<h2>Add Fee</h2>
<form method="post" enctype="multipart/form-data">
    Student: 
    <select name="student_id" required>
        <option value="">--Select Student--</option>
        <?php
        $students = $conn->query("SELECT * FROM students ORDER BY name ASC");
        while($s = $students->fetch_assoc()):
        ?>
        <option value="<?php echo $s['id']; ?>"><?php echo $s['name']." (".$s['reg_no'].")"; ?></option>
        <?php endwhile; ?>
    </select><br><br>

    Amount: <input type="number" name="amount" step="0.01" required><br><br>

    Status: 
    <select name="status">
        <option value="Paid">Paid</option>
        <option value="Unpaid">Unpaid</option>
        <option value="Partial">Partial</option>
    </select><br><br>

    Receipt: <input type="file" name="receipt"><br><br>

    <input type="submit" name="submit" value="Add Fee">
</form>
