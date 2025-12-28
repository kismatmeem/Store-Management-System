<?php
   require('connection.php');
    session_start();
	$user_first_name = $_SESSION['user_first_name'];
	$user_last_name = $_SESSION['user_last_name'];
	
	if(!empty($user_first_name) && !empty($user_last_name)){
		
?>

<html>
  <head>
      <title> Edit Category</title>
	  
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
	   
	  if(isset($_GET['id']))
	  {
		  $getid=$_GET['id'];
		  $sql="SELECT * FROM category WHERE category_id =$getid";
		  $query =$conn->query($sql);
		  $data = mysqli_fetch_assoc($query);
		  
		  $category_id = $data['category_id'];
		  $category_name = $data['category_name'];
		  $category_entrydate = $data['category_entrydate'];
	  }
		  if(isset($_GET['category_name'])){
		  $new_category_name=$_GET['category_name'];
		  $new_category_entrydate=$_GET['category_entrydate'];
		  $new_category_id=$_GET['category_id'];
		  
		  $sql1 = "UPDATE category SET 
		           category_name = '$new_category_name',
				   category_entrydate='$new_category_entrydate' WHERE category_id =$new_category_id";
				   
				   if($conn->query($sql1)== TRUE){
					   echo 'update successfully';
				   }else{
					   echo'not updated';
				   }
		 
		  }
	  
	   
	   ?>
       <form action="edit_category.php" method="GET">
	   Category : <br>
	   <input type="text" name = "category_name" value="<?php echo $category_name?>"><br><br>
	   Category Entry Date:<br>
	   <input type="date" name = "category_entrydate" value="<?php echo $category_entrydate?>"<br><br>
	    <input type="text" name = "category_id" value="<?php echo $category_id?>" hidden><br><br>
	    <input type="submit" value = "Update">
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
