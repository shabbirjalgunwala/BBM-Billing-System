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

require_once("include/connection.php");

// 1. Build Query with Filters
$condition = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $condition .= "AND (invoice_no LIKE '%$search%')";
}
if(isset($_GET['find']) && !empty($_GET['find'])) {
    $find = mysqli_real_escape_string($conn, $_GET['find']);
    $condition .= "AND (cname LIKE '%$find%')"; // Fixed typo 'cnmae' to 'cname'
}
if (isset($_GET['date1']) && !empty($_GET['date1']) && isset($_GET['date2']) && !empty($_GET['date2'])) {
    $date1 = mysqli_real_escape_string($conn, $_GET['date1']);
    $date2 = mysqli_real_escape_string($conn, $_GET['date2']);
    $condition .= " AND (purchase_date BETWEEN '$date1' AND '$date2')"; 
}

// 2. Execute Query
$query = "SELECT * FROM buy WHERE 1=1 $condition ORDER BY invoice_no DESC";
$result = mysqli_query($conn, $query);
?>

<style>
    /* Button Group Styles */
    .btn-group { display: flex; gap: 5px; justify-content: center; }
    .action-btn {
        padding: 6px 10px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 11px;
        font-weight: bold;
        text-transform: uppercase;
        color: white;
        transition: 0.2s;
        border: none;
        cursor: pointer;
    }
    .btn-print { background-color: #003366; } /* Navy */
    .btn-edit { background-color: #0ea5e9; }  /* Sky Blue */
    .btn-delete { background-color: #ef4444; } /* Red */
    
    .action-btn:hover { opacity: 0.8; }
</style>

<table class="custom-table">
    <thead>
        <tr>
            <th>Trans ID</th>
            <th>Date</th>
            <th>Customer Name</th>
            <th>Total Amount</th>
            <th style="text-align: center;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
                
                $id = $row['invoice_no'];
                $display_id = ($id > 99999) ? ($id % 10000) : $id;
                $customer = $row['cname'] ?: 'Walk-in';
                $date_display = date("d M Y", strtotime($row['purchase_date']));
                $total = $row['total_amount'] ?? 0;
                
                ?>
                <tr>
                    <td><strong>#<?php echo $display_id; ?></strong></td>
                    <td><?php echo $date_display; ?></td>
                    <td><?php echo $customer; ?></td>
                    <td style="font-weight: 700; color: #003366;">Rs. <?php echo number_format($total, 2); ?></td>
                    
                    <td style="text-align: center;">
                        <div class="btn-group">
                            <a href="print_invoice.php?id=<?php echo $id;?>" class="action-btn btn-print" title="Print">Print</a>
                            
                            <a href="edit_transaction.php?id=<?php echo $id;?>" class="action-btn btn-edit" title="Edit">Edit</a>
                            
                            <a href="delete_transaction.php?id=<?php echo $id;?>" class="action-btn btn-delete" onclick="return confirm('Are you sure you want to delete Invoice #<?php echo $id; ?>? This cannot be undone.');" title="Delete">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center; padding: 40px; color: #888;'>No transactions found matching your criteria.</td></tr>";
        }
        ?>
    </tbody>
</table>