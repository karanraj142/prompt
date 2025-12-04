<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
  <script src="script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <style>
    /* --- Navbar Custom Styling --- */
    .navbar {
      background: linear-gradient(180deg, #007bff, #0056d2);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      padding: 0.8rem 1.2rem;
    }

    .navbar .logo {
      width: 160px;
      transition: transform 0.3s ease;
    }

    .navbar .logo:hover {
      transform: scale(1.05);
    }

    .navbar-nav {
      gap: 20px;
    }

    .nav-link {
      font-weight: 500;
      color: #fff !important;
      position: relative;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
    }

    .nav-link::after {
      content: "";
      position: absolute;
      width: 0%;
      height: 2px;
      left: 0;
      bottom: -5px;
      background-color: #fff;
      transition: width 0.3s ease;
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .nav-link:hover {
      color: #ffe600 !important;
    }

    /* Active page highlight */
    .nav-link.active {
      color: #ffe600 !important;
      font-weight: 600;
    }

    @media (max-width: 991px) {
      .navbar-nav {
        text-align: center;
        padding: 10px 0;
      }

      .nav-link {
        display: block;
        padding: 10px;
      }
    }
  </style>
</head>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img class="logo" src="orginal.png" alt="Logo">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="review.php">Reviews</a></li>
      </ul>
    </div>
  </div>
</nav>
