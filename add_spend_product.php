<?php
    require('connection.php');
	     require('my_function.php');	 
	 session_start();
	$user_first_name = $_SESSION['user_first_name'];
	$user_last_name = $_SESSION['user_last_name'];
	
	if(!empty($user_first_name) && !empty($user_last_name)){
		
	
	
	
?>


<! DOCTYPE html>

<html>
  <head>
      <title>Spend Product </title>
	  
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
		    <div class="container-fluid border-bottom border-secondary">			<!-----topbar started here ------>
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
	   if(isset($_GET['spend_product_name'])){
		$spend_product_name = $_GET['spend_product_name'];
		$spend_product_quentity = $_GET['spend_product_quentity'];
		$spend_product_entry_date = $_GET['spend_product_entry_date'];
		
		
		$sql = "INSERT INTO spend_product(spend_product_name,spend_product_quentity,spend_product_entry_date)
		VALUES('$spend_product_name','$spend_product_quentity','$spend_product_entry_date')";
		if($conn->query($sql)==TRUE){
			echo'data inserted!';
		}else{
			echo'data not inseerted!';
		}
		 }
	   
	   ?>
	   
	   <?php
	      
		 
	   
	   
	   ?>
       <form action="<?php $_SERVER['PHP_SELF'];?>" method="GET">
	   
	     
	      Product: <br>
		  <select name = "spend_product_name">
		  <?php
		     data_list('product','product_id','product_name');
		  ?>
		   </select><br><br>
		   
	      Product Quentity: <br>
	   <input type="text" name = "spend_product_quentity"><br><br>
	     
	   
	   Spend Entry Date:<br>
	   <input type="date" name = "spend_product_entry_date"><br><br>
	    <input type="submit" value = "submit">
	   </form>

						 
						
						  </div>    <!----end of container---> 
						 </div>                    <!--------right ends here--------->
				  </div>                          <!--------row ends here--------->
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