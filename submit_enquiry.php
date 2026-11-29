<?php
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $stmt = $pdo->prepare("INSERT INTO enquiries (name, phone, message, created_at) VALUES (?, ?, ?, NOW())");
    
    // Note: Pehle database mein 'enquiries' table create zaroor kar lein (id, name, phone, message, created_at)
    if ($stmt->execute([$name, $phone, $message])) {
        echo "<script>alert('Enquiry submitted successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error submitting enquiry.'); window.location.href='index.php';</script>";
    }
}
?>