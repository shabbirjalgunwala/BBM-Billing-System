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

if(isset($_POST['update_trans'])) {
    
    // 1. Get ID & Header Data
    $new_id = intval($_POST['invoice_no']);
    $old_id = intval($_POST['original_invoice_no']); // From the hidden field
    
    // 2. CHECK: If ID changed, does the NEW ID already exist?
    if($new_id != $old_id) {
        $check_query = mysqli_query($conn, "SELECT invoice_no FROM buy WHERE invoice_no = '$new_id'");
        if(mysqli_num_rows($check_query) > 0) {
            echo "<script>
                    alert('Error: Transaction ID $new_id already exists! Please choose a different ID.'); 
                    window.history.back();
                  </script>";
            exit();
        }
    }

    // 3. Get other data
    $purchase_date = $_POST['trans_date'];
    $cname         = $_POST['cust_name'];
    $gstin         = $_POST['cust_gst'];
    $grand_total   = $_POST['grand_total'];
    
    // Handle Vehicle (Default N/A)
    $vehicle_no = !empty($_POST['vehicle_no']) ? $_POST['vehicle_no'] : "N/A";

    $cgst = $_POST['hid_cgst'];
    $sgst = $_POST['hid_sgst'];
    $igst = $_POST['hid_igst'];

    $p_names_str = implode(", ", $_POST['p_name']);
    $p_rates_str = implode(", ", $_POST['p_rate']);
    $p_qtys_str  = implode(", ", $_POST['p_qty']);
    $p_names_safe = mysqli_real_escape_string($conn, $p_names_str);

    // 4. Update Query (Use old_id for WHERE, new_id for SET)
    $sql = "UPDATE buy SET 
            invoice_no = '$new_id', 
            purchase_date = '$purchase_date',
            total_amount = '$grand_total',
            cname = '$cname',
            gstin = '$gstin',
            vehicle_no = '$vehicle_no',
            cgst = '$cgst',
            sgst = '$sgst',
            igst = '$igst',
            p_name = '$p_names_safe',
            p_price = '$p_rates_str',
            p_quantity = '$p_qtys_str'
            WHERE invoice_no = '$old_id'";

    if(mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Transaction Updated Successfully!'); 
                window.location.href='print_invoice.php?id=$new_id';
              </script>";
    } else {
        echo "Error Updating: " . mysqli_error($conn);
    }
}
?>