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
?>
<style>
    /* Main Layout */
    .content-area {
        background-color: #f4f6f9; /* Light grey background for the page */
        min-height: 100vh;
        padding: 30px;
    }

    .transaction-card {
        background: #fff;
        max-width: 1200px;
        margin: 0 auto;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        border: 1px solid #eaeaea;
        overflow: hidden;
    }

    /* Header Section */
    .card-header {
        padding: 25px 30px;
        border-bottom: 2px solid #f4f4f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-title {
        color: #002244;
        font-size: 20px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
    }

    /* Filters & Inputs */
    .filter-group {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    .datecolumns{
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .input-styled {
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        color: #333;
        outline: none;
        transition: all 0.2s;
        min-width: 150px;
    }

    .input-styled:focus {
        border-color: #003366;
        box-shadow: 0 0 5px rgba(0, 51, 102, 0.1);
    }
    .showlabel{
        display: none;
    }
    .btn-search {
        background-color: #003366;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
        transition: background 0.2s;
    }

    .btn-search:hover {
        background-color: #002244;
    }

    /* Table Styles (Applied to content from transtable.php) */
    .table-responsive {
        padding: 0;
        width: 100%;
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        text-align: left;
    }

    .custom-table th {
        background-color: #f8f9fa;
        color: #002244;
        font-weight: 700;
        text-transform: uppercase;
        padding: 15px 20px;
        border-bottom: 2px solid #eaeaea;
        font-size: 13px;
    }

    .custom-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
        color: #444;
    }

    .custom-table tr:last-child td {
        border-bottom: none;
    }

    .custom-table tr:hover {
        background-color: #fcfcfc; /* Subtle hover effect */
    }

    /* Status Badges */
    .badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .badge-success { background: #e6f9ed; color: #28a745; }
    .badge-pending { background: #fff8e1; color: #ffa000; }
    
    /* Action Buttons */
    .action-btn {
        text-decoration: none;
        color: #003366;
        border: 1px solid #003366;
        padding: 5px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-block;
        margin-right: 5px;
    }
    .action-btn:hover {
        background: #003366;
        color: #fff;
    }
    .action-btn.delete {
        border-color: #dc3545;
        color: #dc3545;
    }
    .action-btn.delete:hover {
        background: #dc3545;
        color: #fff;
    }
</style>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" type="text/css" href="rcss//index.css">

<?php include_once("include/left_content.php"); ?>

<div class="content-area">
    
    <div class="transaction-card">
        <div class="card-header">
            <h2 class="page-title">Transaction History</h2>
            
            <div class="filter-group">
                <input type="text" id="search" class="input-styled" placeholder="Transaction ID" onkeyup="filter_data()">
                <input type="text" id="find" class="input-styled" placeholder="Customer Name" onkeyup="filter_data()">
                
                <div class="datecolumns">
                    <label class="showlabel">Start Date</label>
                    <label class="showlabel">End Date</label>
                    <input type="date" id="date1" class="input-styled datepicker" placeholder="Start Date" autocomplete="off">
                    <input type="date" id="date2" class="input-styled datepicker" placeholder="End Date" autocomplete="off">
                </div>
                <button onclick="filter_data()" class="btn-search">Filter</button>
                <button onclick="printLedger()" class="btn-search" id="printledger" style="background-color: #28a745;">Print Ledger</button>
                <button onclick="printAllBills()" class="btn-search" style="background-color: #0ea5e9;">Print Bills</button>
            </div>
        </div>

        <div id="output" class="table-responsive">
            </div>
    </div>

</div>

<script src="js/jquery.min.js"></script>
<script src="js/jquery-ui.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<script>
    $(document).ready(function() {
        // Initialize Datepickers
        $("#date1").datepicker({
            dateFormat: 'yy-mm-dd',
            changeMonth: true,
            changeYear: true,
            maxDate: 0,
            onClose: function(selectedDate) {
                $("#date2").datepicker("option", "minDate", selectedDate);
            }
        });

        $("#date2").datepicker({
            dateFormat: 'yy-mm-dd',
            changeMonth: true,
            changeYear: true,
            maxDate: 0,
            onClose: function(selectedDate) {
                $("#date1").datepicker("option", "maxDate", selectedDate);
            }
        });
        
        // --- NEW CODE: LOAD SAVED FILTERS WHEN PAGE OPENS ---
        if(sessionStorage.getItem('bbm_search')) $('#search').val(sessionStorage.getItem('bbm_search'));
        if(sessionStorage.getItem('bbm_find')) $('#find').val(sessionStorage.getItem('bbm_find'));
        if(sessionStorage.getItem('bbm_date1')) $('#date1').val(sessionStorage.getItem('bbm_date1'));
        if(sessionStorage.getItem('bbm_date2')) $('#date2').val(sessionStorage.getItem('bbm_date2'));
        // ----------------------------------------------------

        // Load initial data
        filter_data();
    });

    function filter_data() {
        var search = $('#search').val();
        var find = $('#find').val(); 
        var date1 = $('#date1').val();
        var date2 = $('#date2').val();

        // --- NEW CODE: SAVE FILTERS EVERY TIME YOU TYPE OR SEARCH ---
        sessionStorage.setItem('bbm_search', search);
        sessionStorage.setItem('bbm_find', find);
        sessionStorage.setItem('bbm_date1', date1);
        sessionStorage.setItem('bbm_date2', date2);
        // ------------------------------------------------------------
        
        if ((date1 !== "" && date2 === "") || (date1 === "" && date2 !== "")) {
            alert("Please select both 'Start Date' and 'End Date'");
            return; 
        }

        // Helper to get Today's date (Local Time) with time reset to 00:00:00
        var today = new Date();
        today.setHours(0,0,0,0);

        // --- VALIDATION 1: Check if "To Date" is in the future ---
        if (date2) {
            var parts = date2.split('-');
            var d2 = new Date(parts[0], parts[1] - 1, parts[2]); 
            
            // Note: I noticed `d1` was used here but not defined until Validation 2 in your original code.
            // Let's safely check just d2 against today here.
            if (d2 > today) {
                alert("Error: 'Date' cannot be greater than today's date.");
                return; 
            }
        }

        // --- VALIDATION 2: Check if "From Date" is later than "To Date" ---
        if (date1 && date2) {
            var p1 = date1.split('-');
            var d1 = new Date(p1[0], p1[1] - 1, p1[2]);
            
            var p2 = date2.split('-');
            var d2_check = new Date(p2[0], p2[1] - 1, p2[2]);

            if (d1 > d2_check) {
                alert("Error: 'End Date' cannot be Earlier than 'Start Date'");
                return; 
            }
        }

        // --- EXECUTE SINGLE AJAX REQUEST ---
        $.ajax({
            url: "transtable.php",
            type: "GET",
            data: { 
                search: search, 
                find: find,      
                date1: date1, 
                date2: date2 
            },
            success: function(data) {
                $('#output').html(data);
            }
        });
    }
    
    function printLedger() {
        // 1. Get current values from input boxes
        var search = $('#search').val();
        var find = $('#find').val();
        var date1 = $('#date1').val();
        var date2 = $('#date2').val();

        // 2. Open the printable page with these filters
        var url = "ledger_print.php?search=" + encodeURIComponent(search) + 
                "&find=" + encodeURIComponent(find) + 
                "&date1=" + encodeURIComponent(date1) + 
                "&date2=" + encodeURIComponent(date2);
                
        window.open(url, '_blank'); // Opens in new tab
    }

    function printAllBills() {
        // 1. Get current filter values
        var search = $('#search').val();
        var find = $('#find').val();
        var date1 = $('#date1').val();
        var date2 = $('#date2').val();

        // 2. Open the new print page with these filters
        var url = "print_all_bills.php?search=" + encodeURIComponent(search) + 
                "&find=" + encodeURIComponent(find) + 
                "&date1=" + encodeURIComponent(date1) + 
                "&date2=" + encodeURIComponent(date2);
                
        window.open(url, '_blank'); // Opens in a new tab
    }
</script>

</div> </body> </html>