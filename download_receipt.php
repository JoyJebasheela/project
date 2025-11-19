<?php
require 'config.php';

if(isset($_GET['fee_id'])) {
    $fee_id = $_GET['fee_id'];

    $stmt = $conn->prepare("SELECT receipt_path FROM fees WHERE id=?");
    $stmt->bind_param("i", $fee_id);
    $stmt->execute();
    $fee = $stmt->get_result()->fetch_assoc();

    if($fee && file_exists($fee['receipt_path'])) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($fee['receipt_path']).'"');
        readfile($fee['receipt_path']);
        exit;
    } else {
        echo "Receipt not found!";
    }
}
?>
