<?php
session_start();
$inactive_timeout = 600; 
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $inactive_timeout)) {
    session_unset();
    session_destroy();
    header('Location: login.php'); 
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time(); 

include("include/connection.php");

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Execute Delete
    $sql = "DELETE FROM buy WHERE invoice_no = '$id'";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Transaction Deleted Successfully.'); window.location.href='index.php';</script>"; 
    } else {
        echo "Error deleting: " . mysqli_error($conn);
    }
}
?>