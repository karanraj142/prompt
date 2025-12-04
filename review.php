<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reviews | Prompt Collection</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="style.css" rel="stylesheet">
 
</head>

<body class="bg-light">

  <?php
  include("Header.php")
  ?>

  <!-- Review Form -->
  <div class="container my-5">
    <h2 class="text-center text-primary mb-4">⭐ Share Your Review ⭐</h2>
    <div class="card shadow p-4">
      <form id="reviewForm">
        <div class="mb-3">
          <label class="form-label">Your Name</label>
          <input type="text" class="form-control" id="name" placeholder="Enter your name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email or Phone</label>
          <input type="text" class="form-control" id="contact" placeholder="Enter email or phone" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Your Rating</label><br>
          <div class="star-rating">
            <input type="radio" name="rating" id="star5" value="5"><label for="star5">★</label>
            <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
            <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
            <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
            <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Your Review</label>
          <textarea class="form-control" id="comment" rows="4" placeholder="Write your review..." required></textarea>
        </div>
        <button type="submit" class="btn btn-success w-100">Submit Review</button>
      </form>
    </div>
  </div>

  <!-- Display Reviews -->
  <div class="container mb-5">
    <h3 class="text-center text-dark mb-4">📢 User Reviews</h3>
    <div id="reviewsList">
      <!-- Sample Review -->
      <div class="card p-3 mb-3 shadow-sm">
        <h5 class="mb-1">John Doe <span class="text-warning">★★★★★</span></h5>
        <p class="mb-1 text-muted">john@example.com</p>
        <p>Really loved the prompts! Very creative and helpful.</p>
      </div>
    </div>
  </div>

   <?php
  include("Footer.php")
  ?>

  <script>
    document.getElementById("reviewForm").addEventListener("submit", function (e) {
      e.preventDefault();

      let name = document.getElementById("name").value;
      let contact = document.getElementById("contact").value;
      let rating = document.querySelector("input[name='rating']:checked")?.value || 0;
      let comment = document.getElementById("comment").value;

      if (!rating) {
        alert("Please give a star rating!");
        return;
      }

      let stars = "★".repeat(rating) + "☆".repeat(5 - rating);

      // Add new review card
      let reviewCard = `
        <div class="card p-3 mb-3 shadow-sm">
          <h5 class="mb-1">${name} <span class="text-warning">${stars}</span></h5>
          <p class="mb-1 text-muted">${contact}</p>
          <p>${comment}</p>
        </div>
      `;

      document.getElementById("reviewsList").innerHTML = reviewCard + document.getElementById("reviewsList").innerHTML;

      // Reset form
      document.getElementById("reviewForm").reset();
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>