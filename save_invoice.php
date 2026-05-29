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

// Enable error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if(isset($_POST['save_trans'])) {
    
    try {
        // 1. Get Inputs
        $invoice_no    = intval($_POST['display_trans_id']); 
        $purchase_date = $_POST['trans_date'];
        $cname         = $_POST['cust_name'];
        $gstin         = $_POST['cust_gst'];
        $grand_total   = $_POST['grand_total'];
        
        // NEW: Handle Vehicle Number (Default to N/A if empty)
        $vehicle_no = !empty($_POST['vehicle_no']) ? $_POST['vehicle_no'] : "N/A";

        $cgst = !empty($_POST['hid_cgst']) ? $_POST['hid_cgst'] : 0;
        $sgst = !empty($_POST['hid_sgst']) ? $_POST['hid_sgst'] : 0;
        $igst = !empty($_POST['hid_igst']) ? $_POST['hid_igst'] : 0;

        $p_names_str = implode(", ", $_POST['p_name']);
        $p_rates_str = implode(", ", $_POST['p_rate']);
        $p_qtys_str  = implode(", ", $_POST['p_qty']);
        
        $p_names_safe = mysqli_real_escape_string($conn, $p_names_str);

        // 2. Insert Data (Added vehicle_no)
        $sql = "INSERT INTO buy (
                    invoice_no, purchase_date, total_amount, cname, gstin, 
                    cgst, sgst, igst, 
                    p_name, p_price, p_quantity, vehicle_no
                ) VALUES (
                    '$invoice_no', '$purchase_date', '$grand_total', '$cname', '$gstin', 
                    '$cgst', '$sgst', '$igst', 
                    '$p_names_safe', '$p_rates_str', '$p_qtys_str', '$vehicle_no'
                )";

        if(mysqli_query($conn, $sql)) {
            header("Location: print_invoice.php?id=$invoice_no");
            exit();
        } 
    }catch (Exception $e) {
        echo "<div style='color:red; padding:20px; border:2px solid red;'>";
        echo "<h2>Transaction Failed!</h2>";
        echo "<strong>Error:</strong> " . $e->getMessage();
        echo "</div>";
    }
}
?>