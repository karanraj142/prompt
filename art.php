<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ghibli Collection | Techcess Infotech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>


  <?php
  include("Header.php") ?>
  <!-- Header -->
  <header class="bg-light py-4 text-center">
    <div class="container">
      <h1 class="fw-bold text-primary">Cartoon Prompts</h1>
      <p class="lead">Explore creative prompts for eye-catching Instagram posts!</p>
      <!-- Search Bar -->
      <input type="text" id="searchBar" class="form-control mx-auto" placeholder="Search prompts...">
    </div>
  </header>

  <!-- Prompts Section -->
  <section class="py-5">
    <div class="container">
      <div class="row g-4" id="promptList">



        <!-- Prompt 4 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/pixar_style.png" class="book-img" alt="Prompt 4">
            <div class="book-body">
              <h5 class="book-title">Disney/Pixar Style</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Draw this boy (reference photo) in Disney Pixar animated style, with a friendly face
                and cute expression.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/cartoon.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Cute Cartoon Character</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Make a cute cartoon version of the person: big expressive eyes, round features,
                vibrant palette, simple background.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 2 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/waterpaint.png" class="book-img" alt="Prompt 2">
            <div class="book-body">
              <h5 class="book-title">Watercolor Painting</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Turn this boy (reference photo) into a soft watercolor painting, with a dreamy pastel
                background.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 3 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/marvel.jpg" class="book-img" alt="Prompt 3">
            <div class="book-body">
              <h5 class="book-title">Marvel Superheros</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Transform this boy (reference photo) into a Marvel-style superhero character, with a
                glowing costume and heroic pose.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 93-->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_boys_pictures/trending21.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Trending Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Stylish man [photo attached Jin urban streetwear sits in front of a bold yellow graffiti wall with black text. Outfit: oversized gray shirt with 'what's the PROMPT? yellow/black print, khaki cargo pants, chunky gray sneakers with yellow accents, gold chain, yellow earrings.

                GTA vector art style, Adobe Illustrator, clean lines, bold colors, comic-book aesthetic, edgy modern vibe use 100% the uploaded refe ence photo.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 93-->
        <div class="col-md-4 prompt   q-item">
          <div class="book-card">
            <img src="insta_boys_pictures/trending22.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Trending Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A retro-urban styled poster featuring a young refference with image artist in multiple poses. He wears a brown casual shirt and cinematic black and white background embroidered on the back., multiple silver rings and bracelets emphasize his ashy. The design is layered with close-up portrait arm brown tones, bold typography reading hand a modern magazine-style collage aesthetic, representing Afrobeat and street culture.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 5 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/digital_portrait.png" class="book-img" alt="Prompt 5">
            <div class="book-body">
              <h5 class="book-title">Digital Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a high-quality digital painting of this boy (reference photo), with realistic
                lighting and smooth brush strokes.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/anime.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Anime Style</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Make this boy (reference photo) into an anime character, with big sparkling eyes and
                an energetic pose.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/oilpainting.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Oil Painting</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Paint this boy (reference photo) in a classical oil painting style, with rich
                textures and dramatic lighting.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/fantasystyle.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Fantasy Style</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Transform this boy (reference photo) into a fantasy warrior, holding a magical sword,
                wearing armor, standing in a glowing forest.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/abstract.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Abstract Pop Art</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a pop art style portrait of this boy (reference photo), with bold colors,
                geometric patterns, and a comic-book effect.</p>
            </div>
          </div>
        </div>




        <!-- Prompt 1 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/pencil.png" class="book-img" alt="Prompt 1">
            <div class="book-body">
              <h5 class="book-title">Pencil Drawing</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Make a realistic pencil sketch of this boy (reference photo), focusing on detailed
                shading of hair and face.</p>
            </div>
          </div>
        </div>





        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="art_pictures/childillustrate.jpg" book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Children’s Book Illustration</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A warm and playful children’s book illustration of kids playing under mango trees —
                soft colors, friendly characters, simple shapes.</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>



  <?php
  include("Footer.php") ?>

  <!-- <script src="script.js"></script> -->
  <script>
    function copyText(button) {
      const textElement = button.nextElementSibling;
      const text = textElement.innerText;


      navigator.clipboard.writeText(text).then(() => {
        button.innerText = "✅ Copied!";
        button.classList.add("copied");

        // highlight effect add
        textElement.classList.add("highlight");
        setTimeout(() => {
          button.innerText = "Copy";
          button.classList.remove("copied");
          textElement.classList.remove("highlight"); // remove highlight
        }, 2000);
      });
    }


    // ----------------------------------------------------------------------------------------------------------------------------------------
    // Disable right-click


    document.addEventListener("contextmenu", function(e) {
      e.preventDefault();
    });

    // Disable F12, Ctrl+Shift+I, Ctrl+U
    document.addEventListener("keydown", function(e) {
      // F12
      if (e.keyCode == 123) {
        e.preventDefault();
      }
      // Ctrl+Shift+I
      if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
        e.preventDefault();
      }
      // Ctrl+U
      if (e.ctrlKey && e.keyCode == 85) {
        e.preventDefault();
      }
    });

    // Search functionality
    document.getElementById("searchBar").addEventListener("keyup", function() {
      let filter = this.value.toLowerCase();
      let items = document.querySelectorAll(".prompt-item");

      items.forEach(function(item) {
        let text = item.textContent.toLowerCase();
        if (text.includes(filter)) {
          item.style.display = "";
        } else {
          item.style.display = "none";
        }
      });
    });
    // --------------------------------------------------------------------------------------------------------------------------------------------
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>