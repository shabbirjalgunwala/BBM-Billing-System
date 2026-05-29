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

require_once("include/header.php");
require_once("include/connection.php");

// --- Handle Form Update ---
if(isset($_POST['update_customer'])) {
    $id = intval($_POST['id']);
    $cname = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $gst = mysqli_real_escape_string($conn, $_POST['gst_number']);
    $state_type = mysqli_real_escape_string($conn, $_POST['state_type']);

    $sql = "UPDATE customers SET customer_name='$cname', gst_number='$gst', state_type='$state_type' WHERE id='$id'";
    if(mysqli_query($conn, $sql)) {
        // CHANGED: Redirects to add_customer.php on success
        echo "<script>alert('Customer Updated Successfully!'); window.location.href='add_customer.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// --- Fetch Existing Data ---
$row = null;
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM customers WHERE id = '$id'");
    if(mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
    } else {
        die("<div style='padding:50px; text-align:center;'><h2>Customer ID Not Found</h2></div>");
    }
} else {
    die("<div style='padding:50px; text-align:center;'><h2>No Customer ID Provided to Edit.</h2></div>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
    <style>
        /* Exact styles copied from add_customer.php / transaction.php */
        .container{flex: 1;display: flex;flex-direction: column;overflow-y: auto; min-height: 100vh; background-color: #f4f6f9;}
        .rcontent { padding: 30px; width: 100%; box-sizing: border-box; justify-self: center; }
        .invoice-box { background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 30px; border: 1px solid #e2e8f0; margin-bottom: 30px;}
        
        /* Fixed Heading Color */
        .heading{ color: #003366; margin-bottom: 30px; padding-bottom: 25px; border-bottom: 2px dashed #e2e8f0; }
        
        .invoice-header-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 30px; }
        
        .invoice-group { display: flex; flex-direction: column; }
        .invoice-group label { font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .invoice-group input, .invoice-group select { padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; color: #334155; background-color: #f8fafc; transition: all 0.3s ease; outline: none; }
        
        /* Fixed Input Focus Color */
        .invoice-group input:focus, .invoice-group select:focus { border-color: #6ee7b7; background-color: #fff; box-shadow: 0 0 0 3px rgba(110, 231, 183, 0.2); }
        
        .invoice-footer { display: flex; justify-content: flex-start; align-items: center; padding-top: 20px; border-top: 2px solid #f1f5f9; }
        
        /* Button Layout */
        .footer-buttons { display: flex; gap: 15px; width: 100%; }
        
        /* Button Colors to Match Edit Transaction */
        .btn-pay { flex: 2; background-color: white; color: #003366; border: solid 1px #003366; padding: 15px; border-radius: 6px; font-size: 15px; font-weight: bold; text-transform: uppercase; cursor: pointer; transition: 0.3s;}
        .btn-pay:hover{background-color: #003366; color: white;}
        
        .btn-cancel { flex: 1; background-color: white; color: #64748b; padding: 15px; border: solid 1px #64748b; border-radius: 6px; font-size: 15px; font-weight: bold; text-transform: uppercase; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; transition: 0.3s;}
        .btn-cancel:hover{background-color: #64748b; color: white;}

        .btn-del-main { flex: 1; background-color: white; color: #ef4444; border: 1px solid #ef4444; padding: 15px; border-radius: 6px; font-size: 15px; font-weight: bold; text-transform: uppercase; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; transition: 0.3s;}
        .btn-del-main:hover { background-color: #ef4444; color: white;}

        /* Fallback for the new delete button on mobile */
        @media screen and (max-width: 768px) {
            .btn-del-main {
                width: 100% !important;
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                box-sizing: border-box;
            }
        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="rcss/customer.css">
</head>

<body>
<?php include("include/left_content.php"); ?>

<div class="container">
    <div class="rcontent">
        <div class="invoice-box">
            <form action="" method="post">
                <h2 class="heading">Edit Customer #<?php echo $row['id']; ?></h2>
                
                <div class="invoice-header-grid">
                    
                    <div class="invoice-group">
                        <label>Customer ID (Not Editable)</label>
                        <input type="text" name="id" value="<?php echo $row['id']; ?>" readonly style="background: #e2e8f0;">
                    </div>

                    <div class="invoice-group">
                        <label>Customer Name *</label>
                        <input type="text" name="customer_name" value="<?php echo $row['customer_name']; ?>" required>
                    </div>

                    <div class="invoice-group">
                        <label>Customer GSTIN (Optional)</label>
                        <input type="text" name="gst_number" value="<?php echo $row['gst_number']; ?>">
                    </div>

                    <div class="invoice-group">
                        <label>Firm State Type *</label>
                        <select name="state_type" required>
                            <option value="CGST & SGST" <?php if($row['state_type'] == 'CGST & SGST') echo 'selected'; ?>>Within State Firm (CGST & SGST)</option>
                            <option value="IGST" <?php if($row['state_type'] == 'IGST') echo 'selected'; ?>>Other State Firm (IGST)</option>
                        </select>
                    </div>

                </div>

                <div class="invoice-footer">
                    <div class="footer-buttons">
                        <button type="submit" name="update_customer" class="btn-pay">Update</button>
                        <a href="add_customer.php" class="btn-cancel">Cancel</a>
                        <a href="add_customer.php?del_id=<?php echo $row['id']; ?>" class="btn-del-main" onclick="return confirm('WARNING: Are you sure you want to completely delete this customer?');">Delete</a>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
</body>
</html>