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

// 1. REPLICATE FILTER LOGIC
$condition = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $condition .= "AND (invoice_no LIKE '%$search%')";
}
if(isset($_GET['find']) && !empty($_GET['find'])) {
    $find = mysqli_real_escape_string($conn, $_GET['find']);
    $condition .= "AND (cname LIKE '%$find%')"; 
}
if (isset($_GET['date1']) && !empty($_GET['date1']) && isset($_GET['date2']) && !empty($_GET['date2'])) {
    $date1 = mysqli_real_escape_string($conn, $_GET['date1']);
    $date2 = mysqli_real_escape_string($conn, $_GET['date2']);
    $condition .= " AND (purchase_date BETWEEN '$date1' AND '$date2')";
}

// Get Data
$query = "SELECT * FROM buy WHERE 1=1 $condition ORDER BY invoice_no";
$result = mysqli_query($conn, $query);

// COUNT TOTAL ROWS FOR PAGE BREAK LOGIC
$total_rows = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print All Bills</title>
    <style>
        /* --- SCREEN STYLES --- */
        body { font-family: 'Segoe UI', Tahoma, sans-serif; padding: 40px; background: #525659; margin: 0; }
        
        .no-print-bar {
            position: fixed; top: 0; left: 0; right: 0;
            background: #333; padding: 15px; text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3); z-index: 1000;
        }
        .btn-top { 
            padding: 10px 25px; border: none; border-radius: 4px; 
            font-weight: bold; cursor: pointer; color: white; margin: 0 5px; 
            font-size: 14px; text-transform: uppercase;
        }
        .btn-print { background: #003366; }
        .btn-close { background: #ef4444; }
        .info-text { color: white; margin-right: 20px; font-weight: bold; font-size: 16px; }

        /* Invoice Box on Screen */
        .invoice-container { 
            background: white; 
            max-width: 800px; 
            margin: 80px auto 50px auto; 
            padding: 40px; 
            border-radius: 10px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
        }
        
        /* --- BILL CONTENT STYLES --- */
        .bill-header { display: flex; justify-content: space-between; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 2px solid #eee; }
        .company-details h1 { margin: 0; color: #003366; font-size: 28px; }
        .company-details h4 {display:contents; color:#334155; margin-bottom: 1px;}
        .invoice-details { text-align: right; }
        .invoice-details h2 { margin: 0 0 10px 0; color: #ef4444; }
        .numdate h4{ display: contents; margin-bottom: 2px; color: #003366;}
        
        .customer-info { margin-bottom: 30px; display: flex; justify-content: space-between; border-bottom: 2px solid #eee;}
        .info-box{margin-bottom: 10px;}
        .info-box strong { font-size: medium; display: block; color: #64748b; text-transform: uppercase; }
        .info-box span { font-size: large; font-weight: bold; color: #334155; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #003366; color: white; text-align: left; padding: 12px; font-size: 14px; text-transform: uppercase; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #333; font-weight: bold;}
        
        .totals-section { display: flex; justify-content: flex-end; }
        .totals-table { width: 300px; }
        .totals-table td { text-align: right; padding: 8px 0; border: none; }
        .grand-total { font-size: 20px; font-weight: bold; color: #003366; border-top: 2px solid #003366 !important; padding-top: 15px !important; }
        
        .detail-section{ margin-top:100px; border-top: 2px solid #eee; padding: 10px; padding-top: 10px;}
        .bank-details {border: 1px solid #ccc; padding: 15px; padding-top: 0px;}
        .bank-details h4{display: contents; margin-bottom: 2px; color: #64748b; }
        .footer span, .bank-details span{color: #334155; letter-spacing: 3px; text-transform: uppercase;}
        .bank-details h3{color: #003366; text-transform: uppercase;}
        
        .footer{margin-top: 15px;}
        .footer h4{display: contents; margin-bottom: 2px;}

        /* --- PRINT SETTINGS --- */
        @media print {
            body { 
                background: white; 
                padding: 0; 
                margin: 0; 
            }
            .no-print-bar { display: none !important; }
            
            .invoice-container { 
                border: 2px solid #003366 !important;
                box-shadow: none; 
                border-radius: 0; 
                margin: 0; 
                padding: 15px;
                display: flex;
                flex-direction: column;
                min-height: 27cm; 
                box-sizing: border-box;
                page-break-after: auto;
            }
            
            .invoice-container.force-break {
                page-break-after: always;
            }

            th { border: 1px solid navy !important; border-collapse: separate !important;}
            
            .detail-section { 
                margin-top: auto; 
                border-top: 2px solid #eee; 
                padding-top: 10px;
            }
            @page {
                size: A4;
            }
        }
    </style>
    <link rel="stylesheet" type="text/css" href="rcss//print_all_bills.css">
</head>
<body>

<div class="no-print-bar">
    <span class="info-text">Total Bills: <?php echo $total_rows; ?></span>
    <button onclick="window.print()" class="btn-top btn-print">PRINT ALL BILLS</button>
    <button onclick="window.close()" class="btn-top btn-close">CLOSE</button>
</div>

<?php
if ($total_rows > 0) {
    $counter = 0; // Initialize Counter
    
    while ($row = mysqli_fetch_array($result)) {
        $counter++; // Increment Counter
        $break_class = ($counter < $total_rows) ? 'force-break' : '';
        
        $names = !empty($row['p_name']) ? explode(", ", $row['p_name']) : [];
        $rates = !empty($row['p_price']) ? explode(", ", $row['p_price']) : [];
        $qtys  = !empty($row['p_quantity']) ? explode(", ", $row['p_quantity']) : [];
?>

    <div class="invoice-container <?php echo $break_class; ?>">
        
        <div class="bill-header">
            <div class="company-info">
                <div class="company-details">
                    <h1>Burhani Building Material</h1>
                    <h4>Khetia Road, Pansemal - 451770</h4><br>
                    <h4>Phone: +919424057921</h4><br>
                    <h4>Email: taherjalgon@gmail.com</h4><br>
                    <h4>GSTIN: 23ACXPB2743A1Z1</h4><br>
                </div>
            </div>
            <div class="invoice-details">
                <h2>INVOICE</h2>
                <div class="numdate">
                    <br><h4>Bill No: #<?php echo ($row['invoice_no'] > 99999) ? ($row['invoice_no'] % 10000) : $row['invoice_no']; ?></h4><br>
                    <h4>Date: <?php echo date("d-m-Y", strtotime($row['purchase_date'])); ?></h4><br>
                </div>
            </div>
        </div>

        <div class="customer-info">
            <div class="info-box">
                <strong>Bill To:  <span><?php echo $row['cname']; ?></span></strong>
                <strong>GSTIN: <span><?php echo !empty($row['gstin']) ? $row['gstin'] : '-'; ?></span></strong>
            </div>
            <div class="info-box" style="text-align: right;">
                <strong>Vehicle No:</strong>
                <span><?php echo (!empty($row['vehicle_no']) && $row['vehicle_no'] != 'N/A') ? $row['vehicle_no'] : 'N/A'; ?></span>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="50%">Product</th>
                    <th width="15%">Qty</th>
                    <th width="15%">Rate</th>
                    <th width="20%" style="text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if(count($names) > 0) {
                    for($i=0; $i < count($names); $i++) { 
                        $r = isset($rates[$i]) ? $rates[$i] : 0;
                        $q = isset($qtys[$i]) ? $qtys[$i] : 0;
                        $line_total = (float)$r * (float)$q;
                        
                        // --- NEW LOGIC FOR 18% ITEM ---
                        $display_qty = $q;
                        $display_rate = number_format((float)$r, 2);
                        
                        if (trim($names[$i]) === '18% Item') {
                            $display_qty = '-';
                            $display_rate = '-';
                        }
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($names[$i]); ?></td>
                    <td><?php echo $display_qty; ?></td>
                    <td><?php echo $display_rate; ?></td>
                    <td style="text-align:right"><?php echo number_format($line_total, 2); ?></td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='4' style='text-align:center'>No products found.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td>Sub Total:</td>
                    <td><?php 
                        $sub_val = $row['total_amount'] - ($row['cgst'] * 2) - $row['igst'];
                        echo number_format($sub_val, 2); 
                    ?></td>
                </tr>
                
                <?php if($row['igst'] > 0) { ?>
                    <tr><td>IGST (18%):</td><td><?php echo number_format($row['igst'], 2); ?></td></tr>
                <?php } else { ?>
                    <tr><td>CGST (9%):</td><td><?php echo number_format($row['cgst'], 2); ?></td></tr>
                    <tr><td>SGST (9%):</td><td><?php echo number_format($row['sgst'], 2); ?></td></tr>
                <?php } ?>

                <tr>
                    <td class="grand-total">Grand Total:</td>
                    <td class="grand-total">Rs. <?php echo number_format($row['total_amount'], 2); ?></td>
                </tr>
            </table>
        </div>
        
        <div class="detail-section">
            <div class="bank-details">
                <h3>Bank Details </h3>
                <h4>Bank Name: <span>State Bank of India</span></h4><br>
                <h4>Account Name: <span>Burhani Building Material</span></h4><br>
                <h4>Account Number: <span>38948798169</span></h4><br>
                <h4>IFSC Code: <span>SBIN0030038</span></h4><br>
            </div>

            <div class="footer">
                <h4>Subject to <span>KHETIA</span> Jurisdiction</h4><br>
                <h4>Goods Once Sold Shall Not Be Taken Back </h4><br>
                <h4 style="display:flex; justify-content:flex-end;"><span>For: <span>BURHANI BUILDING MATERIAL</span></span></h4>
                <h4 style="display:flex; justify-content:center;">THANK YOU FOR YOUR BUSINESS!!</h4>
            </div>
        </div>

    </div>

<?php
    } 
} else {
    echo "<h2 style='text-align:center; color:white; margin-top:100px;'>No Bills Found matching your filter.</h2>";
}
?>

</body>
</html>