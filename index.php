<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<style>
.header {
  padding:10px;
  text-align: center;
  color:rgb(234, 230, 230);
  background-image:url("images.jpeg");
}
.topnav {
  overflow: hidden;
  background-color: #333;
}
.topnav a {
  float: left;
  color: #f2f2f2;
  padding: 14px 16px;
  text-decoration: none;
}
.topnav a:hover {
  background-color: #ddd;
  color:black;
}
.img {
  background-color: #c9bbd0;
  padding: 20px;
}
.card {
  padding: 20px;
  margin-top: 20px;
}
.footer {
  padding: 20px;
  text-align: center;
  background: #ddd;
  margin-top: 20px;
}
</style>
</head>
<body>
<div class="container-fluid">
<div class="header">
  <centre>
  <h1 style="border-style: solid;background-color: dimgrey;">BOOK SPHERE
    <br> A gateway to wisdom and knowledge.</h1></centre>
  </h1>
</div>
<div class="topnav">
  <a href="index.php">HOME</a>
  <a href="about.php">ABOUT US</a>
  <a href="book.php">BOOK COLLECTION</a>
  <a href="signup.php" style="float:right">SIGN UP</a>
  <a href="login.php" style="float:right">LOG IN</a>
</div>
<div class="row" >
    <div class="card" style="background-color: rgb(232, 207, 172);">
      <h2>EXPLORE HERE</h2>
       <p style="font-size: 20px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;">Beyond the shelves, you'll find quiet reading spaces, 
interactive learning tools, and a passionate team ready to help
you navigate information.Come visit and experience what makes 
our library special.</p>
      <p style="font-size: 20px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;">Books, journals, digital archives—whatever your interests, our library offers the resources to 
        expand your horizons. Step inside and embark on a journey of discovery.</p>
      <div id="customCarousel" class="carousel slide" data-ride="carousel" style="width: 100%; max-width: 800px; margin: auto;">
  <ol class="carousel-indicators">
    <li data-target="#customCarousel" data-slide-to="0" class="active"></li>
    <li data-target="#customCarousel" data-slide-to="1"></li>
  </ol>
   <div class="img" style="width:100%">
  <div class="carousel-inner">
    <div class="item active">
      <img src="photo.jpeg" alt="Image 1" style="width:100%; height: 300px; object-fit: cover;">
    </div>
    <div class="item">
      <img src="pngtree-kids.jpg" alt="Image 2" style="width:100%; height: 300px; object-fit: cover;">
    </div>
    <div class="item">
      <img src="61897a35583a9b51db01.jpg" alt="Image 2" style="width:100%; height: 300px; object-fit: cover;">
    </div>
  </div>
  <a class="left carousel-control" href="#customCarousel" data-slide="prev">
    <span class="glyphicon glyphicon-chevron-left"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="right carousel-control" href="#customCarousel" data-slide="next">
    <span class="glyphicon glyphicon-chevron-right"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
</div>
       <h2>WELCOME TO OUR LIBRARY</h2>
      <p style="font-size: 20px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;">Discover a world of knowledge, imagination, and endless possibilities. Whether you're searching for classic 
        literature, research resources, or a cozy place to read, our library is here to inspire and empower you.</p>
      <p style="font-size: 20px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;">From timeless novels to cutting-edge technology, our collection is designed to fuel 
        your curiosity. Join us for book clubs, workshops, and special events—where learning and community come together.</p>
      <p  style="font-size: 20px;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;">Libraries are more than just books—they're places to connect, learn, and grow together. Whether you're attending an author talk, 
        joining a book club, or finding inspiration in quiet reading spaces, our library is designed for you.</p>
    </div>
  </div>
</div>
<div class="footer">
  <div class="container">
        <div class="passage">
          <h2>Contact Us</h2>
          <p>Email: booksphere@gmail.com</p>
          <p>Phone: 9984745678</p>
          <p>Fax: +1 (0) 7589349890</p>
          <p>R.S. PURAM,Coimbatore,Tamil Nadu.</p>
        </div>
      </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>