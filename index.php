<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#226DAA">
  <title>Prompt Collection | Techcess Infotech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <link href="logo_org.png" rel="icon">
<style>
</style> 

</head>

<body>
  <?php
  include("Header.php")
  ?>
  <!-- Hero Section -->
  <header class="bg-light py-5 text-center">
    <div class="container">
      <h1 class="fw-bold text-primary">Welcome to Prompt Collection</h1>
      <p class="lead">Where Imagination Becomes Reality</p>
      <!-- Search Bar -->
      <input type="text" id="searchBar" class="form-control w-50 mx-auto" placeholder="Search prompts...">
    </div>
  </header>





  <!-- Prompts Section -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Our Prompt Categories</h2>
      <div class="row" id="promptList">

        <!-- Instagram Post Prompt with Boys & Girls Buttons -->
        <div class="col-md-4 mb-4 prompt-item">
          <div class="card shadow-sm">
            <img src="insta_girls_pictures/24th.png" class="card-img-top" alt="Instagram Post Prompt">
            <div class="card-body text-center">
              <h5 class="card-title">Instagram Post Prompt</h5>
              <p class="card-text">Creative prompts to design engaging and eye-catching Instagram posts for your
                audience.</p>
              <a href="insta_girls.php" class="btn-animate">Girls</a>
              <a href="insta_boys.php" class="btn-animate">Boys</a>

            </div>
          </div>
        </div>


        <!-- Creative Prompt -->
        <div class="col-md-4 mb-4 prompt-item">
          <div class="card shadow-sm">
            <img src="insta_couples_pictures/couples14.png" class="card-img-top" alt="Creative Prompt">
            <div class="card-body text-center">
              <h5 class="card-title">Couples Prompt</h5>
              <p class="card-text">Inspire your creativity with unique and heart-warming prompts designed for couples.
</p>
              <a href="couples.php" class="btn-animate">Explore</a>
            </div>
          </div>
        </div>


        <!-- Creative Prompt -->
        <div class="col-md-4 mb-4 prompt-item">
          <div class="card shadow-sm">
            <img src="family/vip_movie.png" class="card-img-top" alt="Creative Prompt">
            <div class="card-body text-center">
              <h5 class="card-title">Families Prompt</h5>
              <p class="card-text">Discover inspiring and imaginative prompts to celebrate family moments creatively.
</p>
              <a href="family.php" class="btn-animate">Explore</a>
            </div>
          </div>
        </div>



        <!-- Art Prompt -->
        <div class="col-md-4 mb-4 prompt-item">
          <div class="card shadow-sm">
            <img src="Sports_image/10.png" class="card-img-top" alt="House Prompt">
            <div class="card-body text-center">
              <h5 class="card-title">Sports Prompt</h5>
              <p class="card-text">Explore powerful sports-themed prompts for design and content creation.
.</p>
              <a href="Sports.php" class="btn-animate">Explore</a>
            </div>
          </div>
        </div>

        <!-- Art Prompt -->
        <div class="col-md-4 mb-4 prompt-item">
          <div class="card shadow-sm">
            <img src="image/6.png" class="card-img-top" alt="House Prompt">
            <div class="card-body text-center">
              <h5 class="card-title">kids Prompt</h5>
              <p class="card-text">Find adorable and imaginative prompts perfect for kids’ content and design projects.
</p>
              <a href="kids.php" class="btn-animate">Explore</a>
            </div>
          </div>
        </div>





        <!-- Art Prompt -->
        <div class="col-md-4 mb-4 prompt-item">
          <div class="card shadow-sm">
            <img src="festivals/karthikai3.png" class="card-img-top" alt="House Prompt">
            <div class="card-body text-center">
              <h5 class="card-title">Festival Prompt</h5>
              <p class="card-text">
Celebrate every occasion with vibrant and creative festival-themed prompts.
</p>
              <a href="festival.php" class="btn-animate">Explore</a>
            </div>
          </div>
        </div>




        <!-- Art Prompt -->
        <div class="col-md-4 mb-4 prompt-item">
          <div class="card shadow-sm">
            <img src="art_pictures/marvel.jpg" class="card-img-top" alt="House Prompt">
            <div class="card-body text-center">
              <h5 class="card-title">Ghibli Art Prompt</h5>
              <p class="card-text">Unleash your imagination with stunning Ghibli-inspired art and storytelling prompts.</p>
              <a href="art.php" class="btn-animate">Explore</a>
            </div>
          </div>
        </div>


      </div>
    </div>
  </section>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
  
  
 <script src="script.js"></script>
  <?php
  include("Footer.php");
  ?>
</body>

</html>