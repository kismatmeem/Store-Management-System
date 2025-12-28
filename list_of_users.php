<?php
   require('connection.php');
    session_start();
	$user_first_name = $_SESSION['user_first_name'];
	$user_last_name = $_SESSION['user_last_name'];
	
	if(!empty($user_first_name) && !empty($user_last_name)){
		
?>

<! DOCTYPE html>

<html>
  <head>
      <title> List of Users</title>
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
						   <div class="container p-2 m-2">
						       
							     <?php
	   $sql = "SELECT * FROM users";
	   $query = $conn->query($sql);
	   echo "<table class='table table-light table-striped table-hover'><tr><th>First Name</th><th>Last Name</th><th>E-Mail</th><th>Action</th></tr>";
	   while($data=mysqli_fetch_assoc($query)){
	   $user_id= $data['user_id'];
	   $user_first_name= $data['user_first_name'];
	   $user_last_name= $data['user_last_name'];
	   $user_email= $data['user_email'];
	   
	    echo"<tr>
	   <td>$user_first_name</td>
	   <td>$user_last_name</td>
	   <td>$user_email</td>
	   <td><a href ='edit_users.php?id=$user_id' class='btn btn-info'>Edit</a></td>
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