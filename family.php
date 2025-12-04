<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Family Collection | Techcess Infotech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>
  <?php
  include("Header.php");
  ?>
  <!-- Header -->
  <header class="bg-light py-4 text-center">
    <div class="container">
      <h1 class="fw-bold text-primary">Family Prompts</h1>
      <p class="lead">Explore creative prompts for eye-catching Instagram posts!</p>
      <!-- Search Bar -->
      <input type="text" id="searchBar" class="form-control mx-auto" placeholder="Search prompts...">
    </div>
  </header>

  <!-- Prompts Section -->
  <section class="py-5">
    <div class="container">
      <div class="row g-4" id="promptList">









        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="family/vip_movie.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">VIP Movie Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Use the two picture me and my mother A deeply emotional shot of a of sharing a moment
                of wonder. We are sitting on the ground against a concrete wall at night on home terrace.my mother,
                wearing a saree, looks up through a small handheld object like a telescope towards sky . And I sits next
                to her, gazing upwards with his hand on his chest, overcome with emotion simple tshirt and pant with
                scandals The atmosphere is heartwarming and poignant, with soft, dramatic lighting with HD camera effect.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="family/father_son.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Father Son Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Prompt- Studio background. A highly stylized potrait of same 2 men in image with
                sharp features, flawless skin well Oversized white shirt, black pants with a gold chain at neck, black
                watches slightly with folded hands, and the right one in a sitting in a wooden chair wearing white shirt
                and white hesti with gold chain and gold watch Unbuttoned at top, Against a bold vintage gradient
                background sitting in confidently ensure to retain the 100% natural look from the 1st picture without
                any changes in the facial looks, natural look. high-detail, editorial photography style 4K. Resolution,
                symmetrical composition minimal background elements 9:16 ratio. I'm adding the resemblance as the 2nd
                photo need that pose. </p>
            </div>
          </div>
        </div>
        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="family/Mother_baby.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Mother Baby Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Combine the two provided images into a single image where the woman is holding and
                gently hugging the child. Ensure that the faces of both individuals remain unchanged from their original
                images. The setting should be a bright, modern living room with soft lighting, and the woman should be
                wearing the green sari from her original image. The child should be wearing a light-colored dress. For
                PixVerseAi: The woman is gently kissing the baby's forehead. Maintain the current setting, clothing, and
                the appearance of both individuals, ensuring their faces remain unchanged.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="family/Father_son2.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Father Son Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Convert this image into A father and son (take reference face as uploaded image
                faces) pose for a studio portrait. The father (take reference face as uploaded image face first image)),
                seated on a wooden chair, wears: a white shirt and a black trousers His son (take reference face as
                uploaded image face second image) sits on the floor beside him, I want same face as I uploaded no
                alternation 100 percent same.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="family/Father_son3.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Father Son Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">I lost my father when I was 23 years old, and the only photo u have
                Now at 25 I want to see a realistic photo of me with my father as if taken today.
                • Keep my father exactly the same as in the old photo, and place us side by side in a natural, warm
                pose-standing together, with me leaning into him in a gentle side hug. If the merge cannot be achieved,
                then generate a realistic image of us standing side by side in that pose, with accurate facial details
                and natural proportions. Background: minimal and softly blurred with white-golden dreamy tones,keeping
                all focus on us. Ensure golden-hour sunlight is falling gently on our faces (not from behind), giving a
                warm, glowing highlight to our expressions. Style: realistic yet nostalgic, with a grainy retro film
                texture, dreamy atmosphere, soft glow, and slight fading to create the look of an old polaroid
                photograph. Final image size: 16:9 ratio, wide frame, balanced composition, emotional and timeless.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="family/motherson1.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Mother Son Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A warm, emotional night-time rooftop scene captured in a straight shot. Use only the faces from the provided reference images for the mother and son, ensuring 100% accurate likeness. Do not use the costumes from the reference images. The mother, wearing a traditional Indian saree, sits comfortably on the rooftop while I lie gently in her lap. She has a mild, gentle smile, looking down lovingly at me. I have a soft, affectionate expression, resting peacefully. Gentle fairy lights glow on the wall behind us, adding magical touch. The mood is warm, heartwarming, and filled with love, highlighting the bond between mother and son. Ultra-realistic, cinematic lighting, 8K detail, highly detailed facial expressions and textures, soft depth of field, and warm tones.</p>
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