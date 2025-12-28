<?php
    require('connection.php');
	session_start();
?>

<!DOCTYPE html>
<html>
  <head>
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>Login</title>
	
	
	
    <style>
      
      body, html {
        height: 100%;
        margin: 0;
        font-family: Arial, sans-serif;
      }

      body {
        background-image: url('images/pp.png'); 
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

     
      input[type="email"], input[type="password"] {
        width: 95%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
      }

     
      input[type="submit"] {
        width: 90%;
        padding: 10px;
        background-color: #FFA500;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
      }

      input[type="submit"]:hover {
        background-color: #FF7F50;
      }
	  
	  left-box p {
      font-size: 50px; 
      line-height: 1.5; 
}
    </style>
  </head>
  <body>
    <h1>Welcome to Our Store Management System </h1>

    <div class="content-wrapper">
      <div class="left-box">
        <h2>Hello!</h2>
         <p id="dynamicText">Welcome to our Store Management System!</p>
      </div>

      <div class="right-box">
	  
	         <?php
         if(isset($_POST['user_email'])){
            $user_email    = $_POST['user_email'];
            $user_password = $_POST['user_password'];
            
            // Check if user email exists
            $email_check = "SELECT * FROM users WHERE user_email='$user_email'";
            $query_email = $conn->query($email_check);

            if(mysqli_num_rows($query_email) > 0) {
                // Email found, now check the password
                $sql = "SELECT * FROM users WHERE user_email='$user_email' AND user_password='$user_password'";
                $query = $conn->query($sql);
                
                if(mysqli_num_rows($query) > 0) {
                    $data = mysqli_fetch_array($query);
                    $user_first_name  = $data['user_first_name'];
                    $user_last_name   = $data['user_last_name'];
                    
                    $_SESSION['user_first_name'] = $user_first_name;
                    $_SESSION['user_last_name'] = $user_last_name;	 
                    
                    header('location:index.php');
                } else {
                    // Password is incorrect
                    echo 'Incorrect password. Please Try Again ';
                }
            } else {
                // Email is incorrect
                echo 'User Not Found! Please Try Again';
            }
         }
         ?> 
        
          <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
	   
	   user email:<br>
	   <input type="email" name = "user_email"><br><br>
	   user password:<br>
	   <input type="password" name = "user_password"><br><br>
	    <input type="submit" value = "Login">
	   </form>

      </div>
    </div>
	
	
	
	 <script>
           <!---array of paragraph---->
      const messages = [
        "Welcome to our Store Management System – your all-in-one solution for managing inventory, tracking sales, and simplifying daily operations.",
        "Stay organized, boost efficiency, and grow your business with ease!",
        "Experience seamless inventory management and efficient daily operations!"
      ];

      <!----Select the paragraph element--->
      const dynamicTextElement = document.getElementById("dynamicText");

      <!---start loop--->
      let messageIndex = 0;

      <!-----Function to change message-->
      function changeMessage() {
        <!----Update the text content---->
        dynamicTextElement.textContent = messages[messageIndex];
        
        // Move to the next message, loop back to the start if needed
        messageIndex = (messageIndex + 1) % messages.length;
      }
      setInterval(changeMessage, 3000);   <!---gap between messages 3 sec---->
	  
    </script>
  </body>
</html>