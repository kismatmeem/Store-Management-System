
<html>
  <head>
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>Search</title>
	
	
	
    <style>
      
      body, html {
        height: 100%;
        margin: 0;
        font-family: Arial, sans-serif;
      }

      body {
        background-image: url('images/search.png'); 
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
      }

      
      h1 {
        font-family: "Great Vibes", cursive;
        font-weight: 400;
        font-style: normal;
		text-align: center;
        margin-top: 50px;
        color: white;
        font-size: 40px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); 

      }

     
      .content-wrapper {
        display: flex;
        justify-content: space-around;
        align-items: flex-start;
        margin-top: 100px;
        padding: 0 5%;
      }

     
      .left-box {
    width: 45%;
    background: transparent; 
    padding: 20px;
    border-radius: 10px;
    color: white; 
}

     
      .right-box {
        width: 25%;
        background: rgba(255, 255, 255, 0.8); 
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.3); 
      }

     
      

     input[type="text"] {
  width: 95%; /* Adjusted width for a larger input box */
  padding: 10px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 5px;
      color: #333;
   
         
}    

	  .left-box p {
      font-size: 40px; 
      line-height: 1.5; 
}


     
    </style>
  </head>
  <body>
    <h1>Welcome to Our Store Management System </h1>

    <div class="content-wrapper">
      <div class="left-box">
        
         <p>Store Management System <br>Stay organized, boost efficiency,<br> Grow your business with ease!</p>
      </div>

      <div class="right-box">
	            
				<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="GET">
    Search Here <input type="text" name="search_text">
    <input type="submit" value="search">
</form>

<?php
require('connection.php');

if (isset($_GET['search_text']) && !empty(trim($_GET['search_text']))) {
    // Get the search text and convert it to lowercase
    $search_text = strtolower(trim($_GET['search_text']));
    
    // Split the search text into individual words
    $words = explode(' ', $search_text);
    
    // Create the SQL query with placeholders
    $sql = "SELECT * FROM product WHERE ";
    $conditions = [];
    $params = [];

    foreach ($words as $word) {
        $conditions[] = "LOWER(product_name) LIKE ?";
        $params[] = '%' . $word . '%';
    }

    $sql .= implode(' AND ', $conditions);

    // Prepare and execute the statement
    $stmt = $conn->prepare($sql);
    
    // Dynamically bind parameters
    $types = str_repeat('s', count($params)); // Create a string of 's' for each parameter
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $query = $stmt->get_result();

    if ($query->num_rows > 0) {
        echo "<table border=1>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Product Code</th>
                </tr>";
        
        while ($data = $query->fetch_assoc()) {
            $product_id = htmlspecialchars($data['product_id']);
            $product_name = htmlspecialchars($data['product_name']);
            $product_code = htmlspecialchars($data['product_code']);
            echo "<tr>
                    <td>$product_id</td>
                    <td>$product_name</td>
                    <td>$product_code</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No products found.";
    }

    $stmt->close();
}
$conn->close();
?>

	         

      </div>
    </div>
	
	
	
	 
  </body>
</html>