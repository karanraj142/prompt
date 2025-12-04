<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sports Collection | Techcess Infotech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>

  <body>

    <?php
    include("Header.php") ?>

    <!-- Header -->
    <header class="bg-light py-4 text-center">
      <div class="container">
        <h1 class="fw-bold text-primary">Sports Prompts</h1>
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
              <img src="Sports_image/1.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Drawing</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Create a 1/commercialized figurine of (character in the picture), realistic
                  style,in
                  16 a real environment figurine placed on a computer desk . next to the desk is the real life size with
                  the same attire as in picture and the figurine, cleaning the figurine carefully with a fine brush. In
                  a
                  modern styled studio room, brightly lit. With some collection of toys and action figures in the
                  background.</p>
              </div>
            </div>
          </div>
          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/10.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Football Prompt</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Ultra-realistic sports poster of Kylian Mbappé in a Real Madrid jersey, dynamic
                  action pose dribbling a football, full-body shot with sharp details, cinematic lighting, dramatic
                  shadows, and high contrast. In the background, a large monochrome portrait of Mbappé’s face, blending
                  seamlessly into the design. White futuristic background with abstract light textures, Real Madrid
                  logo,
                  La Liga logo, and typography of 'Kylian Mbappé' in elegant script. Hyper-detailed textures on the
                  jersey, realistic skin tones, and professional sports photography style, 8K resolution.</p>
              </div>
            </div>
          </div>



          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/4.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Statue Prompt</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Create a giant hyper-realistic statue based on the given photo, keeping the
                  original
                  face exactly the same without changes. The statue stands tall in the middle of a roundabout in
                  banglare,
                  near a famous historical landmark. The statue is 90% compleled. with

                  most of its structure detailed and finished, white the remaining 10% is still under construction,
                  surrounded

                  by scaffolding A few construction workers in yellow helmets and orange vests are welding, climbing,
                  and
                  finishing the final sections Only some small exposed metal framework is visible on the unfinished part
                  The background shows the realistic atmosphere of kerala City: crowded streets with colorful rickshaws,
                  packed buses, and small cars circling the roundabout. Street vendors with tea stalls, fruit carts, and
                  colorful umbrellas line the roadside. Shop signs, big billboards, and messy hanging electric wires
                  crisscross above the streets. creating the typital keralacity vibe. The bright daytime sky shines
                  above,
                  with tropical.</p>
              </div>
            </div>
          </div>


          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/3.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">3d Prompt</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">A hyper-realistic 3D caricature of [NOME DO PERSONAGEM], featuring an expressive, oversized head, a short, muscular body, and a detailed, energetic facial expression. Wearing an [TIME SELEÇÃO] football team uniform complete with jersey, shorts, socks, and cleats, captain's number, and armband (if applicable), he strikes a dynamic, celebratory pose with clenched fists, shouting passionately, standing on a grass base. Studio lighting, cartoonish proportions, Pixar-style 3D rendering, ultra-detalled Tabric and skin textures, and 8K resolution. Close the mouth. The body is slightly smaller than the head. [With ronoldo image]</p>
              </div>
            </div>
          </div>



          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/11.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Asia Cup</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Using the uploaded image, create a dynamic sports poster featuring the Asia Cup
                  logo
                  and the Bangladesh cricket team. The design should capture the energy of a century celebration in a
                  bold, modern style. In the background, showcase a large, dramatic profile portrait of the player,
                  surrounded by powerful green and white abstract strokes radiating outward to symbolize motion and
                  strength.</p>
              </div>
            </div>
          </div>


          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/t20wc.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">T20 World Cup</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Using the uploaded image, create a dynamic sports poster featuring the T20 wc
                  and the india cricket team. The design should capture the energy of a century celebration in a
                  bold, modern style. In the background, showcase a large, dramatic profile portrait of the player,
                  surrounded by powerful green and white abstract strokes radiating outward to symbolize motion and
                  strength.</p>
              </div>
            </div>
          </div>

          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/6.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Race Prompt</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Fish-eye portrait: [NOME DO PERSONAGEM] in oversized XL 1990s urban fashion
                  inspired
                  by adidas culture, leaning on the hood of a white 2009 Suzuki Jimny, driver-side headlight visible.
                  Neon-lit Tokyo streets at night with wet asphalt reflections; cinematic hyperrealism with a surreal,
                  otherworldly mood. Shot as if on a disposable Fujifilm camera with an 8mm fisheye lens; Portra 400 +
                  Cinestill 800 film look; heavy grain, dirty frame, dust, direct flash. Vogue fashion editorial
                  aesthetic, gritty film photography style, dark cinematic tones, photo realism.</p>
              </div>
            </div>
          </div>


          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/8.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Selfie With Ronaldo Prompt</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Ultra-realistic vertical selfie. a young man (use uploaded face) and cristiano ronaldo, both wearing 2025 portugal jerseys. the young man is clicking the selfie, ronaldo holds the uefa nations league 2025 trophy. background: packed stadium, confetti, stadium lights, victory vibe. apply fisheye wide-angle selfie effect. maintain accurate faces, skin textures, lighting, and cinematic realism. trophy clearly in ronaldo’s hands, no overlap behind heads.</p>
              </div>
            </div>
          </div>

          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/2.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Boxer Dress</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Turn this photo into a fearless boxer in the ring, sweat glistening under harsh
                  lights, with the crowd roaring. Keep the same face.</p>
              </div>
            </div>
          </div>


          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/9.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Football Prompt</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">
                  Scene: Cinematic Sports Documentary | Flamengo Training Ground | 9:16 Format

                  A tall, athletic 16-year-old footballer is training alone on a misty football pitch at sunset. He is
                  wearing the Flamengo training kit, number 25, with official red and black stripes, branded logos, and
                  fitted performance shorts. The uniform is slightly damp with sweat, emphasizing realism and physical
                  effort.

                  His face must perfectly match the reference image provided — including sculpted facial features,
                  trimmed
                  full beard, light skin tone, piercing blue eyes, and thick, voluminous dark brown hair swept slightly
                  back. Do not alter or stylize the face or hair in any way. Maintain every detail from the reference.

                  He moves with focused intensity and calm confidence. The atmosphere is humid, with a layer of soft
                  mist
                  hovering over the grass. In the distance, the sun casts a golden glow across the field, with warm
                  tones
                  bouncing off his skin and uniform.

                  The camera performs a cinematic slow-motion pan as he jogs forward and lightly controls a football,
                  eyes
                  locked ahead, as if preparing for a decisive moment in a match. His muscular build and presence
                  suggest
                  natural leadership and power.

                  Cinematic & Technical Parameters:
                  Realistic style, sports documentary tone
                  Camera: slow-motion pan
                  Shallow depth of field (f/2.8 equivalent)
                  85mm lens equivalent
                  Soft directional key light from sunset
                  HDR lighting to enhance textures and shadows
                  Mist and haze for dramatic layering
                  Hyperrealistic textures: skin, fabric, grass, sweat
                  8K ultra-clean render, no noise or artifacts
                  Vertical framing (9:16).</p>
              </div>
            </div>
          </div>

          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/12.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Football Prompt</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable"> Create a realistic EA Sports FC game cover featuring two Figueirense football
                  players. One is a legendary player, Fernandes, wearing the iconic early 2000s Figueirense uniform, and
                  the other is a modern-day star, wear the 2024 Figueirense kit. Both are standing heroically in front
                  of
                  a roaring Estádio Orlando Scarpelli, with black and white lighting effects, smoke, waving flags, and
                  passionate fans in the background. The EA FC logo is present, customized with Figueirense style.
                  Highly
                  detailed, professional cover art style.</p>
              </div>
            </div>
          </div>


          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/chennaifc.png" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Football Prompt</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Create a realistic EA Sports FC game cover featuring two chennaiyan fc footballplayers. One is a legendary player, Fernandes, wearing the iconic early 2000s chennaiyan fc uniform, andthe other is a modern-day star, wear the 2024 chennaiyan fc kit. Both are standing heroically in front of a roaring Estádio Orlando Scarpelli, with black and white lighting effects, smoke, waving flags, and passionate fans in the background. The EA FC logo is present, customized with Figueirense style. Highly detailed, professional cover art style.</p>
              </div>
            </div>
          </div>



          <!-- Prompt 6 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/race.jpg" class="book-img" alt="Prompt 6">
              <div class="book-body">
                <h5 class="book-title">Race Prompt</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">A dramatic cinematic poster of [refer to attached photo for main character: face, facial features, hairstyle, skin tone, glasses if present], wearing a Red Bull Racing Formula 1 suit with full sponsor logos. He stands confidently facing forward, holding a Red Bull helmet. In front of him, a Red Bull Formula 1 car is positioned with glowing exhaust fire, surrounded by red and blue smoke. Background is dark, epic, with spotlight lighting, and the Formula 1 logo at the top. Ultra-realistic, high detail, sports photography style. Instagram post 4:5 ratio.</p>
              </div>
            </div>
          </div>

          <!-- Prompt 14 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/14th.png" class="book-img" alt="Prompt 14 image">
              <div class="book-body">
                <h5 class="book-title">Fiery Shot</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Ultra-photorealistic 8K portrait of the same man from the reference (no
                  sunglasses), wearing RCB black-red jersey with

                  "ANAND SURYA" on the back, captured mid-swing hitting a glowing red cricket ball, flames, sparks, and
                  cinematic lighting - high-detail, shallow depth of field, poster-style sports shot.

                  Keep the uploaded face 100% original, natural skin tone, no changes in identity."</p>
              </div>
            </div>
          </div>


          <!-- Prompt 15-->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/15th.png" class="book-img" alt="Prompt 15 image">
              <div class="book-body">
                <h5 class="book-title">A Chess Game with Unexpected Players</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Ultra realistic AK Instagram portrait (4:5 ratio)

                  OF A STYLISH YOUNG MAN (USE

                  UPLOADED IMAGE FACE DON'T CHANGE THE FACE

                  keep facial features same)

                  natural casual clothes plain t-shirt or casual SHIRT WITH JEANS, HYPER-REALISTIC CINEMATIC

                  PORTRAIT. HE SITS AT A ROUND TABLE INDOORS, LIT WITH MOODY DRAMATIC LIGHTING, IN FRONT OF HIM IS A
                  CHESSBOARD WHERE JERRY MOUSE

                  stands playfully on top of the

                  PIECES. AS IF PARTICIPATING IN THE

                  game. Tom Cat sits nearby, observing the match

                  with curiosity. The setting is cozy with wooden textures and warm

                  HIGHLIGHTS. 8K, ULTRA-DETAILED,

                  photo-realistic. The lighting is CINEMATIC. HYPERREALISTIC, VIBRANT COLORS, portrait composition with
                  cle</p>
              </div>
            </div>
          </div>


          <!-- Prompt 16 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/16th.png" class="book-img" alt="Prompt 16 Image">
              <div class="book-body">
                <h5 class="book-title">SK - Raw Power</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Create a dynamic sports poster

                  featuring the exact face, hairstyle, and skin tone from the uploaded reference photo. The person is
                  captured in a bold, modern, and energetic design. The name 'SK' is incorporated into the design. In
                  the background, a large dramatic profile portrait of the same person dominates the composition, with
                  intense red and black abstract strokes radiating outward, symbolizing raw power, motion, and
                  determination. The

                  overall style should be gritty, cinematic.</p>
              </div>
            </div>
          </div>

          <!-- Prompt 17 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/17th.png" class="book-img" alt="Prompt 17 Image">
              <div class="book-body">
                <h5 class="book-title">Equestrian Grace</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">A dynamic close-up of a man in a black shalwar kameez with a white
                  shawl, riding a brown horse in an outdoor arena. The horse is in motion, mane and tail flowing, while
                  the rider sits upright, looking forward. Blurred trees and faint figures suggest a natural riding
                  lesson or event. [OBJ Keep my face same 100% same as in the reference image.</p>
              </div>
            </div>
          </div>

          <!-- Prompt 18 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/18th.png" class="book-img" alt="Prompt 18 Image">
              <div class="book-body">
                <h5 class="book-title">Power and Determination</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Create a dynamic sports poster featuring the exact face,

                  hairstyle, and skin tone from the uploaded reference photo. The person is captured in a bold, modern,
                  and energetic design. The name 'Anand Surya' is incorporated into the design. In the background, a
                  large dramatic profile portrait of the same person dominates the composition, with intense red and
                  black abstract strokes radiating outward, symbolizing raw power, motion, and determination. The
                  overall style should be

                  gritty, cinematic.</p>
              </div>
            </div>
          </div>

          <!-- Prompt 19 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/19th.png" class="book-img" alt="Prompt 19 Image">
              <div class="book-body">
                <h5 class="book-title">Joyful Skydive Over Palm Jumeirah</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Ultra-realistic wide angle selfie photo of a man (attached photo, 100
                  percent face reserved) skydiving high above the Palm Jumeirah, Dubai. The subject
                  wears a black
                  jumpsuit with secure parachute harness and transparent protective goggles. His hair
                  is blown upward by
                  the wind, and he has a joyful, exhilarated expression. The background shows the
                  stunning aerial view of
                  The parachute straps and lines are visible above him. Below, the iconic artificial
                  palm-shaped island
                  is clearly seen surrounded by turquoise waters and white sar f edges.Keep My Face
                  Same 100% this
                  Reference Photo.</p>
              </div>
            </div>
          </div>

          <!-- Prompt 20 -->
          <div class="col-md-4 prompt-item">
            <div class="book-card">
              <img src="Sports_image/20th.png" class="book-img" alt="Prompt 20 Image">
              <div class="book-body">
                <h5 class="book-title">On the Pitch with Ronaldo</h5>
                <button class="copy-btn" onclick="copyText(this)"> Copy </button>
                <p class="book-text scrollable">Merge a photo of me with RONALDO placing his hand on my shoulder, Al
                  nasar Jersey. both of us looking at the camera, on the playground. Keep both faces exactly as they
                  are-do not alter facial features or

                  expressions, just blend the two images naturally for a realistic look." 9.16 ratio.keep my face 10 0%
                  same as in the reference image</p>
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