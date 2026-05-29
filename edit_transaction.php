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

include("include/header.php"); 
require_once("include/connection.php"); 

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM buy WHERE invoice_no = '$id'");
    $row = mysqli_fetch_array($query);
    
    if(!$row) { die("Transaction not found."); }

    $p_names = explode(", ", $row['p_name']);
    $p_rates = explode(", ", $row['p_price']);
    $p_qtys  = explode(", ", $row['p_quantity']);
} else {
    header("Location: transactions.php"); 
    exit();
}

$cust_query = mysqli_query($conn, "SELECT * FROM customers ORDER BY customer_name ASC");
$customers = [];
while($c = mysqli_fetch_assoc($cust_query)){
    $customers[] = $c;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Invoice #<?php echo $row['invoice_no']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="rcss//edit_trans.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        /* Synced EXACTLY with transaction.php for perfect alignment */
        .container{flex: 1;display: flex;flex-direction: column;overflow-y: auto; min-height: 100vh; background-color: #f4f6f9;}
        .rcontent { padding: 30px; width: 100%; box-sizing: border-box; justify-self: center; }
        .invoice-box { background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 30px; border: 1px solid #e2e8f0; }
        
        .heading{ color: #003366; margin-bottom: 30px; padding-bottom: 25px; border-bottom: 2px dashed #e2e8f0; }
        .invoice-header-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 25px; margin-bottom: 30px; padding-bottom: 25px; border-bottom: 2px dashed #e2e8f0; }
        .invoice-group { display: flex; flex-direction: column; }
        .invoice-group label { font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .invoice-group input, .invoice-group select { padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; color: #334155; background-color: #f8fafc; transition: all 0.3s ease; outline: none; }
        .invoice-group input:focus, .invoice-group select:focus { border-color: #0ea5e9; background-color: #fff; box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1); }
        input[readonly] { background-color: #e2e8f0; color: #94a3b8; cursor: not-allowed; border-color: #e2e8f0;}
        
        .product-table-container { margin-bottom: 30px; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;}
        .product-table { width: 100%; border-collapse: collapse; background: #fff;}
        .product-table th { background-color: #003366; color: white; text-align: left; padding: 15px; font-size: 12px; font-weight: 700; text-transform: uppercase;}
        .product-table td { padding: 10px; border-bottom: 1px solid #f1f5f9;}
        .product-table input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; font-size: 14px;}
        .productbox{width:40%;} .ratebox{width: 20%;} .quantitybox{width: 15%;}
        
        .btn-remove { background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; font-weight: bold; font-size: 16px; line-height: 1; display: flex; align-items: center; justify-content: center; transition: 0.2s;}
        .btn-remove:hover { background: #ef4444; color: white;}
        
        .btn-add-row { margin: 10px; background-color: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; padding: 10px 20px; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px; display: inline-block; transition: 0.3s;}
        .btn-add-row:hover{background-color: #0284c7; color: #e0f2fe;}
        
        .btn-add-special { margin: 10px 10px 10px 0; background-color: #fef08a; color: #854d0e; border: 1px solid #fde047; padding: 10px 20px; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px; display: inline-block; transition: 0.3s;}
        .btn-add-special:hover{background-color: #eab308; color: white;}

        .invoice-footer { display: flex; justify-content: flex-end; margin-bottom: 30px; border-top: 2px solid #f1f5f9; padding-top: 20px;}
        .totals-box { width: 300px; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.03);}
        .totals-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; color: #475569;}
        .totals-row.final { margin-top: 15px; padding-top: 15px; border-top: 2px solid #cbd5e1; font-size: 18px; font-weight: 800; color: #003366;}
        
        .action-row { display: flex; gap: 15px; margin-top: 20px; padding-top: 20px; border-top: 2px dashed #e2e8f0;}
        .btn-update{ flex: 2; padding: 15px; border-radius: 6px; font-size: 15px; font-weight: 700; text-transform: uppercase; cursor: pointer; transition: 0.2s; background-color: white; color: #003366; border: solid 1px #003366;}
        .btn-update:hover{ background-color: #003366; color: white;}
        .btn-cancel { flex: 1; background-color: white; color: #64748b; padding: 15px; border: solid 1px #64748b; border-radius: 6px; font-size: 15px; font-weight: 700; text-transform: uppercase; text-decoration: none; text-align: center; display: inline-flex; align-items: center; justify-content: center; transition: 0.2s;}
        .btn-cancel:hover { background-color:#64748b;background-color: #64748b; color: white;}
        .btn-del-main { flex: 1; background-color: white; color: #ef4444; padding: 15px; border: 1px solid #ef4444; border-radius: 6px; font-size: 15px; font-weight: 700; text-transform: uppercase; text-decoration: none; text-align: center; display: inline-flex; align-items: center; justify-content: center; transition: 0.2s;}
        .btn-del-main:hover { background-color: #ef5555; color: white;}
        
        .select2-container .select2-selection--single { height: 42px !important; border: 1px solid #cbd5e1 !important; border-radius: 6px !important; background-color: #f8fafc !important; display: flex; align-items: center; position: relative; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: #334155; font-size: 14px; padding-left: 15px; width: 100%; padding-right: 50px !important;}
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 40px;}
        .select2-container--default .select2-selection--single .select2-selection__clear { position: absolute !important; right: 30px !important; color: #ef4444 !important; font-weight: bold !important; margin-right: 0 !important; padding: 0 5px; }
    </style>

    <script>
        $(document).ready(function() {
            $('#cust_name').select2({ placeholder: "-- Select Customer --", allowClear: true, width: '100%' });
            $('#cust_name').on('select2:open', function (e) { document.querySelector('.select2-search__field').placeholder = 'Type to search alphabetically...'; });

            var initialTax = $('#cust_name').find('option:selected').data('taxtype');
            if(initialTax) {
                $('#tax_type').val(initialTax);
                $('#tax_type_display').val(initialTax === 'IGST' ? 'IGST (Inter-state)' : 'CGST + SGST (Intra-state)');
            }

            $('#cust_name').on('change', function() {
                var selected = $(this).find('option:selected');
                var val = $(this).val();

                if (!val) {
                    $('#cust_gst').val('');
                    $('#tax_type').val('CGST_SGST');
                    $('#tax_type_display').val('Select customer first...');
                    calculateTotal();
                    return;
                }

                var gst = selected.data('gst') || '';
                var taxType = selected.data('taxtype') || 'CGST_SGST';

                $('#cust_gst').val(gst);
                
                $('#tax_type').val(taxType);
                if(taxType === 'IGST') $('#tax_type_display').val('IGST (Inter-state)');
                else if(taxType === 'CGST_SGST') $('#tax_type_display').val('CGST + SGST (Intra-state)');

                calculateTotal();
            });
        });

        function addRow(name = '', rate = '', qty = '', total = '') {
            var table = document.getElementById("pTableBody");
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);

            row.innerHTML = `
                <td><input type="text" name="p_name[]" value="${name}" placeholder="Product Name" required></td>
                <td><input type="number" step="0.01" name="p_rate[]" value="${rate}" class="rate" placeholder="0.00" oninput="calculateTotal()" required></td>
                <td><input type="number" name="p_qty[]" value="${qty}" class="qty" placeholder="1" oninput="calculateTotal()" required></td>
                <td><input type="text" name="p_total[]" value="${total}" class="row-total" placeholder="0.00" readonly style="background: #e2e8f0;"></td>
                <td><button type="button" class="btn-remove" onclick="removeRow(this)">×</button></td>
            `;
        }

        // SPECIAL 18% ROW
        function add18PercentRow(presetTotal = '') {
            var table = document.getElementById("pTableBody");
            var rowCount = table.rows.length;
            var row = table.insertRow(rowCount);

            row.innerHTML = `
                <td><input type="text" name="p_name[]" value="18% Item" readonly style="background: #e2e8f0; font-weight: bold; color: #854d0e;"></td>
                <td>
                    <input type="text" value="-" readonly style="background: #e2e8f0; text-align: center; color: #94a3b8; font-weight: bold;">
                    <input type="hidden" name="p_rate[]" class="rate" value="${presetTotal}"> 
                </td>
                <td>
                    <input type="text" value="-" readonly style="background: #e2e8f0; text-align: center; color: #94a3b8; font-weight: bold;">
                    <input type="hidden" name="p_qty[]" class="qty" value="1">
                </td>
                <td>
                    <input type="number" step="0.01" name="p_total[]" class="row-total manual-total" value="${presetTotal}" placeholder="Enter Total Amount" oninput="calculateTotal()" required style="border-color: #fde047; box-shadow: 0 0 5px rgba(253, 224, 71, 0.4);">
                </td>
                <td><button type="button" class="btn-remove" onclick="removeRow(this)">×</button></td>
            `;
            if(presetTotal) calculateTotal();
        }

        function removeRow(btn) {
            var row = btn.parentNode.parentNode;
            row.parentNode.removeChild(row);
            calculateTotal();
        }

        function calculateTotal() {
            var rates = document.getElementsByClassName('rate');
            var qtys = document.getElementsByClassName('qty');
            var totals = document.getElementsByClassName('row-total');
            var grandTotal = 0;

            for (var i = 0; i < totals.length; i++) {
                var t = 0;
                
                if (totals[i].classList.contains('manual-total')) {
                    t = parseFloat(totals[i].value) || 0;
                    rates[i].value = t; 
                } else {
                    var r = parseFloat(rates[i].value) || 0;
                    var q = parseFloat(qtys[i].value) || 0;
                    t = r * q;
                    totals[i].value = t.toFixed(2);
                }
                grandTotal += t;
            }

            document.getElementById('subtotal_disp').innerText = grandTotal.toFixed(2);
            
            var taxType = document.getElementById('tax_type').value;
            var totalTaxAmt = grandTotal * 0.18; 
            var taxSection = document.getElementById('dynamic-tax-rows');
            
            document.getElementById('hid_cgst').value = 0;
            document.getElementById('hid_sgst').value = 0;
            document.getElementById('hid_igst').value = 0;

            var html = "";
            if (taxType === "CGST_SGST") {
                var halfTax = totalTaxAmt / 2;
                html += `<div class="totals-row"><span>CGST (9%):</span><span>₹ ${halfTax.toFixed(2)}</span></div>`;
                html += `<div class="totals-row"><span>SGST (9%):</span><span>₹ ${halfTax.toFixed(2)}</span></div>`;
                document.getElementById('hid_cgst').value = halfTax.toFixed(2);
                document.getElementById('hid_sgst').value = halfTax.toFixed(2);
            } else {
                html += `<div class="totals-row"><span>IGST (18%):</span><span>₹ ${totalTaxAmt.toFixed(2)}</span></div>`;
                document.getElementById('hid_igst').value = totalTaxAmt.toFixed(2);
            }
            taxSection.innerHTML = html;
            
            var finalAmount = grandTotal + totalTaxAmt;
            document.getElementById('final_disp').innerText = finalAmount.toFixed(2);
            document.getElementById('input_grand_total').value = finalAmount.toFixed(2);
        }

        window.addEventListener('load', function() {
            setTimeout(calculateTotal, 500); 
        });
    </script>
</head>

<body>
<?php include("include/left_content.php"); ?>

<div class="container">
    <div class="rcontent">
        <div class="invoice-box">
            <form action="update_invoice.php" method="post">
                <h2 class="heading">Edit Transaction #<?php echo $row['invoice_no']; ?></h2>
    
                <input type="hidden" name="original_invoice_no" value="<?php echo $row['invoice_no']; ?>">
                <input type="hidden" name="hid_cgst" id="hid_cgst" value="<?php echo $row['cgst']; ?>">
                <input type="hidden" name="hid_sgst" id="hid_sgst" value="<?php echo $row['sgst']; ?>">
                <input type="hidden" name="hid_igst" id="hid_igst" value="<?php echo $row['igst']; ?>">
                <input type="hidden" name="grand_total" id="input_grand_total" value="<?php echo $row['total_amount']; ?>">

                <div class="invoice-header-grid">
                    <div class="invoice-group">
                        <label>Transaction ID</label>
                        <input type="number" name="invoice_no" value="<?php echo $row['invoice_no']; ?>" required readonly style="background: #e2e8f0;">
                    </div>
                    
                    <div class="invoice-group">
                        <label>Date</label>
                        <input type="date" name="trans_date" value="<?php echo $row['purchase_date']; ?>" required>
                    </div>

                    <div class="invoice-group">
                        <label>Customer Name</label>
                        <select name="cust_name" id="cust_name" required>
                            <option value=""></option> <?php foreach($customers as $c): 
                                $tax_val = (strpos(strtoupper($c['state_type']), 'IGST') !== false) ? 'IGST' : 'CGST_SGST';
                                $selected = ($row['cname'] == $c['customer_name']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo htmlspecialchars($c['customer_name']); ?>" 
                                        data-gst="<?php echo htmlspecialchars($c['gst_number']); ?>"
                                        data-taxtype="<?php echo $tax_val; ?>"
                                        <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($c['customer_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="invoice-group">
                        <label>Customer GSTIN</label>
                        <input type="text" name="cust_gst" id="cust_gst" value="<?php echo $row['gstin']; ?>" readonly style="background: #e2e8f0;">
                    </div>

                    <div class="invoice-group">
                        <label>Calculated Tax Type</label>
                        <input type="text" id="tax_type_display" readonly style="background: #e2e8f0; font-weight: bold; color: #003366;">
                        <input type="hidden" name="tax_type" id="tax_type" value="CGST_SGST">
                    </div>

                    <div class="invoice-group">
                        <label>Vehicle No</label>
                        <input type="text" name="vehicle_no" value="<?php echo isset($row['vehicle_no']) ? $row['vehicle_no'] : 'N/A'; ?>">
                    </div>
                </div>

                <div class="product-table-container">
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th class="productbox">Product Name</th>
                                <th class="ratebox">Rate</th>
                                <th class="quantitybox">Quantity</th>
                                <th width="20%">Total</th>
                                <th width="5%"></th>
                            </tr>
                        </thead>
                        <tbody id="pTableBody">
                            <?php 
                            for($i=0; $i < count($p_names); $i++) {
                                $n = htmlspecialchars($p_names[$i]);
                                $r = $p_rates[$i];
                                $q = $p_qtys[$i];
                                
                                // DETECT IF IT IS THE SPECIAL 18% ITEM WHEN LOADING
                                if ($n === '18% Item') {
                                    $t = number_format((float)$r, 2, '.', '');
                                    echo "<script>window.addEventListener('load', function() { add18PercentRow('$t'); });</script>";
                                } else {
                                    $t = number_format((float)$r * (float)$q, 2, '.', '');
                                    echo "<script>window.addEventListener('load', function() { addRow('$n', '$r', '$q', '$t'); });</script>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                    
                    <div>
                        <button type="button" class="btn-add-row" onclick="addRow()">+ Add New Product</button>
                        <button type="button" class="btn-add-special" onclick="add18PercentRow()">+ Add 18% Item</button>
                    </div>
                </div>

                <div class="invoice-footer">
                    <div class="totals-box" style="margin-left: auto;">
                        <div class="totals-row">
                            <span>Sub Total:</span>
                            <span>₹ <span id="subtotal_disp">0.00</span></span>
                        </div>
                        <div id="dynamic-tax-rows">
                            </div>
                        <div class="totals-row final">
                            <span>Grand Total:</span>
                            <span>₹ <span id="final_disp"><?php echo number_format($row['total_amount'], 2); ?></span></span>
                        </div>
                    </div>
                </div>
                
                <div class="action-row">
                    <button type="submit" name="update_trans" class="btn-update">Update & Print</button>
                    <a href="index.php" class="btn-cancel">Cancel</a>
                    <a href="delete_transaction.php?id=<?php echo $id; ?>" onclick="return confirm('Are you sure you want to delete this?');" class="btn-del-main">DELETE</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>