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

// --- Handle Customer Deletion ---
if(isset($_GET['del_id'])) {
    $del_id = intval($_GET['del_id']);
    $del_sql = "DELETE FROM customers WHERE id='$del_id'";
    if(mysqli_query($conn, $del_sql)) {
        echo "<script>alert('Customer Deleted Successfully!'); window.location.href='add_customer.php';</script>";
    } else {
        echo "<script>alert('Error Deleting Customer!');</script>";
    }
}

// --- Handle Form Submission ---
if(isset($_POST['save_customer'])) {
    // We now capture the explicitly generated ID from the form
    $customer_id = mysqli_real_escape_string($conn, $_POST['customer_id']);
    $cname = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $gst = mysqli_real_escape_string($conn, $_POST['gst_number']);
    $state_type = mysqli_real_escape_string($conn, $_POST['state_type']);

    // The INSERT query now includes the 'id' column
    $sql = "INSERT INTO customers (id, customer_name, gst_number, state_type) VALUES ('$customer_id', '$cname', '$gst', '$state_type')";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Customer Added Successfully!'); window.location.href='add_customer.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// --- Get Next ID for Display & Insertion (Using your custom logic) ---
$id_query = mysqli_query($conn, "SELECT id FROM customers ORDER BY id DESC LIMIT 1");
$id_row = mysqli_fetch_array($id_query);

if ($id_row) {
    $next_id = $id_row['id'] + 1;
    // Extra safety: ensure it never drops below 10001 if existing IDs are low
    if ($next_id < 10001) {
        $next_id = 10001;
    }
} else {
    $next_id = 10001;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Customer</title>
    <style>
        /* Exact styles copied from transaction.php */
        .container{flex: 1;display: flex;flex-direction: column;overflow-y: auto; min-height: 100vh; background-color: #f4f6f9;}
        .rcontent { padding: 30px; width: 100%; box-sizing: border-box; justify-self: center; }
        .invoice-box { background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 30px; border: 1px solid #e2e8f0; margin-bottom: 30px;}
        .heading{ color: #003366; margin-bottom: 30px; padding-bottom: 25px; border-bottom: 2px dashed #e2e8f0; }
        
        /* Grid layout for inputs */
        .invoice-header-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 30px; }
        
        .invoice-group { display: flex; flex-direction: column; }
        .invoice-group label { font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .invoice-group input, .invoice-group select { padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; color: #334155; background-color: #f8fafc; transition: all 0.3s ease; outline: none; }
        .invoice-group input:focus, .invoice-group select:focus { border-color: #6ee7b7; background-color: #fff; box-shadow: 0 0 0 3px rgba(110, 231, 183, 0.2); }
        
        /* Footer area */
        .invoice-footer { display: flex; justify-content: flex-start; align-items: center; padding-top: 20px; border-top: 2px solid #f1f5f9; }
        .footer-buttons { display: flex; gap: 15px; }
        
        /* Exact Button Styles */
        .btn-pay { background-color: white; color: #003366; padding: 12px 30px; border: 1px solid #003366; border-radius: 6px; font-size: 15px; font-weight: bold; text-transform: uppercase; cursor: pointer; transition: 0.3s;}
        .btn-pay:hover{background-color: #003366; color: white;}
        .btn-cancel { background-color: white; color: #ef4444; padding: 12px 30px; border: 1px solid #ef4444; border-radius: 6px; font-size: 15px; font-weight: bold; text-transform: uppercase; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; transition: 0.3s;}
        .btn-cancel:hover{background-color: #ef4444; color: white;}

        /* --- STYLES FOR VIEW CUSTOMERS SECTION --- */
        .table-header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 2px dashed #e2e8f0; }
        .table-header-flex h2 { color: #003366; margin: 0; font-size: 24px; }
        
        .btn-toggle { background-color: #003366; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: 0.3s;}
        .btn-toggle:hover { opacity: 0.9; }
        
        .table-section { display: none; animation: fadeIn 0.3s; }
        .search-bar { width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; margin-bottom: 20px; box-sizing: border-box; outline: none;}
        .search-bar:focus { border-color: #0ea5e9; box-shadow: 0 0 5px rgba(14, 165, 233, 0.2); }
        
        .cust-table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;}
        .cust-table th { background-color: #003366; color: #ffffff; text-align: left; padding: 15px; font-size: 13px; font-weight: 600; text-transform: uppercase; }
        .cust-table td { padding: 12px 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #334155; }
        
        .action-btns { display: flex; gap: 8px; }
        
        .btn-edit { background: #003366; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: bold;}
        .btn-edit:hover { opacity: 0.9; }
        
        .btn-delete { background: #ef4444; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: bold;}
        .btn-delete:hover { background: #dc2626; }

        .empty-message { padding: 30px; text-align: center; color: #ef4444; font-weight: bold; font-size: 16px; background: #fee2e2; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="rcss/customer.css">
</head>

<body>
<?php include("include/left_content.php"); ?>

<div class="container">
    <div class="rcontent">
        
        <div class="invoice-box">
            
            <div class="table-header-flex">
                <h2>Existing Customers</h2>
                <button class="btn-toggle" onclick="toggleTable()">Show / Hide</button>
            </div>
            
            <div id="customerTableDiv" class="table-section">
                <input type="text" id="searchInput" class="search-bar" placeholder="Search by ID, Name, or GSTIN..." onkeyup="filterCustomers()">
                
                <div style="overflow-x: auto;">
                    <table class="cust-table" id="customersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer Name</th>
                                <th>GSTIN</th>
                                <th>State Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cust_query = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");
                            if(mysqli_num_rows($cust_query) > 0) {
                                while($crow = mysqli_fetch_assoc($cust_query)) {
                            ?>
                            <tr class="data-row">
                                <td>#<?php echo $crow['id']; ?></td>
                                <td><?php echo $crow['customer_name']; ?></td>
                                <td><?php echo !empty($crow['gst_number']) ? $crow['gst_number'] : '-'; ?></td>
                                <td><?php echo $crow['state_type']; ?></td>
                                <td class="action-btns">
                                    <a href="edit_customer.php?id=<?php echo $crow['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="?del_id=<?php echo $crow['id']; ?>" class="btn-delete" onclick="return confirm('WARNING: Are you sure you want to delete this customer?');">Delete</a>
                                </td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='5'><div class='empty-message'>No Customers Found in Database.</div></td></tr>";
                            }
                            ?>
                            <tr id="notFoundRow" style="display: none;">
                                <td colspan="5" style="text-align: center; color: red; font-weight: bold; padding: 20px;">
                                    Customer not found
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="invoice-box">
            <form action="" method="post">
                <h2 class="heading">Add New Customer</h2>
                
                <div class="invoice-header-grid">
                    
                    <div class="invoice-group">
                        <label>Customer ID</label>
                        <input type="text" name="customer_id" value="<?php echo $next_id; ?>" readonly style="background: #e2e8f0;">
                    </div>

                    <div class="invoice-group">
                        <label>Customer Name *</label>
                        <input type="text" name="customer_name" placeholder="Enter Firm or Person Name" required>
                    </div>

                    <div class="invoice-group">
                        <label>Customer GSTIN (Optional)</label>
                        <input type="text" name="gst_number" placeholder="Enter GST Number">
                    </div>

                    <div class="invoice-group">
                        <label>Firm State Type *</label>
                        <select name="state_type" required>
                            <option value="">-- Select Type --</option>
                            <option value="CGST & SGST">Within State Firm (CGST & SGST)</option>
                            <option value="IGST">Out of State Firm (IGST)</option>
                        </select>
                    </div>

                </div>

                <div class="invoice-footer">
                    <div class="footer-buttons">
                        <button type="submit" name="save_customer" class="btn-pay">Save Customer</button>
                        <a href="index.php" class="btn-cancel">Cancel</a>
                    </div>
                </div>

            </form>
        </div>

    </div>
</div>

<script>
    function toggleTable() {
        var tableDiv = document.getElementById("customerTableDiv");
        if (tableDiv.style.display === "none" || tableDiv.style.display === "") {
            tableDiv.style.display = "block";
        } else {
            tableDiv.style.display = "none";
        }
    }

    function filterCustomers() {
        var input = document.getElementById("searchInput");
        var filter = input.value.toUpperCase();
        var table = document.getElementById("customersTable");
        var trs = table.getElementsByClassName("data-row");
        var notFoundRow = document.getElementById("notFoundRow");
        var anyRowVisible = false;

        for (var i = 0; i < trs.length; i++) {
            var tds = trs[i].getElementsByTagName("td");
            var matchFound = false;
            
            for (var j = 0; j < tds.length - 1; j++) {
                if (tds[j]) {
                    var txtValue = tds[j].textContent || tds[j].innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        matchFound = true;
                        break; 
                    }
                }
            }
            
            if (matchFound) {
                trs[i].style.display = "";
                anyRowVisible = true;
            } else {
                trs[i].style.display = "none";
            }
        }

        if (trs.length > 0) {
            if (anyRowVisible) {
                notFoundRow.style.display = "none";
            } else {
                notFoundRow.style.display = "";
            }
        }
    }
</script>

</body>
</html>