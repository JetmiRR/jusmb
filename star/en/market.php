<?php include_once("../admin/_properties.php"); ?>
<?php include_once("includes/functions.php"); ?>
<?php 
include("includes/header.php");
?>
<div class="container sodrzina"> 
  
  <!-- Page Heading/Breadcrumbs -->
  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">TC Saraj and Market Saraj</h1>
    </div>
  </div>
  <!-- /.row --> 
  
  <!-- Content Row -->
  <div class="row"> 
    
    <!-- Blog Post Content Column -->
    <div class="col-lg-8">
      <!-- Blog Post -->
      <!-- Post Content -->
      <div id="myCarousel" class="carousel slide" data-ride="carousel">
        <!-- Indicators -->
        <ol class="carousel-indicators">
          <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
          <li data-target="#myCarousel" data-slide-to="1"></li>
          <li data-target="#myCarousel" data-slide-to="2"></li>
          <li data-target="#myCarousel" data-slide-to="3"></li>
        </ol>
        <!-- Wrapper for slides -->
        <div class="carousel-inner" role="listbox">
          <div class="item active"> <img src="../images/galerii/market/DSC00381.jpg" alt="TC Saraj" /> </div>
          <div class="item"> <img src="../images/galerii/market/DSC00383.jpg" alt="TC Saraj" /> </div>
          <div class="item"> <img src="../images/galerii/market/DSC00831.jpg" alt="Market Saraj" /> </div>
          <div class="item"> <img src="../images/galerii/market/DSC00859.jpg" alt="Market Saraj" /> </div>
        </div>
        <!-- Left and right controls -->
        <a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev"> <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> <span class="sr-only">Previous</span> </a> <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next"> <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span> <span class="sr-only">Next</span> </a> </div>
      <p>&nbsp;</p>
      <div class="video-container">
        <iframe width="560" height="315" src="https://www.youtube-nocookie.com/embed/vZMk4H-0jG4?rel=0&amp;showinfo=0" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
      </div>
      <p>&nbsp;</p>
      <div class="video-container">
        <iframe width="560" height="315" src="https://www.youtube-nocookie.com/embed/kl3vsYMBRm8?rel=0&amp;showinfo=0" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
      </div>
      <!-- Comment -->
    </div>
    <!-- Blog Sidebar Widgets Column -->
    <?php include("includes/desna_kolona.php"); ?>
  </div>
  <!-- /.row -->
  
  <hr>
  </div>
<?php include("includes/footer.php"); ?>