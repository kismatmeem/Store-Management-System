<?php
    session_start();
	$user_first_name = $_SESSION['user_first_name'];
	$user_last_name = $_SESSION['user_last_name'];
	
	if(!empty($user_first_name) && !empty($user_last_name)){
		
	
	
?>

<! DOCTYPE html>

<html>-
  <head>
      <title> Store Management System|SMS </title>
	 
	 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
       
	   
	   <style>
             body {
			  background-color:#d6dbdf;
		  }
	      .container{
			  background-color:#1a5276;
		  }
	     .container-fluid {
          background-color:#d6eaf8; 
         }
		 
		
	   
	   </style>
	   
  </head>
  <body>
         <div class="container">
		    <div class="container-fluid border-bottom border-secondary">			<!-----topbar started here ------>
			          <?php include('topbar.php'); ?>
				</div> <!-----topbar ended---->
		    <div class="container-fluid">
			      <div class="row">
				      <div class="col-sm-3 p-0 m-0" style="background-color:#d4e6f1">    <!------left starts here------->
					     <?php include('leftbar.php'); ?>
					   </div>                     <!--------left ends here--------->
					    <div class="col-sm-9 border-start border-info">     <!-----right starts here-------->
						    <div class="row p-4">
							    <div class="col-sm-3">
					    <a href="add_category.php"><i class="fa-solid fa-folder-plus fa-5x text-info"></i></a>
								   <p>Add Category</p>
								  </div>
								<div class="col-sm-3">
						<a href="list_of_category.php"><i class="fa-regular fa-folder-open fa-5x text-info"></i></a>
								<p>Category List</p>
								</div>
								<div class="col-sm-3">
								 <a href="add_product.php"><i class="fa-solid fa-cart-plus fa-5x text-info"></i></a>
								<p>Add Product</p>
								</div>
								<div class="col-sm-3">
								  <a href="list_of_product.php"><i class="fa-solid fa-list fa-5x text-info"></i></a>
								<p>Product List</p>
								   </div>
							</div>
							 <hr/>
							
							 <div class="row p-4">
							    <div class="col-sm-3">
					    <a href="add_store_product.php"><i class="fa-solid fa-box-open fa-5x text-info"></i></a>
								   <p>Store Product</p>
								  </div>
								<div class="col-sm-3">
						<a href="list_of_entry_product.php"><i class="fa-solid fa-boxes-stacked fa-5x text-info"></i></a>
								<p>Store Product List</p>
								</div>
								<div class="col-sm-3">
								 <a href="add_spend_product.php"><i class="fa-solid fa-trash-can-arrow-up fa-5x text-info"></i></a>
								<p>Spend Product</p>
								</div>
								<div class="col-sm-3">
								  <a href="list_of_spend_product.php"><i class="fa-solid fa-boxes-packing fa-5x text-info"></i></a>
								<p>Spend Product List</p>
								   </div>
							</div>
							
							<hr/>
							 
							 <div class="row p-4">
							    <div class="col-sm-3">
					    <a href="add_users.php"><i class="fa-solid fa-user-plus fa-5x text-info"></i></a>
								   <p>Add Users</p>
								  </div>
								<div class="col-sm-3">
						<a href="list_of_users.php"><i class="fa-solid fa-users fa-5x text-info"></i></a>
								<p>User List</p>
								</div>
								<div class="col-sm-3">
								 
								</div>
								<div class="col-sm-3">
								  
								   </div>
							</div>
							
							<hr/>
							 
							 <div class="row p-4">
							    <div class="col-sm-3">
					     <a href="report.php"><i class="fa-solid fa-file-pen fa-5x text-info"></i></a>
								   <p>Report</p>
								  </div>
								<div class="col-sm-3">
						 <a href="search.php"> <i class="fa-solid fa-magnifying-glass fa-5x text-info"></i></a>
						        <p>Search</p>
								</div>
								<div class="col-sm-3">
								 
								</div>
								<div class="col-sm-3">
								  
								   </div>
							</div>
							
						
							
						</div>                    <!--------right ends here--------->
				  </div>                          <!--------row ends here--------->
			</div>
			<div class="container-fluid border-top" style="border-color: #ff5733;">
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
