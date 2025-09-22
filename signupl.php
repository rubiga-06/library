<?php
$registered=0;
$userexists=0;
if($_SERVER['REQUEST_METHOD']=='POST'){
    include 'server.php';
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirmpassword=$_POST['confirmpassword'];
    $sql="SELECT * FROM sign WHERE name='$name' ";
    $result=mysqli_query($conn,$sql);
    if($result){
        $num=mysqli_num_rows($result);
        if($num>0){
            $userexists=1;
        }
        else{
            $sql="INSERT INTO sign(name,email,password,confirmpassword)VALUES('$name','$email','$password','$confirmpassword')";
            $result=mysqli_query($conn,$sql);
            if($result){
                $registered=1;
            }
            else{
                die(mysqli_error($conn));
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        function formValidation(){
            let x = document.forms["form1"]["name"].value;
            let y = document.forms["form1"]["password"].value;
            if(x==""||y==""){
                alert("Email and password must be filled out");
                return false;
            }
        }
    </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background: #f4f7fa;
      font-family: Arial, sans-serif;
    }
    .signup-container {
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

  <div class="signup-container">
    <h2>Sign Up</h2>
    <form action="signupl.php" method="POST" id="form2" name="form1" onsubmit="return formValidation()">
      <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control" name="name" placeholder="Enter your name" >
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" name="email" placeholder="Enter your email" >
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" placeholder="Enter password">
      </div>
      <div class="mb-3">
        <label for="confirm-password" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" name="confirmpassword" placeholder="Confirm password" >
      </div>
      <button type="submit" class="btn btn-primary w-100">Sign Up</button>
      <?php
        if($userexists){
            echo"User Already Exists...";
        }
        if($registered){
            echo"Registered Successfully...";
        }
        ?>
    </form>
    <p class="text-center mt-3">Already have an account? <a href="login.html">Log In</a></p>
  </div>

</body>
</html>
