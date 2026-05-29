<?php 
if(isset($_SESSION['username'])){
    echo "<div class='sidebar'>
            <ul>
                <li><a href='index.php'>Search Transactions</a></li>
                <li><a href='transaction.php'>+ Transaction</a></li>
                <li><a href='add_customer.php'>+ Customer</a></li>";
    echo "</ul></div>";
} 
?>