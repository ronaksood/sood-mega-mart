<html>

    <head>
    <title>
        Login
    </title>
     <link rel="stylesheet" href="login.css">
        <link href="https://fonts.googleapis.com/css?family=Arvo" rel="stylesheet">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
</head>
    <body>
    <header>
             <div class="topnav">
                 <a class="active" href="index.html">Home</a>
                    <div class="dropdown">
                        <button class="dropbtn">Categories
                        <i class="fa fa-caret-down" ></i> 
                        </button>
                        <div class="dropdown-content">
                            <a href="index.html#fruits">Fruits</a>
                            <a href="index.html#veg">Vegetables</a>
                            <a href="index.html#fash">Household Items</a>
                    </div>
                 </div>
                  <a href="#contact">Log In</a>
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
                <h1><b>Login</b></h1>
                <form class="log" action="backend/auth/login.php" method="POST" id="loginForm">
                    <input type="email" name="email" placeholder="Your Email-ID" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" class="btn1">Login</button>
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
               
       </div>
    
    </body>
</html>