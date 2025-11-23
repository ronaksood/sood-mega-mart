<html>
    <head>
    <title>
    SignUp
    </title>
        <link rel="stylesheet" href="signup.css">
        <link href="https://fonts.googleapis.com/css?family=Arvo" rel="stylesheet">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
</head>
  <body>
       <header>
             <div class="topnav">
                 <a class="active" href="index.php">Home</a>
                    <div class="dropdown">
                        <button class="dropbtn">Categories
                        <i class="fa fa-caret-down" ></i> 
                        </button>
                        <div class="dropdown-content">
                            <a href="index.php#fruits">Fruits</a>
                            <a href="index.php#veg">Vegetables</a>
                            <a href="index.php#fash">Household Items</a>
                    </div>
                 </div>
                  <a href="Login.php">Log In</a>
                 <a href="signup.php">Sign Up</a>
                    <form class="example" action="action_page.php">
                        <input type="text" placeholder="Search..">
                        <button type="submit" class="btn"><i class="fa fa-search"></i></button>
                        <button type="submit" class="btn-1"><i class="fa fa-shopping-cart"></i></button>
                    </form>
             </div>
      </header>
      
            <div class="sec">
                 <img src="Images/user-icon-1.jpg">
                <h1><b>Sign Up</b></h1>
                <form class="sign" action="backend/auth/signup.php" method="POST" id="signupForm">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <input type="tel" name="phone" placeholder="Phone Number" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                    <button type="submit" class="btn1">Sign Up</button>
                </form>
                
                <script>
                // Display error messages if they exist
                document.addEventListener('DOMContentLoaded', function() {
                    const urlParams = new URLSearchParams(window.location.search);
                    if (urlParams.has('error')) {
                        alert(urlParams.get('error'));
                    }
                });
                </script>
                
                <hr>
                <p class="or">OR</p>
                <p class="log"><b>Login with</b></p>
                <a href="#" class="fa fa-facebook"></a>         
                <a href="#" class="fa fa-google"></a>  
                <a href="#" class="fa fa-instagram "></a>
       </div>
    </body>

</html>