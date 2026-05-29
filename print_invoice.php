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

$row = null; $names = []; $rates = []; $qtys = [];

if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']); 
    
    // UPDATED QUERY: We now look for 'invoice_no'
    $query = mysqli_query($conn, "SELECT * FROM buy WHERE invoice_no = '$id'");
    
    if(mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_array($query);
        
        if(!empty($row['p_name'])) {
            $names = explode(", ", $row['p_name']);
            $rates = explode(", ", $row['p_price']);
            $qtys  = explode(", ", $row['p_quantity']);
        }
    } else {
        die("<h2 style='color:red; text-align:center; margin-top:50px;'>Error: Invoice #$id not found.</h2>");
    }
} else {
    die("<h2 style='color:red; text-align:center; margin-top:50px;'>Error: No Invoice ID provided.</h2>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?php echo ($row['invoice_no'] > 99999) ? ($row['invoice_no'] % 10000) : $row['invoice_no']; ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; padding: 40px; background: #f1f5f9; }
        .buttons{display: flex; justify-items: center;align-items: center; margin-bottom: 30px;}
        .invoice-container { background: white; max-width: 800px; margin: 0 auto; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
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

        .btn-print, .btn-back { background: #003366; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-size: 16px;}
        .btn-back { background: #64748b; margin-left: 10px; text-decoration: none; display: inline-block; }
        @media print {
            body { 
                background: white; 
                padding: 0; 
                margin: 0; 
            }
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
            }
            th { border: 1px solid navy !important; border-collapse: separate !important;}
            
            .detail-section { 
                margin-top: auto; 
                border-top: 2px solid #eee; 
                padding-top: 10px;
            }
            .btn-print, .btn-back { display: none; }
        }
        @page {
            size: A4;
        }
    </style>
</head>
<body>

<div class="invoice-container">
    
    <div class="buttons">
        <button onclick="window.print()" class="btn-print">Print Invoice</button>
        <button onclick="closeAndGoBack()" class="btn-back">Go Back</button>
        <button onclick="window.location.href='index.php'" class="btn-back">Home</button>
    </div>
    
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
            <strong>GSTIN: <span><?php echo $row['gstin']; ?></span></strong>
        </div>
        <div class="info-box" style="text-align: right;">
            <strong>Vehicle No:</strong>
            <span><?php echo isset($row['vehicle_no']) ? $row['vehicle_no'] : 'N/A'; ?></span>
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
            <h4 style="display:flex; justify-content:flex-end;"><span>For: <span>BURHANI BUILDING MATERIAL</span></h4>
            <h4 style="display:flex; justify-content:center;">THANK YOU FOR YOUR BUSINESS!!</h4>
        </div>
    </div>

</div>

</body>
</html>
<script>
    function closeAndGoBack(){
       window.history.back();
    }
</script>