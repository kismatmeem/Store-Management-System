<?php
   require('connection.php');
   
     
$sql1 = "SELECT *from product";
$query1 = $conn->query($sql1);
$data_list = array();
while($data1 = mysqli_fetch_assoc($query1)){
		  $product_id = $data1['product_id'];
		  $product_name = $data1['product_name'];
		  $data_list[$product_id]=$product_name;
     }


    session_start();
	$user_first_name = $_SESSION['user_first_name'];
	$user_last_name = $_SESSION['user_last_name'];
	
	if(!empty($user_first_name) && !empty($user_last_name)){
		
	
?>

<! DOCTYPE html>

<html>
  <head>
      <title> List of Stored Product</title>
	  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	 
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
	    <style>
             body {
			  background-color:#d6dbdf;
		  }
	      .container{
			  background-color:#d6eaf8;
		  }
	     .container-fluid {
          background-color:#d6eaf8; 
         }
		 
		 
		</style> 
  
  </head>
      <body>
  
           <div class="container bg-light">
		              <div class="container-fluid border-bottom border-secondary"> <!-----topbar started here ------>
			               <?php include('topbar.php'); ?>
				      </div> <!-----topbar ended---->
		     <div class="container-fluid">
			      <div class="row">
				       <div class="col-sm-3 bg-light p-0 m-0">    <!------left starts here------->
					     <?php include('leftbar.php'); ?>
					   </div>                     <!--------left ends here--------->
					     <div class="col-sm-9 border-start border-info">     <!-----right starts here-------->
						   <div class="container p-4 m-4">
						       
							            <?php
	  $sql = "select * from store_product";
	  $query = $conn->query($sql);
	  echo "<table class='table table-light table-striped table-hover'> <tr> <th> product Name </th><th>Quentity </th><th>Entry Date</th> <th> action </th></tr>";
	  
	  
	  while($data = mysqli_fetch_assoc($query)){
		  $store_product_id = $data['store_product_id'];
		  $store_product_name = $data['store_product_name'];
		  $store_product_quentity = $data['store_product_quentity'];
		  $store_product_entry_date = $data['store_product_entry_date'];
		  
		  echo "<tr>
		  <td>$data_list[$store_product_name]</td>
		  <td>$store_product_quentity</td>
		  <td>$store_product_entry_date</td>
		  <td>
		  <a href = 'edit_store_product.php?id=$store_product_id'  class='btn btn-info'>
		  Edit 
		  </a>
		  </td>
		  </tr>";
	  }
	  echo"</table>";
	  
	  ?>

	                                       
       
						 
						
					      </div>    <!----end of container---> 
						 </div>     <!--------right ends here--->
				  </div>            <!--------row ends here-------->
			</div>
			
			<div class="container-fluid border-top border-secondary">
			    <p class="text-center p-2"> Thanks For Using Our System!!</p>
			</div>
		 
		 
		 </div>  <!-----container ended here ------>
  
     
  </body>
  </html>
  
  <?php
	}else {
		header('location:login.php');
	}
	?>