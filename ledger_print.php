<?php
session_start();
// Security Check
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
$filter_summary = "All Transactions"; 

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $condition .= "AND (invoice_no LIKE '%$search%')";
    $filter_summary = "By Invoice Number (".$search.")";
}
if(isset($_GET['find']) && !empty($_GET['find'])) {
    $find = mysqli_real_escape_string($conn, $_GET['find']);
    $condition .= "AND (cname LIKE '%$find%')"; 
    $filter_summary = "By Customer Name (".$find.")";
}
if (isset($_GET['date1']) && !empty($_GET['date1']) && isset($_GET['date2']) && !empty($_GET['date2'])) {
    $date1 = mysqli_real_escape_string($conn, $_GET['date1']);
    $date2 = mysqli_real_escape_string($conn, $_GET['date2']);
    $condition .= " AND (purchase_date BETWEEN '$date1' AND '$date2')";
    $filter_summary = "From: " . date("d-m-Y", strtotime($date1)) . " To: " . date("d-m-Y", strtotime($date2));
}

$query = "SELECT * FROM buy WHERE 1=1 $condition ORDER BY invoice_no";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Ledger</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; padding: 20px; }
        
        .container { 
            background: white; 
            max-width: 1100px; 
            margin: 0 auto; 
            padding: 40px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        }
        
        .no-print-buttons { 
            display: flex; 
            gap: 10px; 
            margin-bottom: 20px; 
            justify-content: center; 
        }
        
        .btn { 
            padding: 10px 25px; 
            border: none; 
            border-radius: 5px; 
            font-weight: bold; 
            cursor: pointer; 
            text-decoration: none; 
            color: white; 
            font-size: 14px;
        }
        .btn-print { background: #003366; }
        .btn-home { background: #28a745; }

        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #003366; padding-bottom: 15px; }
        .header h1 { margin: 0; color: #003366; text-transform: uppercase; }
        .header p { margin: 5px 0 0; color: #555; font-size: 14px; }

        /* Table Styles */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; table-layout: fixed; }
        th { background: #003366; color: white; padding: 8px; border: 1px solid #000; font-size: 12px; text-transform: uppercase;}
        td { padding: 8px; border: 1px solid #ccc; font-size: 12px; color: #333; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* Total Row Styling */
        .total-row td { 
            background-color: #e2e8f0; 
            font-weight: bold; 
            color: #003366; 
            border: 1px solid #000;
            font-size: 14px;
        }

        @media screen and (max-width: 1024px) {
            .btn{  
                padding: 20px 50px; border: none; border-radius: 20px;
                font-weight: bold; cursor: pointer; color: white; margin: 0 15px; 
                font-size: 30px; text-transform: uppercase;
            }
        }

        /* PRINT STYLES */
        @media print {
            @page { size: A4 portrait; margin: 10mm; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; width: 100%; padding: 0; margin: 0; }
            .no-print-buttons { display: none !important; } 
            th { background-color: #ccc !important; color: black !important; border: 1px solid black; }
            td { border: 1px solid black; }
            /* Force the total row to stay together on page breaks */
            .total-row { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

<div class="no-print-buttons">
    <button onclick="window.print()" class="btn btn-print">PRINT LEDGER</button>
    <button onclick="window.close()" class="btn btn-home">CLOSE & HOME</button>
</div>

<div class="container">
    <div class="header">
        <h1>Burhani Building Material</h1>
        <p>Transaction Ledger Report</p>
        <p><strong>Filter:</strong> <?php echo $filter_summary; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="8%">Bill No</th>
                <th width="12%">Date</th>
                <th width="30%">Customer Name</th>
                <th width="15%">GSTIN</th>
                <th width="15%">Vehicle No</th>
                <th width="20%" class="text-right">Amount (Rs)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grand_total = 0;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
                    $grand_total += $row['total_amount'];
                    
                    $date = date("d-m-Y", strtotime($row['purchase_date']));
                    $cname = !empty($row['cname']) ? $row['cname'] : 'Walk-in';
                    $vehicle = (!empty($row['vehicle_no']) && $row['vehicle_no'] != 'N/A') ? $row['vehicle_no'] : '-';
                    $gstin = !empty($row['gstin']) ? $row['gstin'] : '-';
                    $amount = number_format($row['total_amount'], 2);
            ?>
            <tr>
                <td class="text-center"><?php echo ($row['invoice_no'] > 99999) ? ($row['invoice_no'] % 10000) : $row['invoice_no']; ?></td>
                <td class="text-center"><?php echo $date; ?></td>
                <td><?php echo $cname; ?></td>
                <td class="text-center"><?php echo $gstin; ?></td>
                <td class="text-center"><?php echo $vehicle; ?></td>
                <td class="text-right"><?php echo $amount; ?></td>
            </tr>
            <?php 
                } 
                
                // --- TOTAL ROW NOW INSIDE TBODY (Last Row) ---
                ?>
                <tr class="total-row">
                    <td colspan="5" class="text-right">GRAND TOTAL:</td>
                    <td class="text-right">Rs. <?php echo number_format($grand_total, 2); ?></td>
                </tr>
                <?php

            } else {
                echo "<tr><td colspan='6' class='text-center' style='padding:20px;'>No transactions found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>