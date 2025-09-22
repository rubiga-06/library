<?php
$logged=0;
$invalid=0;
if($_SERVER['REQUEST_METHOD']=='POST'){
    include 'server.php';
    $email=$_POST['email'];
    $password=$_POST['password'];
    $sql="SELECT * FROM sign WHERE email='$email' AND password='$password'";
    $result=mysqli_query($conn,$sql);
    if($result){
        $num=mysqli_num_rows($result);
    if($num>0){
        $logged=1;
    }
    else{
        $invalid=1;
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        function formValidation(){
            let x = document.forms["form3"]["email"].value;
            let y = document.forms["form3"]["password"].value;
            if(x==""||y==""){
                alert("Email and password must be filled out");
                return false;
            }
        }
        </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background: #f4f7fa;
      font-family: Arial, sans-serif;
    }
    .login-container {
      max-width: 400px;
      margin: 60px auto;
      padding: 30px;
      background: white;
      border-radius: 10px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #004080;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h2>Login</h2>
    <form action="loginl.php" method="POST" id="form3" name="form4" onsubmit="return formValidation()">
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" name="email" placeholder="Enter your email" >
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" placeholder="Enter password" >
      </div>
      <button type="submit" class="btn btn-success w-100">Login</button>
      <?php
if($invalid)
{
    echo"Error : Invalid Credentials.";
}
else{
    echo"Logged in successfully.";
}
?>
    </form>
    <p class="text-center mt-3">Don’t have an account? <a href="signup.html">Sign Up</a></p>
  </div>

</body>
</html>
