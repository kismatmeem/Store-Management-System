
 <?php
require('connection.php');
$sql3 = "select * from product";
$query3 = $conn->query($sql3);
$data_list = array();
while ($data3 = mysqli_fetch_assoc($query3)) {
    $product_id = $data3['product_id'];
    $product_name = $data3['product_name'];
    $data_list[$product_id] = $product_name;
}
?>
 
 <!DOCTYPE html>
<html>
<head>
    <title>Report</title>
    <style>
         

		 
		 
        .container {
            display: flex;
            justify-content: space-between;
            padding: 20px;
            background-color: #b3ff66;
        }

        /* Report content on the left side */
        .report-section {
            width: 50%;
            background-color: #e6ffcc;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0px 0px 8px rgba(0, 0, 0, 0.1);
        }

        /* Image on the right side */
        .image-section {
            width: 50%;
            text-align: center;
        }

        .image-section img {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: 0px 0px 8px rgba(0, 0, 0, 0.1);
        }

        /* Table styling */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        h1, h2, h3 {
            color: 	#000000;
            margin-bottom: 10px;
        }
		.report-section h1{
			color:#000000;
		} 
		body {
			  background-color:#d6dbdf;
		  }
		  h7 {
    display: block;
    text-align: center;
    font-size: 1.5em; /* Optional: increase font size if desired */
    margin-top: 20px;
	padding-50px;
}

    .label-text {
    font-size: 1.6em; 
    font-weight: bold;
}


   .print-button {
    font-size: 1.1em;
    padding: 10px 20px; 
    margin-top: 20px;
    cursor: pointer;
    background-color: #4CAF50; 
    color: white; 
    border: none;
    border-radius: 5px; 
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.print-button:hover {
    background-color: #45a049; 
    transform: scale(1.05); 
}
		  
    </style>
    <script>
        function printReport() {
            window.print(); 
        }
    </script>
</head>
<body>

       
  
       <h7> STORE MANAGEMENT SYSTEM </h7>
    <div class="container padding-60px">
        <!-- Left Side: Report Section -->
        <div class="report-section">
            <h1>Product Report</h1>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="GET">
                 <span class="label-text">Select Product Name:</span>
                <select name="product_name">
                    <?php
                    $sql = "select * from product";
                    $query = $conn->query($sql);
                    while ($data = mysqli_fetch_assoc($query)) {
                        $product_id = $data['product_id'];
                        $product_name = $data['product_name'];
                        ?>
                        <option value="<?php echo "$product_id" ?>"> <?php echo $product_name ?></option>
                    <?php } ?>
                </select>
                <input type="submit" value="Generate Report">
            </form>

            <?php
            if (isset($_GET['product_name'])) {
                $product_name = $_GET['product_name'];

                echo "<h2>Product Name: " . $data_list[$product_name] . "</h2>";

                $sql1 = "select * from store_product where store_product_name = $product_name";
                $query1 = $conn->query($sql1);

                $total_store_quantity = 0;

                echo "<div class='product-table'>
                        <h2>Store Products</h2>
                        <table>
                            <tr><th>Store Date</th><th>Store Amount</th></tr>";

                while ($data1 = mysqli_fetch_assoc($query1)) {
                    $store_product_quentity = $data1['store_product_quentity'];
                    $store_product_entry_date = $data1['store_product_entry_date'];
                    $total_store_quantity += $store_product_quentity;

                    echo "<tr>
                            <td>$store_product_entry_date</td>
                            <td>$store_product_quentity</td>
                          </tr>";
                }

                echo "</table>
                      <h3>Total Store Amount: $total_store_quantity</h3>
                      </div>";

                $sql4 = "select * from spend_product where spend_product_name = $product_name";
                $query4 = $conn->query($sql4);

                $total_spend_quantity = 0;

                echo "<div class='product-table'>
                        <h2>Spend Products</h2>
                        <table>
                            <tr><th>Spend Date</th><th>Spend Amount</th></tr>";

                while ($data4 = mysqli_fetch_assoc($query4)) {
                    $spend_product_quentity = $data4['spend_product_quentity'];
                    $spend_product_entry_date = $data4['spend_product_entry_date'];
                    $total_spend_quantity += $spend_product_quentity;

                    echo "<tr>
                            <td>$spend_product_entry_date</td>
                            <td>$spend_product_quentity</td>
                          </tr>";
                }

                echo "</table>
                      <h3>Total Spend Amount: $total_spend_quantity</h3>
                      </div>";

                $suspense = $total_store_quantity - $total_spend_quantity;
                echo "<h3>Suspens: $suspense</h3>";
            }
            ?>
           <button onclick="printReport()" class="print-button">Print</button>
        </div>

        <!-- Right Side: Image Section -->
        <div class="image-section">
            <img src="images/printer.png">
        </div>
    </div>
  
</body>
</html>


