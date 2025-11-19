<?php
session_start();
require 'config.php';

// Check if student is logged in
if(!isset($_SESSION['student_id']) || $_SESSION['user_type'] != 'student') {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

// Student Profile
$student = $conn->query("SELECT * FROM students WHERE id=$student_id")->fetch_assoc();

// Admin Data
$circulars = $conn->query("SELECT * FROM circulars ORDER BY created_at DESC");
$day_order = $conn->query("SELECT * FROM day_orders ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
$semester_marks = $conn->query("SELECT * FROM semester_marks WHERE student_id=$student_id ORDER BY semester ASC");
$fees = $conn->query("SELECT * FROM fees WHERE student_id=$student_id ORDER BY id DESC");

// Faculty Data for this student only
$internal_marks = $conn->query("SELECT im.*, f.name AS faculty_name 
    FROM internal_marks im 
    LEFT JOIN faculty f ON im.faculty_id=f.id 
    WHERE im.student_id=$student_id");

$attendance = $conn->query("SELECT * FROM attendance WHERE student_id=$student_id ORDER BY date DESC");

// Fetch messages sent to this student by faculty
$messages = $conn->query("
    SELECT m.*, f.name AS faculty_name
    FROM messages m
    LEFT JOIN faculty f ON m.sender_id = f.id
    WHERE m.receiver_type='student' AND m.receiver_id=$student_id
    ORDER BY m.created_at DESC
");

// Fetch notes uploaded by faculty
$notes = $conn->query("
    SELECT n.*, f.name AS faculty_name 
    FROM notes n
    LEFT JOIN faculty f ON n.faculty_id = f.id
    ORDER BY n.uploaded_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link href="https://db.onlinewebfonts.com/c/90a8f57fcc9e4f2e1a3773770692ba95?family=Algerian+W01" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Existing CSS, unchanged except optional icon tweaks */
body { margin:0; /*font-family:'algerian',sans-serif;*/ background:white; }
header { display:flex; justify-content:space-between; align-items:center; background:purple; color:white; padding:20px 10px; }
header .logo { height:70px; }
header .welcome { font-size:40px; font-weight:600; text-align:center; flex:1; }
header .menu-icon { font-size:24px; cursor:pointer; }

/* Sidebar */
.icon-bar { display:none; position:fixed; top:0; right:0; width:80px; height:100%; background:purple; padding-top:60px; box-shadow:-2px 0 5px rgba(0,0,0,0.5); z-index:1000; }
.icon-bar .close-btn { position:absolute; top:10px; right:20px; font-size:24px; color:white; cursor:pointer; }
.icon-bar .icon { display:block; text-align:center; margin:20px 0; font-size:28px; color:white; cursor:pointer; position:relative; transition: transform 0.2s; }
.icon-bar .icon:hover { color:purple; transform:scale(1.2); }
.icon-label { position:absolute; top:50%; right:100%; transform:translateY(-50%); background:purple; color:#fff; padding:3px 8px; border-radius:4px; font-size:14px; white-space:nowrap; display:none; }

/* Content */
.container { padding:20px; margin-right:100px; }
.section-box { background:white; border:1px solid #ddd; border-radius:10px; padding:20px; margin-bottom:20px; box-shadow:0 4px 8px rgba(0,0,0,0.1); opacity:0; transform:translateY(20px); animation: fadeIn 0.7s ease forwards; }
.section-box h3 { margin-top:0; color:purple; }
#profile-card { max-width:230px; margin:10px auto; text-align:center; cursor:pointer; }
.profile-icon { width:220px; height:220px; margin:0 auto; border-radius:15px; background:purple; display:flex; justify-content:center; align-items:center; box-shadow:0 4px 8px rgba(0,0,0,0.2); transition: transform 0.3s; }
.profile-icon img { width:210px; height:210px; }
.profile-icon:hover { transform: scale(1.1); }
.profile-details { margin-top:15px; padding:10px; background:violet; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1); text-align:center; }

table { width:100%; border-collapse:collapse; margin-top:10px; }
table th, table td { border:1px solid #ddd; padding:10px; text-align:left; }
table th { background:purple; color:#fff; }

a.logout { display:inline-block; margin-top:10px; padding:8px 15px; background:purple; color:#fff; border-radius:8px; text-decoration:none; }
a.logout:hover { background:#6A0DAD; }

.hidden { display:none; }
.success-msg{color:green;font-weight:bold;margin:10px 0;}
        .error-msg{color:red;font-weight:bold;margin:10px 0;}
        table { width:100%; border-collapse:collapse; margin-top:10px;}
        table th, table td { border:1px solid #ddd; padding:10px; text-align:left;}
        table th { background:purple; color:white;}
        table tr:nth-child(even){background:white;}

@keyframes fadeIn { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
@keyframes slideDown { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }
@keyframes slideUp { from {opacity:1; transform:translateY(0);} to {opacity:0; transform:translateY(-20px);} }
</style>
<script>
function toggleMenu(){ let bar=document.getElementById("iconBar"); bar.style.display = (bar.style.display==="block") ? "none":"block"; }
function closeMenu(){ document.getElementById("iconBar").style.display="none"; }
function showLabel(id){ document.querySelectorAll(".icon-label").forEach(lbl=>lbl.style.display="none"); document.getElementById(id).style.display="block"; }
function showSection(id){ let sections=document.querySelectorAll(".toggle-section"); sections.forEach(sec=>sec.style.display="none"); document.getElementById(id).style.display="block"; document.getElementById(id).scrollIntoView({behavior:'smooth'}); }
function toggleProfileDetails(){ let details = document.getElementById("profile-details"); if(details.classList.contains("hidden")){ details.classList.remove("hidden"); details.style.animation = "slideDown 0.5s forwards"; } else { details.style.animation = "slideUp 0.5s forwards"; setTimeout(()=>details.classList.add("hidden"), 500); } }

</script>
</head>
<body>

<header>
    <div class="logo"><img src="pro image/logo (3).png" alt="EduFlow Logo" style="height:110px;"></div>
    <div class="welcome">Welcome, <?php echo htmlspecialchars($student['name']); ?></div>
    <div class="menu-icon" onclick="toggleMenu()">☰</div>
</header>

<div id="iconBar" class="icon-bar">
  <span class="close-btn" onclick="closeMenu()">✖</span>

  <div class="icon" onclick="showLabel('lbl1'); showSection('circulars')"><i class="fas fa-bullhorn"></i>
    <div class="icon-label" id="lbl1">Circulars</div>
  </div>

  <div class="icon" onclick="showLabel('lbl2'); showSection('semester_marks')"><i class="fas fa-book"></i>
    <div class="icon-label" id="lbl2">Semester</div>
  </div>

  <div class="icon" onclick="showLabel('lbl3'); showSection('internal_marks')"><i class="fas fa-file-alt"></i>
    <div class="icon-label" id="lbl3">Internal</div>
  </div>

  <div class="icon" onclick="showLabel('lbl4'); showSection('fees')"><i class="fas fa-money-bill-wave"></i>
    <div class="icon-label" id="lbl4">Fees</div>
  </div>

  <div class="icon" onclick="showLabel('lbl7'); showSection('messages')"><i class="fas fa-envelope"></i>
    <div class="icon-label" id="lbl7">Messages</div>
  </div>

  <div class="icon" onclick="showLabel('lbl5'); showSection('attendance')"><i class="fas fa-chart-bar"></i>
    <div class="icon-label" id="lbl5">Attendance</div>
  </div>

  <div class="icon" onclick="showLabel('lbl6'); showSection('notes')"><i class="fas fa-sticky-note"></i>
    <div class="icon-label" id="lbl6">Notes</div>
  </div>
  <div class="icon" onclick="showLabel('lbl8'); showSection('upload documents')"><i class="fas fa-file-upload"></i>
    <div class="icon-label" id="lbl8">Upload Documents</div>
  </div>
</div>

<div class="container">

<!-- Profile Card -->
<div class="section-box" id="profile-card">
    <div class="profile-icon">
        <?php if(strtolower($student['gender']) == "female"): ?>
            <img src="pro image/female.jpg" alt="Female" onclick="toggleProfileDetails()">
        <?php else: ?>
            <img src="pro image/male.webp" alt="Male" onclick="toggleProfileDetails()">
        <?php endif; ?>
    </div>
    <div class="profile-details hidden" id="profile-details">
        <strong><?php echo htmlspecialchars($student['name']); ?></strong><br>
        Reg No: <?php echo htmlspecialchars($student['reg_no']); ?><br>
        Dept: <?php echo htmlspecialchars($student['department']); ?><br>
        Year: <?php echo htmlspecialchars($student['year']); ?><br><br>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>
<!-- Day Order -->
<div class="section-box" id="day_orders">
    <h3>📅 Latest Day Order</h3>
    <?php if($day_order): ?>
        <p><strong><?php echo htmlspecialchars($day_order['title']); ?></strong><br>
        <?php echo htmlspecialchars($day_order['content']); ?></p>
        <small><?php echo $day_order['created_at']; ?></small>
    <?php else: ?>
        <p>No Day Orders yet.</p>
    <?php endif; ?>
</div>




<!-- Circulars -->
<div class="section-box hidden toggle-section" id="circulars">
    <h3><i class="fas fa-bullhorn"></i> Circulars</h3>
    <?php if($circulars) while($c = $circulars->fetch_assoc()): ?>
    <div style="border:1px solid #ccc; padding:5px; margin:5px;">
        <strong><?php echo htmlspecialchars($c['title']); ?></strong><br>
        <?php echo htmlspecialchars($c['content']); ?><br>
        <small><?php echo $c['created_at']; ?></small>
    </div>
    <?php endwhile; ?>
</div>

<!-- Semester Marks -->
<div class="section-box hidden toggle-section" id="semester_marks">
    <h3><i class="fas fa-book"></i> Semester Marks</h3>
    <table>
    <tr><th>Semester</th><th>Subject</th><th>Marks</th><th>Max Marks</th></tr>
    <?php while($m = $semester_marks->fetch_assoc()): ?>
    <tr>
    <td><?php echo $m['semester']; ?></td>
    <td><?php echo $m['subject']; ?></td>
    <td><?php echo $m['marks']; ?></td>
    <td><?php echo $m['max_marks']; ?></td>
    </tr>
    <?php endwhile; ?>
    </table>
</div>

<!-- Internal Marks -->
<div class="section-box hidden toggle-section" id="internal_marks">
    <h3><i class="fas fa-file-alt"></i> Internal Marks</h3>
    <table>
    <tr><th>Subject</th><th>Marks</th><th>Max Marks</th><th>Faculty</th></tr>
    <?php while($im = $internal_marks->fetch_assoc()): ?>
    <tr>
    <td><?php echo $im['subject']; ?></td>
    <td><?php echo $im['marks']; ?></td>
    <td><?php echo $im['max_marks']; ?></td>
    <td><?php echo htmlspecialchars($im['faculty_name']); ?></td>
    </tr>
    <?php endwhile; ?>
    </table>
</div>

<!-- Attendance -->
<div class="section-box hidden toggle-section" id="attendance">
    <h3><i class="fas fa-chart-bar"></i> Attendance</h3>
    <table>
    <tr><th>Date</th><th>Percentage</th><th>Remarks</th></tr>
    <?php while($att = $attendance->fetch_assoc()): ?>
    <tr>
    <td><?php echo $att['date']; ?></td>
    <td><?php echo $att['percentage']; ?>%</td>
    <td><?php echo $att['remarks']; ?></td>
    </tr>
    <?php endwhile; ?>
    </table>
</div>

<!-- Messages -->
<div class="section-box hidden toggle-section" id="messages">
    <h3><i class="fas fa-envelope"></i> Messages from Faculty</h3>
    <?php if($messages && $messages->num_rows > 0): ?>
        <table>
            <tr><th>From</th><th>Subject</th><th>Message</th><th>Date</th></tr>
            <?php while($msg = $messages->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($msg['faculty_name']); ?></td>
                <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                <td><?php echo htmlspecialchars($msg['message']); ?></td>
                <td><?php echo $msg['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No messages from faculty yet.</p>
    <?php endif; ?>
</div>

<!-- Notes -->
<div class="section-box hidden toggle-section" id="notes">
    <h3><i class="fas fa-sticky-note"></i> Notes</h3>
    <?php if($notes && $notes->num_rows > 0): ?>
        <table>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Faculty</th>
                <th>File</th>
                <th>Date</th>
            </tr>
            <?php while($note = $notes->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($note['title']); ?></td>
                <td><?php echo htmlspecialchars($note['description']); ?></td>
                <td><?php echo htmlspecialchars($note['faculty_name']); ?></td>
                <td>
                    <?php 
                        $file_path = "uploads/notes/" . $note['file_path']; // relative path
                        if(!empty($note['file_path']) && file_exists($file_path)): 
                    ?>
                        <a href="<?php echo $file_path; ?>" target="_blank">
                            <i class="fas fa-file-pdf"></i> View
                        </a>
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($note['uploaded_at']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No notes uploaded yet.</p>
    <?php endif; ?>
</div>



<!-- Fees -->
<div class="section-box hidden toggle-section" id="fees">
    <h3><i class="fas fa-money-bill-wave"></i> Fees</h3>
    <table>
    <tr><th>Amount</th><th>Status</th><th>Receipt</th></tr>
    <?php while($f = $fees->fetch_assoc()): ?>
    <tr>
    <td><?php echo $f['amount']; ?></td>
    <td><?php echo $f['status']; ?></td>
    <td>
    <?php if(!empty($f['receipt_path'])): ?>
        <a href="uploads/receipts/<?php echo htmlspecialchars($f['receipt_path']); ?>" target="_blank"><i class="fas fa-file-invoice"></i> View</a>
    <?php else: ?> N/A <?php endif; ?>
    </td>
    </tr>
    <?php endwhile; ?>
    </table>
</div>
<!-- Student Documents Section -->
<div class="section-box hidden toggle-section" id="upload documents">
    <h3><i class="fas fa-file-upload"></i> Upload Documents</h3>

    <!-- Upload Form -->
    <form action="" method="POST" enctype="multipart/form-data" style="margin-bottom:15px;">
        <label>Select Document Type:</label>
        <select name="file_type" required>
            <option value="application">Application Form</option>
            <option value="tenth">10th Marksheet</option>
            <option value="twelfth">12th Marksheet</option>
            <option value="tc">Transfer Certificate</option>
        </select>
        <input type="file" name="file" required>
        <button type="submit" name="upload_doc">Upload</button>
    </form>

    <?php
    if(isset($_POST['upload_doc'])){
        $file_type = $_POST['file_type'];
        $student_id = $_SESSION['student_id']; // make sure session has student_id
        $upload_dir = "student_files/";

        // Create folder if it doesn't exist
        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0777, true);
        }

        // File details
        $file_name = $student_id . "_" . $file_type . "_" . time() . "_" . basename($_FILES['file']['name']);
        $target = $upload_dir . $file_name;
        $allowed = ['pdf','doc','docx','jpg','jpeg','png'];
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

        // Check file type
        if(!in_array($ext, $allowed)){
            echo "<p class='error-msg'>✘ Only PDF, DOC, DOCX, JPG, JPEG, PNG files are allowed!</p>";
        } else {
            if(move_uploaded_file($_FILES['file']['tmp_name'], $target)){
                $conn->query("INSERT INTO student_files (student_id, file_type, file_path) 
                              VALUES ('$student_id', '$file_type', '$file_name')");
                echo "<p class='success-msg'>✔ File uploaded successfully!</p>";
            } else {
                echo "<p class='error-msg'>✘ Error uploading file. Please try again.</p>";
            }
        }
    }

    // Fetch and Display Student Documents
    $docs = $conn->query("SELECT * FROM student_files WHERE student_id=$student_id ORDER BY uploaded_at DESC");
    if($docs && $docs->num_rows > 0){
        echo "<table>
                <tr><th>Type</th><th>File</th><th>Uploaded At</th></tr>";
        while($doc = $docs->fetch_assoc()){
            $ext = strtolower(pathinfo($doc['file_path'], PATHINFO_EXTENSION));
            $icon = "<i class='fas fa-file'></i>"; // default icon
            if($ext==='pdf') $icon = "<i class='fas fa-file-pdf' style='color:red'></i>";
            elseif($ext==='doc'||$ext==='docx') $icon = "<i class='fas fa-file-word' style='color:blue'></i>";
            elseif(in_array($ext,['jpg','jpeg','png'])) $icon = "<i class='fas fa-file-image' style='color:orange'></i>";

            echo "<tr>
                    <td>".ucfirst($doc['file_type'])."</td>
                    <td>$icon <a href='student_files/{$doc['file_path']}' target='_blank' style='color:#007BFF;text-decoration:none;'>View</a></td>
                    <td>{$doc['uploaded_at']}</td>
                  </tr>";

        }
        echo "</table>";
    } else {
        echo "<p>No documents uploaded yet.</p>";
    }
    ?>
</div>


</div>
</body>
</html>

