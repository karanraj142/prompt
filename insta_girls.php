<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Girls Collection | Techcess Infotech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="style.css" rel="stylesheet" />
</head>

<body>
  <?php include("Header.php") ?>

  <!-- Header Section -->
  <header class="bg-light py-4 text-center">
    <div class="container">
      <h1 class="fw-bold text-primary">Instagram Prompts</h1>
      <p class="lead">Explore creative prompts for eye-catching Instagram posts!</p>
      <!-- Search Bar -->
      <input type="text" id="searchBar" class="form-control mx-auto" placeholder="Search prompts..." />
    </div>
  </header>

  <!-- Prompts Section -->
  <section class="py-5">
    <div class="container">
      <div class="row g-4" id="promptList">
        <h1 class="fw-bold text-primary">Trending Prompts</h1>

        <!-- Prompt 1 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/10th.png" class="book-img" alt="Retro Vintage Rainy" />
            <div class="book-body">
              <h5 class="book-title">Retro Vintage Rainy</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro vintage rainy, grainy but white image of the reference
                picture it must
                feel like 90s curly wet hair baddie with a small flower tuck visible into her curls and romanticizing
                windy and rainy environment. The girl is standing in chiffon saree with eyes closed and sassy look
                creating a mysterious and artistic atmosphere where the lighting is warm with golden tones evoking a
                sunset. The background is minimalist and slightly textured. The expression on her face is moody calm yet
                happy.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 2 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/22th.png" class="book-img" alt="Dreamy Portrait" />
            <div class="book-body">
              <h5 class="book-title">Dreamy Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A dreamy portrait of a beautiful woman lying gracefully beside white
                lilies, her head
                resting gently on her arms, reflected perfectly on a glossy black surface. Soft cinematic lighting
                highlights her glowing skin and delicate facial features, with wet strands of hair framing her face. The
                mood is ethereal, romantic, and artistic, with a serene atmosphere, ultra realistic, high detail,
                professional studio photography, 8K.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 3 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/cinimetic1.png" class="book-img" alt="Cinematic Portrait" />
            <div class="book-body">
              <h5 class="book-title">Cinematic Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Insert reference face, exact face match. Kneeling at the riverbank,
                carefully
                releasing Batukamma into the water, wearing traditional saree with vibrant colors, gold ornaments,
                jasmine flowers. Sunset lighting, reflections on water, festive and cultural atmosphere, photorealistic
                cinematic portrait.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 4 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/south2.png" class="book-img" alt="Divine Celebratory Atmosphere" />
            <div class="book-body">
              <h5 class="book-title">Divine Celebratory Atmosphere</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Modify my uploaded photo according to this prompt and keep my face and
                facial
                features same. A vibrant cinematic portrait of a South Asian woman (same preserved face) in a white and
                gold saree with a shimmering golden blouse, adorned with heavy gold temple jewelry. Her long hair is
                decorated with jasmine gajra cascading over her shoulder. She is captured mid-movement, gently holding a
                brass plate filled with flowers. Behind her, the Balaji Mandir is beautifully lit for a festival night,
                with glowing diyas, marigold garlands, and festive lamps. The colors are vivid, with golden highlights
                and deep cinematic shadows, creating a divine celebratory atmosphere. Bring nature to life with creative
                prompts for photography-based Instagram posts.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 5 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/26th.png" class="book-img" alt="Serene Expression" />
            <div class="book-body">
              <h5 class="book-title">Serene Expression</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Change this image into a cinematic, moody portrait of a young woman
                outdoors at dusk,
                holding glowing fairy lights cupped in her hands. The warm golden light illuminates her face softly,
                reflecting in her glasses. She has her hair tied in a messy ponytail, wearing a casual off-shoulder
                sweater. The background is softly blurred with a faint moon visible in the sky, creating a dreamy,
                magical atmosphere. The overall tone is intimate, peaceful, and slightly ethereal.</p>
            </div>
          </div>
        </div>

        <!-- More prompts following similarly -->

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/23th.png" class="book-img" alt="Black Saree" />
            <div class="book-body">
              <h5 class="book-title">Black Saree</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">4K HD realistic, A stunning portrait of a young Indian woman with long,
                dark, wavy
                hair cascading over her shoulders. She is wearing a translucent, elegant black saree draped over one
                shoulder, revealing a fitted blouse underneath. White flowers are tucked behind her right ear. She is
                looking back flaunting her backless blouse with knots, with a soft, serene expression. I want the same
                face as I uploaded with no alteration 100 percent same. The background is a plain, warm-toned.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 7 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/24th.png" class="book-img" alt="Sunlit Portrait" />
            <div class="book-body">
              <h5 class="book-title">Sunlit Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a soft, sunlit portrait of reference pictures wearing a plain soft
                pink with
                white embroidery saree. She hugs a small rabbit gracefully against a beautiful wall bathed in warm
                natural pink light with a triangular patch of sunlight casting artistic shadows. Her gentle expression,
                loose hair strands moving slightly, and the dreamy golden glow create a serene, poetic, and romantic
                picture looking very beautiful. She saw the rabbit very peacefully - same face.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 8 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/14th.png" class="book-img" alt="Chiffon Red Saree" />
            <div class="book-body">
              <h5 class="book-title">Chiffon Red Saree</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro vintage grainy but bright image of the reference picture
                but draped in
                a perfect plain chiffon saree red color Pinterest aesthetic retro saree. It must feel like a 90s movie
                dark brown wavy curly hair with a small flower tucked visibly into her curls and romanticizing windy
                environment. The girl is standing against a solid wall with deep shadows and contrast drama,
                creating a mysterious and artistic atmosphere where the lighting is warm with golden tones evoking a
                sunset or golden hour glow. The background is minimalist and slightly textured, the expression on her
                face is moody, calm yet happy and introspective.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 9 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/2nd.png" class="book-img" alt="South Indian Traditions" />
            <div class="book-body">
              <h5 class="book-title">South Indian Traditions</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Realistic portrait of a young South Indian woman sitting gracefully on
                steps,
                leaning right hand on back stone steps and right hand slightly touching her front hair, looking away
                right
                side, wearing a traditional lavender-purple cotton saree with a golden border. She has draped the saree
                in a classic style with a matching blouse. Her look is complemented by simple jewelry—a delicate silver
                choker necklace, bangles, and jhumka. She has curly black hair adorned with a thick garland of fresh
                pink
                flowers rolled around her hair, double side thick front hair flick. A small black bindi decorates her
                forehead. The background consists of old, weathered stone steps, giving a rustic and heritage vibe. The
                overall mood is serene, graceful, and culturally rooted, evoking the charm of timeless South Indian
                traditions. The lighting is soft and natural, enhancing the earthy tones of the stone and the subtle
                richness of the saree. No changes in the face.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 10 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/26th.png" class="book-img" alt="Serene Expression" />
            <div class="book-body">
              <h5 class="book-title">Serene Expression</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Change this image into a cinematic, moody portrait of a young woman outdoors at dusk, holding glowing
                fairy lights cupped in her hands. The warm golden light illuminates her face softly, reflecting in her
                glasses. She has her hair tied in a messy ponytail, wearing a casual off-shoulder sweater. The
                background is softly blurred with a faint moon visible in the sky, creating a dreamy, magical
                atmosphere. The overall tone is intimate, peaceful, and slightly ethereal.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 11 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/7th.png" class="book-img" alt="Laughing or Smiling Women" />
            <div class="book-body">
              <h5 class="book-title">(Laughing or Smiling) Women</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Hyper-realistic overhead 9:16 close-up of myself with glasses, playfully leaning against an ivy-covered
                stone wall of an old countryside cottage during golden hour. I'm (laughing or smiling) with my head
                slightly tilted back, one hand brushing away a dangling vine, wearing a (textured earth-tone knit
                sweater layered over a soft white t-shirt/red saree with blouse.) The flowering vines are in full bloom
                with orange, magenta, and lavender hues, softly blurred in the foreground.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 12 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/8th.png" class="book-img" alt="Cinematic" />
            <div class="book-body">
              <h5 class="book-title">Cinematic</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A cinematic, moody photograph of me standing in a lush green field of tall grass under a cloudy,
                overcast sky. He is wearing a loose, dark button-up shirt and dark trousers. His posture is expressive
                and dramatic, leaning slightly backward with one arm outstretched and palm open, as if embracing the
                wind or the moment. His head is tilted back, eyes closed, giving a sense of calm and emotional release.
                The perspective is slightly low-angle.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 13 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/9th.png" class="book-img" alt="Soft and Romantic Women" />
            <div class="book-body">
              <h5 class="book-title">Soft and Romantic (Women)</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a dreamy, close-up portrait where warm sunlight filters through lace or floral cutouts, casting
                magical patterns on the skin. Her makeup is soft and romantic, and her expression is gentle, almost
                enchanted. Her hair is swept back in a delicate bun, and the shadows move as if telling a story. Style:
                soft glam, feminine, natural luxury. Face should be same to same.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="festivals/karthikaigirls2.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Karthikai Deepam Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A close-up portrait of a beautiful Indian woman (use my accurate face 100%) holding a
                lit diya lamp in her hand, warm candlelight illuminating her face against a dark background. She has
                bold eye makeup, perfectly shaped eyebrows, and wears deep matte lipstick. A small black bindi is on her
                forehead, and she is adorned with traditional silver jhumka earrings. One hand is raised above her
                forehead, casting a subtle shadow, while the flame reflects softly in her expressive eyes.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 14 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/11th.png" class="book-img" alt="Elegant Smile White Sleeveless" />
            <div class="book-body">
              <h5 class="book-title">Elegant Smile, white sleeveless</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create an eye-level shot of a beautiful young woman [100% exact face from the picture] with long, wavy,
                black hair and an elegant smile, wearing a white sleeveless blouse and a flowing blue and white chiffon
                saree. She is standing outdoors on a bright day, looking away from the camera with an elegant smile. In
                the background, there is a lush, vibrant garden with white Bougainvillea flowers and green foliage,
                softly blurred to highlight her.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 15 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/12th.png" class="book-img" alt="Romanticising Girl" />
            <div class="book-body">
              <h5 class="book-title">Romanticising Girl</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a retro vintage grainy but bright image of the reference picture but draped in a perfect plain
                red Pinteresty aesthetic retro saree. It must feel like a 90s movie brown hair baddie with a small
                flower tuck visibly in the long curls and windy environment romanticising. The girl is standing against
                a solid wall deep shadows and contrast drama.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 16 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/13th.png" class="book-img" alt="Aesthetic Retro Shirt" />
            <div class="book-body">
              <h5 class="book-title">Aesthetic Retro Shirt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a retro vintage grainy but bright image of the reference picture but draped in a perfect red wine
                color Pinteresty aesthetic retro shirt with white pant and holding a rose flower in hands. It must feel
                like a 90s movie and romanticising windy environment. The boy is standing against a solid wall deep
                shadows and contrast drama, creating a mysterious and artistic atmosphere where the lighting is warm
                with golden tones evoking a sunset or golden hour glow. The background is minimalist and slightly
                textured. The expression on his face is moody, calm yet happy and introspective. Image size 4:5.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="festivals/karthikaigirls1.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Karthikai Deepam Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create an image of chath puja celebration a festival of bihar, use the image provided
                of this girl above, she is sitting on the stairs of the ghat lightening tray full of diya for the soup,
                and the picture is of evening aradh where stairs are full of soups for aradh, streets and ghats are full
                of lights. She's wearing a white anarkali suit with thread details on neck, pinteresty asthetics and has
                open silky hair. This picture is full of grace and emotion towards the festival.</p>
            </div>
          </div>
        </div>





        <!-- Prompt 17-->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/3rd.png" class="book-img" alt="Prompt 17">
            <div class="book-body">
              <h5 class="book-title">Aesthetic Summer Dress</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro vintage grainy but bright image of the reference picture
                but draped in
                a perfect small flower printed Pinteresty aesthetic Summer dress with square neck. It must feel like a
                korean movie long hair with small small flowers tuck in the curls and windy environment romanticising.
                The girl is standing against a solid wall deep shadows and bright light, creating a mysterious and
                artistic atmosphere.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 18 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/south3.png" class="book-img" alt="Prompt 18">
            <div class="book-body">

              <h5 class="book-title"> Soft Daylight</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Modify my uploaded photo according to this prompt and Keep my face and
                facial
                features same. - A realistic portrait of a young South Asian woman [exact face unchanged) wearing a
                white and gold saree with a golden full sleeve blouse, long gajra tied in her braid, and detailed temple
                jewelry. She is standing in the veranda of a traditional South Indian house, leaning against a wooden
                doorway decorated with mango leaves. In the distance, the white Balaji Mandir dome glows faintly under
                soft daylight. The mood is homely, elegant, and divine, with warm tones, cinematic composition, and
                subtle lens flares enhancing her golden accessories.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 19 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/4th.png" class="book-img" alt="Prompt 19">
            <div class="book-body">

              <h5 class="book-title">Mysterious and Artistic Atmosphere</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro vintage grainy but bright image of the reference picture
                but draped in
                a perfect small flower printed Pinteresty aesthetic Summer dress with square neck. It must feel like a
                korean movie long hair with small small flowers tuck in the curls and windy environment romanticising.
                The girl is standing against a solid wall deep shadows and bright light, creating a mysterious and
                artistic atmosphere.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 20 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/5th.png" class="book-img" alt="Prompt 20">
            <div class="book-body">

              <h5 class="book-title"> Pinteresty Aesthetic Indian Saree</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro vintage grainy but bright image of the reference picture
                but draped in
                a yellow saree with white minimal chickankari embroidery. wearing a full sleeve white sweetheart neck
                blouse. Pinteresty aesthetic indian saree. It must feel like a 90s movie dark brown wavy straight hair
                with a small red rose tucked visibly into her curls and romanticising windy environment. The girl is
                sitting reading a book in a wooden swing deep shadows and contrast drama, creating.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 21 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/21th.png" class="book-img" alt="Prompt_21" />
            <div class="book-body">
              <h5 class="book-title">Dark Pink Kurt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a 4K, ultra-realistic portrait in 9:16 ratio of me with the exact same face as the uploaded image
                with no alteration, 100% identical. I am wearing a light off dark pink kurti with matching dupatta
                draped over right shoulder. My arms are adorned with silver oxidised bangles with oxidised rings,
                layered bangles; wearing bold Kajal and eyeliner in my eyes with long eyelashes, matching earrings. My
                little flicks flow in light breeze. My makeup is soft yet glamorous, with defined eyes and glossy
                finish.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 22 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/17th.png" class="book-img" alt="Prompt_22" />
            <div class="book-body">
              <h5 class="book-title">Traditional Himachali</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A young slim and fit Indian woman (exact face as uploaded image) dressed in a traditional Himachali
                cultural attire, wearing a deep royal blue velvet dress richly decorated with intricate silver
                embroidery and mirror work. Around her waist, she has a broad silver belt designed with hanging
                coin-like metallic ornaments. She is adorned with a striking Himachali headpiece - a silver cap-style
                headgear fully covered with metallic coins, tassels, and dangling ornaments, giving her an elegant folk
                look. She also wears matching long silver earrings hanging from her ears. Her expression is soft and
                graceful with a slight smile slightly turned left, and she poses with one hand touching her chin and the
                other resting on a hand-painted traditional pot that reads "Shimla ki Kali" in Hindi, decorated with
                colorful floral and geometric designs. The background shows a natural outdoor setting with trees and
                railing, evoking the cultural essence of Himachal Pradesh. The lighting is natural daylight, softly
                enhancing the blue and silver tones of her attire and jewelry, creating a vibrant yet traditional feel.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 23 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/south1.png" class="book-img" alt="Prompt_23" />
            <div class="book-body">
              <h5 class="book-title">Graceful Smile</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Modify my uploaded photo according to this prompt and keep my face and facial features same. A dreamy
                portrait of a young South Asian woman [face unchanged] dressed in a white and gold saree, golden blouse,
                and temple jewelry. A long jasmine gajra trails through her braid. She is standing along a garden path
                filled with flowering shrubs and stone steps, with the Balaji Mandir visible in the background,
                partially blurred by depth of field. She looks slightly towards us with a graceful smile, as sunlight
                filters through trees, casting dappled shadows. The mood is soft, natural, and spiritual, with an
                aesthetic balance between nature and heritage.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 24 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/18th.png" class="book-img" alt="Prompt_24" />
            <div class="book-body">
              <h5 class="book-title">Authentic Happy</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A candid aesthetic photo of a young woman at a metro/subway station, smiling naturally while wearing
                casual chic clothes - a floral tank top, high-waisted jeans, and a tote bag. Soft cinematic lighting,
                warm tones, Pinterest-style, lifestyle aesthetic, urban background with a train passing by, natural long
                hair, authentic happy vibe.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 25 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/19th.png" class="book-img" alt="Prompt_25" />
            <div class="book-body">
              <h5 class="book-title">90s Movie Vibe</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a retro vintage grainy but bright image of the reference picture styled in an old retro shirt,
                slightly loose and worn, giving a 90s movie vibe. The man is standing and laying casually on a classic
                white Indian Ambassador car near the headlights, romanticising the windy outdoor environment. The scene
                must feel cinematic, with deep shadows and contrast drama, warm.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 26 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/20th.png" class="book-img" alt="Prompt_26" />
            <div class="book-body">
              <h5 class="book-title">Blue Sheer Kurti</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a 4K, ultra-realistic portrait in 9:16 ratio of me with the exact same face as the uploaded image
                and body (no alteration, 100% identical). I am wearing a light off blue sheer kurti. My arms are adorned
                with silver oxidised bangles with oxidised rings, layered bangles. I am also wearing a bold Kajal and
                eyeliner in my eyes with long eyelashes, matching earrings. My little flicks flow in light breeze. My
                makeup is soft yet glamorous, with defined eyes and a subtle glossy finish.
              </p>
            </div>
          </div>
        </div>
        <!-- Prompt 27 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/south4.png" class="book-img" alt="Prompt_27" />
            <div class="book-body">
              <h5 class="book-title">Divine Smile</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Modify my uploaded photo according to this prompt and keep my face and facial features same. A cinematic
                portrait of a young South Asian woman (same face preserved) with long flowing dark hair tied with a
                jasmine gajra. She wears a traditional white and gold saree with a richly embroidered golden blouse,
                accessorized with layered temple jewelry. She is standing near calm riverside ghats, with steps
                descending into the water. The background has the Balaji Mandir reflected in the river, with glowing
                diyas floating in the water. She is gazing slightly towards us, with a soft divine smile. The mood is
                serene, spiritual, and timeless, with warm reflections on water and natural textures captured in 8K
                detail.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 28 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/south5.png" class="book-img" alt="Prompt_28" />
            <div class="book-body">
              <h5 class="book-title">Kanchipuram Saree</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Modify my uploaded photo according to this prompt and keep my face and facial features same. A
                hyper-realistic portrait of a young South Asian woman (exact same face from uploaded image) with long,
                dark hair adorned with a jasmine gajra. She is draped in a white and gold traditional Kanchipuram saree
                with a golden full sleeve blouse, paired with intricate gold jewelry: heavy jhumkas, a temple-style
                necklace, and stacked bangles. She stands gracefully in a sunlit temple courtyard, leaning slightly
                against a carved stone pillar. In the background, the towering white Balaji Mandir gopuram rises
                majestically, framed by soft golden-hour light. The atmosphere is divine, warm, and cinematic with sharp
                details on jewelry and fabric textures.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 29 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/25th.png" class="book-img" alt="Prompt_29" />
            <div class="book-body">
              <h5 class="book-title">Radha Ji Dress</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Convert, 4k HD realistic, a stunning portrait of a young Indian woman converting her into Radha with
                long, dark, wavy hair cascading over her shoulders. She is wearing a translucent, elegant Radha ji dress
                draped over one shoulder, revealing a fitted blouse with simple elegant heavy lehenga. Flowers are
                tucked as jewelry. She is looking slightly to her right, with a soft, serene expression. I want the same
                face as uploaded, no alteration, 100 percent same. The background is a plain, blackish & bluish-toned
                wall, illuminated by a warm light source from the right, creating a distinct soft-edged shadow of
                Krishna ji's profile and hair on the wall behind her. The overall mood is retro and artistic.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 30 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/28.png" class="book-img" alt="Prompt_30" />
            <div class="book-body">
              <h5 class="book-title">Train Travel Woman</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Half slightly by lush green. Ultra-realistic cinematic travel photo, 8K. Face unchanged from reference.
                A woman, wearing sunglasses, a fitted full-sleeve pink floral blouse, pink floral saree leans out from
                the door of a moving blue Indian train calmly. She holds the train handle with her left hand, body
                extended outside. The train crosses a curved stone arch bridge over a river, surrounded by mountains.
                Warm golden-hour light, depth of field, adventurous travel mood.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 31 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/27.png" class="book-img" alt="Prompt_31" />
            <div class="book-body">
              <h5 class="book-title">Indian Woman in Gold Saree</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A warm, natural light indoor portrait of an Indian woman, seen reflected in an antique elegant wooden
                mirror. She is smiling gently, with simple glowy makeup, long dark hair, wearing a rich gold silk saree
                and with matching heavy kundan work blouse, with rich diamond jewellery. On the dresser below the
                mirror, there's a small pile of white jasmine flowers resting on a green banana leaf. The background
                shows hints of a window with natural light filtering in. The image should have a soft, slightly diffused
                look, evoking a sense of calm and elegance. Don't change my face, create a hyper-realistic full size
                portrait with the uploaded person in the same photo with no AI alteration. She wearing diamond bangles.
                Original face provide.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 32 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/bike1.png" class="book-img" alt="Prompt_32" />
            <div class="book-body">
              <h5 class="book-title">Ninja White Kawasaki (Women)</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Hyper realistic cinematic full body fashion photoshoot of the uploaded person (age 25, height 5'5) with
                the exact face and medium length wavy hairstyle. Background blur buildings and add highway road. Wear
                white oversized t-shirt, black pant and white sneakers, and add ninja white Kawasaki z900 without
                mirrors.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 33 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/29.png" class="book-img" alt="Prompt_33" />
            <div class="book-body">
              <h5 class="book-title">Lavender Blossom Twirl</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                4k HD ultra realistic, same facial face uploaded. A stunning young woman in a flowing lavender dress
                twirls gracefully under blooming cherry blossom trees. She holds a wide-brimmed straw hat with a
                lavender ribbon in one hand and wears matching lavender high heels and floral earrings. Her long dark
                hair flows naturally. The path beneath her is covered in soft pink petals, and the background is filled
                with vibrant cherry blossoms in full bloom, creating a dreamy, romantic springtime atmosphere.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 34 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/31.png" class="book-img" alt="Prompt_34" />
            <div class="book-body">
              <h5 class="book-title">South Indian Serenity</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a 4K, ultra-realistic portrait in 9:16 ratio of me with the exact same face as the uploaded image
                and body. I am wearing a light off white Tamil sari. My arms are adorned with silver oxidised bangles
                with oxidised rings, layered bangles with matching necklace. I am also wearing matching earrings. My
                little flicks flow in light breeze. My makeup is soft yet glamorous, with defined eyes and a subtle
                glossy finish. My hair open a beautiful. I am standing in front of a beautiful Tamil...
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 35 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/30.jpeg" class="book-img" alt="Prompt_35" />
            <div class="book-body">
              <h5 class="book-title">A Saree Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A young woman with her own natural face and features (keep face consistent with reference image). She is
                leaning casually on a balcony railing, smiling softly with one hand resting against her cheek. She has
                long dark hair left open, styled naturally. She is wearing a traditional pink saree with white floral
                patterns, draped elegantly, paired with a sleeveless white blouse.
                She is accessorized with large statement oxidized earrings, bangles, and a bracelet. The background
                shows lush green plants and a soft outdoor setting, giving a fresh, natural vibe. Bright daylight,
                cinematic photography, ultra-realistic, Pinterest aesthetic.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 36 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/south6.png" class="book-img" alt="Prompt_36" />
            <div class="book-body">
              <h5 class="book-title">Adorned</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a portrait of a young South Asian woman (exact face of the given image) with long, dark hair,
                gajra in the hair, wearing a traditional white and gold saree with a golden full sleeve blouse. She's
                adorned with intricate gold jewelry, including a statement necklace, jhumka earrings, and bangles. The
                woman is outdoors, leaning against a tree, with lush green foliage framing her face, and she's looking
                slightly towards us with a gentle smile. And in the background southern white Balaji Mandir.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 37 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/32.png" class="book-img" alt="Prompt_37" />
            <div class="book-body">
              <h5 class="book-title">Seoul Grunge Supercar</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Please take a photo of this face. Don't alter my face significantly. The style should be grunge-style
                analog photos from around 2025. The setting is in Seoul, Korea with a supercar. I was on the back seat,
                posing like a Korean model, with an aerial view of the interior of the car, looking at the front. I'm
                wearing a black hoodie, black baggy jeans, and Nike Air Jordan low shoes. See the body proportions from
                inside the car. The body proportions are 3/4 of the image.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 38 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/34.png" class="book-img" alt="Prompt_38" />
            <div class="book-body">
              <h5 class="book-title">Elegant Writer</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                1/2 Ultra-photorealistic 8K cinematic editorial portrait of an elegant woman writing with a fountain pen
                at a polished wooden desk, perfectly face-reference aligned with the uploaded image (100% facial
                accuracy, seamless blend). She is dressed in refined attire - fitted black turtleneck, ivory blouse or
                white gown with gold accessories - styled with statement rings, earrings, or bracelets. Backgrounds
                feature soft-focus floral arrangements (lilies, orchids, roses) that add richness.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 39 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/38.png" class="book-img" alt="Prompt_39" />
            <div class="book-body">
              <h5 class="book-title">Midnight Blue Elegance</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a full-body portrait of me wearing this elegant outfit. Keep my face natural and realistic from
                the uploaded photo. The outfit should include a deep navy blue saree with silver embroidery border and
                delicate stone work, navy and silver bangles with jhumka detail, a silver and blue gemstone necklace set
                with matching earrings, hair styled in a neat low bun with a pearl/stone hair accessory, a sparkling
                silver clutch bag, and navy block-heeled sandals.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 40 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/33.png" class="book-img" alt="Prompt_40" />
            <div class="book-body">
              <h5 class="book-title">Bengali Rose</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A cinematic, highly detailed portrait of a beautiful Bengali woman, aged 20, with light brown hair and a
                stunning, expressive gaze. She is adorned with a single vibrant red rose tucked into her hair. She is
                wearing a simple yet elegant white sari with a subtle golden border, draped gracefully.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 41 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/35.jpeg" class="book-img" alt="Prompt_41" />
            <div class="book-body">
              <h5 class="book-title">Beautiful Girl</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                High-quality editorial photo (same face as in the uploaded images) of a young woman in an elegant long
                pink dress with sheer wide sleeves. She poses gracefully by an old stone staircase, sometimes standing
                against the wall with one hand resting, while showing the open back detail of the dress. Her hair is
                open but tied back with a pink flower accessory. She kneels softly near colourful flower bouquets in an
                outdoor market street. The scene is romantic, vintage, and artistic, filled with charm and elegance.
                Keep the face as it is, no alteration. The texture of skin, fabric, and makeup is captured with
                cinematic detail, in the style of a Vogue or Harper's Bazaar cover. Ultra-realistic texture, sharp
                focus, 4K resolution, 4:9 aspect ratio, evoking bold elegance and strong contemporary allure. Vertical
                aspect ratio.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 42 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/36.png" class="book-img" alt="Prompt_42" />
            <div class="book-body">
              <h5 class="book-title">Sunny Street Style</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a natural lifestyle photo of me wearing this outfit. Keep my face realistic and natural from the
                uploaded photo. The outfit should include cropped white puff-sleeve top with light blue floral print,
                high-waisted wide-leg light blue jeans, light blue shoulder bag, white bow hair accessory, gold hoop
                earrings and layered gold necklace, light blue and white sneakers. Place me in a casual outdoor setting,
                like a sunny café, a pretty street with flowers, or a park with soft greenery. The photo should feel
                Pinterest-style, bright, aesthetic, and candid like a fashion blogger's lifestyle shoot.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 43 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/37.png" class="book-img" alt="Prompt_43" />
            <div class="book-body">
              <h5 class="book-title">Cafe Look</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a stylish lifestyle photo of me sitting in a cozy café, wearing this outfit. Keep my face natural
                and realistic from the uploaded photo. The outfit should include a fitted maroon short-sleeve top, a
                high-waisted cream midi skirt with button-down detail and tiny floral print, maroon high-heel sandals, a
                maroon bow hair accessory, gold hoop earrings, and a gold wristwatch. A structured maroon handbag.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 44 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/39.png" class="book-img" alt="Prompt_44" />
            <div class="book-body">
              <h5 class="book-title">Royal Green</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a full-body portrait of me wearing this traditional outfit. Keep my face natural and realistic
                from the uploaded photo. The outfit should include a deep green and cream lehenga with golden embroidery
                and border details, a matching green dupatta draped elegantly, heavy gold jhumka earrings, a traditional
                antique gold choker necklace, antique gold bangles, hair styled half-up with a long gold hair accessory
                cascading down the back, embroidered golden juttis (traditional footwear).
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 45 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/40.png" class="book-img" alt="Prompt_45" />
            <div class="book-body">
              <h5 class="book-title">Seductive Rider Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Young woman with long dark hair, wearing a black off-the-shoulder top, black fitted pants, and black
                boots. She is seated seductively on a sleek, black sportbike, holding a single red rose. Her gaze is
                confident and alluring. The background is a dark, moody studio with professional, dramatic lighting that
                emphasizes her form and the motorcycle's.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 46 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/41.png" class="book-img" alt="Prompt_46" />
            <div class="book-body">
              <h5 class="book-title">Classic Bollywood Noir</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Generate a black and white artistic portrait of a young woman in a plain white, sheer saree, standing
                gracefully in front of a textured wall. She has dark, wavy hair, left open and flowing around her
                shoulders. She's wearing traditional jhumka earrings. The saree is draped elegantly, revealing her
                off-shoulder blouse. The lighting is dramatic, with a strong, harsh light source creating deep shadows
                and high contrast on her face and the folds of her saree, giving a cinematic and timeless mood. The
                atmosphere is minimalist, elegant, and classic. The woman in the portrait should have the same facial
                features as the woman in Image. Pose should be dramatic style like Bollywood 90's heroine.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 47 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/42.png" class="book-img" alt="Prompt_47" />
            <div class="book-body">
              <h5 class="book-title">90s Romantic Film Vibe</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A retro, vintage-style image with a grainy yet luminous effect. The girl is draped in a mustard-yellow
                handloom cotton saree with delicate floral prints. Her silky dark brown hair flows freely, with a single
                jasmine flower tucked behind her ear. She stands by a sunlit balcony, golden rays cutting through wooden
                railings, casting dramatic patterns on her face. Her pose is wistful, as if she's caught in the middle
                of turning back, eyes full of mystery and nostalgia—straight out of a 90s romantic film.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 48 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/43.png" class="book-img" alt="Prompt_48" />
            <div class="book-body">
              <h5 class="book-title">Ethereal Glow Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                An editorial portrait where sunlight streams in from behind, illuminating floating dust particles. She
                wears a minimal ivory saree blouse, skin glowing in the halo light. Her hair is slightly messy, catching
                golden highlights. Expression is soft, dreamy, ethereal—like she's caught in a timeless cinematic
                moment.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 49 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/44.png" class="book-img" alt="Prompt_49" />
            <div class="book-body">
              <h5 class="book-title">Dreamy Nature Woman Aesthetic</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A hyper-realistic portrait of an uploaded girl face 100 percent reserved sitting in a field of lavender
                during golden hour. She is dressed in a flowing pastel sundress, with soft natural light wrapping around
                her face and hair, creating a dreamy cinematic effect.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 50 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/45.png" class="book-img" alt="Prompt_50" />
            <div class="book-body">
              <h5 class="book-title">Graceful Royal Enfield Rider</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Please include a young woman using the provided photo, ensuring her face matches exactly as in the
                original images, with no changes or slight variations; she sits gracefully on a Royal Enfield Bullet
                motorcycle with "Royal Enfield" visible on the tank, leaning slightly back with one arm resting on the
                handlebar, her expression poised and confident, adorned in her white and gold embroidered attire with
                shimmering jewelry; the background shows a night road with a row of streetlights receding into the
                distance, creating rhythm and depth; the camera is locked to the same mid-shot angle as in the reference
                photo with softened edges, highlighting her posture, refined accessories, and fabric textures; warm
                artificial lighting enhances glowing skin tones, golden jewelry, and metallic details of the bike; the
                atmosphere is commanding, stylish, and editorial with high-fashion elegance.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 51 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/46.png" class="book-img" alt="Prompt_51" />
            <div class="book-body">
              <h5 class="book-title">Retro 90s Baddie in Red Saree</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a retro, vintage-inspired image - grainy yet bright - based on the reference picture. The girl
                should be draped in a perfect red, Pinterest-style aesthetic retro saree. The vibe must capture the
                essence of a 90s movie brown-haired baddie, with wavy curls and a small flower tucked visibly into her
                hair, enhanced by a windy, romantic atmosphere. She stands against a solid wall, where deep shadows and
                dramatic contrasts add mystery and artistry to the scene, creating a moody yet enchanting cinematic
                effect. Random image.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 52 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/47.png" class="book-img" alt="Prompt_52" />
            <div class="book-body">
              <h5 class="book-title">Traditional Ensemble Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a full-body portrait of me wearing this traditional outfit. Keep my face natural and realistic
                from the uploaded photo. The outfit should include:
                A deep green and cream lehenga with golden embroidery and border details.
                A matching green dupatta draped elegantly.
                Heavy gold jhumka earrings.
                A traditional antique gold choker necklace.
                Antique gold bangles.
                Hair styled half-up with a long gold hair accessory cascading down the back.
                Embroidered golden juttis (traditional footwear).
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 53 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/48.png" class="book-img" alt="Prompt_53" />
            <div class="book-body">
              <h5 class="book-title">Urban Street Style Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Urban Street Style: A hyper-realistic portrait of an uploaded girl face 100 percent preserved leaning
                casually against a graffiti-covered wall. She wears oversized denim jeans, a cropped hoodie, and chunky
                sneakers. The gritty street background adds urban vibe.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 54 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/49.png" class="book-img" alt="Prompt_54" />
            <div class="book-body">
              <h5 class="book-title">Girl in the Rain</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A moody, grainy vintage frame in black and sepia tones. Silk saree with golden borders, drenched
                slightly by soft drizzle. Her hair, dark and silky, clings to her cheek with a small white mogra flower
                still pinned stubbornly in place. She leans against an old stone wall under an umbrella, eyes cast
                downward in a brooding, dramatic expression. The atmosphere is heavy with romance and longing, like a
                still from an old-world cinema classic.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 55 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/50.png" class="book-img" alt="Prompt_55" />
            <div class="book-body">
              <h5 class="book-title">Majestic Hair Flip on Royal Enfield</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Please include a young woman using the provided photo, ensuring her face matches exactly as in the
                original images, with no changes or slight variations; she sits on a Royal Enfield Bullet motorcycle,
                flipping her hair back gracefully with her head tilted upward captured from the exact same camera angle
                and position as the reference, her white and gold embroidered attire and ornate jewelry catching the
                light; the background is a night road softly glowing with streetlights, cinematic and realistic; the
                mid-shot framing replicates the original style with shallow depth of field focusing on her movement,
                jewelry sparkle, and fabric textures; warm artificial lighting highlights her skin tones and the
                metallic details of the bike; the atmosphere is realistic, elegant, and editorial, with magazine-like
                refinement.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 56 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/51.png" class="book-img" alt="Prompt_56" />
            <div class="book-body">
              <h5 class="book-title">Golden Hour Contemplation</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Portrait of a young woman with dramatic golden hour lighting, soft shadows cast across her face from
                foliage silhouettes, warm amber and honey-colored illumination creating striking contrast patterns on
                skin, dark background for dramatic effect, subject positioned at slight three-quarter angle looking
                contemplatively into distance, natural makeup with subtle definition, dark hair swept to one side,
                delicate gold jewelry including small hoop earrings, yellow flowers (possibly lilies or daffodils) in
                foreground creating layered depth and organic framing, professional portrait photography style, shallow
                depth of field with creamy bokeh, shot with 85mm portrait lens, cinematic lighting quality reminiscent
                of golden hour outdoor photography, warm color palette dominated by golds, ambers, and deep shadows,
                moody and contemplative atmosphere, high-end fashion photography aesthetic, natural skin tones with warm
                highlights, soft focus on background elements while maintaining sharp detail on subject's eyes and
                facial features.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 57 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/52.png" class="book-img" alt="Prompt_57" />
            <div class="book-body">
              <h5 class="book-title">Neon Night Bloom</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A cinematic photo of a woman standing waist-deep in water under vibrant neon lighting. She has long, wet
                dark hair, with a vivid red rose tucked behind her ear. The background glows with magenta, pink, and
                cyan neon light strips, reflecting off the water's surface. She wears a simple black top, and her wet
                hair clings to her shoulders. The mood is dramatic and artistic, with soft glow highlighting the rose
                and accents of water droplets on her skin. The atmosphere is mysterious and modern, evoking a sense of
                nighttime city ambiance and visual storytelling.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 58 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/27th.jpg" class="book-img" alt="Prompt_58">
            <div class="book-body">

              <h5 class="book-title">iPhone 17 Pro Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Transform this updated selfie into a premium looking bathroom selfie The
                bathroom should appear contemporary with polished tiles, good lighting and a mirror in the background,
                The person must be holding the iPhone 17 Pro Max (second picture), making the phone stand out as
                reflective, bold and high-end. The selfie should feel natural but with a touch of elegance keeping the
                focus on the person and iPhone while the background remains non-distracting.</p>
            </div>
          </div>
        </div>
        <!-- Prompt 59 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/rangoli.jpg" class="book-img" alt="Prompt_59" />
            <div class="book-body">
              <h5 class="book-title">Rangoli Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A graceful young South Indian woman smiling softly, as she sits on a traditional stone step. She is
                wearing a beautiful dark forest green saree with a subtle grey border, and a matching blouse. Her hair
                is adorned with pink and yellow flowers, and she wears traditional green bangles and an anklet. With
                focused attention, she uses white powder to meticulously draw an intricate kolam or rangoli pattern on
                the dark floor below. A small metal cup for the powder rests nearby. The setting suggests an old,
                traditional home, with textured, earthy walls and steps, captured in a photorealistic style with warm,
                ambient lighting. Keeping the same original face (99% likeness, no alteration).
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 60 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/28th.jpg" class="book-img" alt="Prompt_60" />
            <div class="book-body">
              <h5 class="book-title">Rainy Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A cinematic ultrawide, low-angle shot of a young woman (use same face as uploaded photo) standing in the
                same outdoor setting. The woman is leaning casually against a tall weathered concrete gate, surrounded
                by lush green branches and barbed wire above. The ground is wet, reflecting the rainy and misty
                atmosphere. A woman wearing a white open rolled-up sleeve cargo shirt and bell bottom jeans. Keep the
                misty forest pathway in the background with a dreamy, moody atmosphere. A vintage black car with fog
                light on matching the scene.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 61 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/29th.jpg" class="book-img" alt="Prompt_61" />
            <div class="book-body">
              <h5 class="book-title">Rainy Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a retro, vintage-inspired image - grainy yet bright - based on the reference picture. The girl
                should be draped in a perfect off white cotton saree with red polka dots on it, Pinterest-style
                aesthetic saree. The vibe must capture the essence of a 90s movie dark brown-haired baddie, with silky
                hair and a small flower tucked visibly into her hair, enhanced by a windy, romantic atmosphere. She
                stands against an old wooden door, where deep shadows and dramatic contrasts add mystery and artistry to
                the scene, creating a moody yet enchanting cinematic effect.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 62 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/30th.jpg" class="book-img" alt="Prompt_62" />
            <div class="book-body">
              <h5 class="book-title">Deepawali Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A beautiful young Indian woman in traditional festive attire, wearing a red stylish sleeveless blouse
                and a cream lehenga with bright red floral prints. She is sitting gracefully, holding a decorated brass
                thali filled with lit diyas (oil lamps) in both hands. Her head is slightly tilted, with a gentle smile
                and expressive eyes looking towards the camera. She has long wavy hair styled to one side, adorned with
                a maang tikka, earrings, and golden bangles. The background features warm glowing fairy lights, candles,
                and a blurred Radha Krishna idol, creating a devotional festive vibe. Foreground bokeh of glowing diyas
                adds depth. Cinematic photography, soft warm lighting, high detail, professional portrait style. For
                making this photo use the above photo and don't change her face it should be exact same 100%.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 63 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/31th.jpg" class="book-img" alt="Prompt_63" />
            <div class="book-body">
              <h5 class="book-title">Barbie Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Modify my uploaded photo according to this prompt and keep my face and facial features same. View, 4K HD
                realistic, a stunning portrait of a young Indian woman with the exact same face (no alteration, 100%
                identical to the uploaded reference). She has long, wavy, dark hair cascading over her shoulders. She is
                wearing a pastel pink Barbie-inspired gown with shimmery layers and a flared skirt, detailed with subtle
                floral appliqués. A single white rose is tucked behind her right ear. She is looking slightly to her
                right with a calm, dreamy smile. The background is a warm-toned beige wall, softly lit from the right,
                casting a delicate shadow of her profile and gown. The scene feels elegant, magical, and cinematic with
                a timeless Barbie-like charm.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 3 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="festivals/thiruvila.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Thiruvila Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Convert the uploaded photo into a full body Cinematic, moody night portrait of a beautiful happy young woman wearing a black shirt, and light gray baggy jeans, smart watch in one hand .she holding a large bouquet of clear, glowing LED big bobo balloons. featuring . The background is a bustling, blurred night market (bokeh) with warm streetlights
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 64 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/32th.jpg" class="book-img" alt="Prompt_64" />
            <div class="book-body">
              <h5 class="book-title">Modern Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Edit the photo to be standing casually in a modern style elevator with reflective metal walls. She is
                wearing an all black outfit: an oversized blazer and bra-length long black wavy hair, wearing
                sunglasses, and holding a cup of Starbucks take-away. Face should be similar with the image given. The
                style is elegant and edgy with a mysterious feel, the dim lighting from the ceiling neon lights creates
                subtle shadows.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 65 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/33th.jpg" class="book-img" alt="Prompt_65" />
            <div class="book-body">
              <h5 class="book-title">Saree Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Convert, 4k HD realistic, a stunning portrait of a young Indian woman with long, dark, wavy hair
                cascading over her shoulders. She is wearing a translucent, elegant pink saree draped over one shoulder,
                revealing a fitted blouse underneath. White flowers are tucked behind her right ear. She is looking
                slightly to her right, with a soft, serene expression. I want same face as I uploaded no alternation
                100% same. The background is a plain, warm-toned wall, illuminated by a warm light source from the
                right, creating a distinct, soft-edged shadow of her profile and hair on the wall behind her. The
                overall mood is retro and artistic.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 66 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/34th.jpg" class="book-img" alt="Prompt_66" />
            <div class="book-body">
              <h5 class="book-title">Saree Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a retro vintage grainy but bright image of the reference picture but draped in a perfect wine
                color Pinterest-style aesthetic retro saree. It must feel like a 90s movie long hair with a small flower
                tuck in the curls and windy environment romanticising. The girl is sitting in a garden against a solid
                blossom flower and green tree with deep shadows and contrast drama, creating a mysterious and artistic
                atmosphere. Same face no change.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 67 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/35th.jpg" class="book-img" alt="Prompt_67" />
            <div class="book-body">
              <h5 class="book-title">Looking Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Using the image create a closer black and white shot with long very hair wearing a white button up shirt
                and its holding hands in the hair looking directly at the camera. The lighting is harsh creating strong
                shadows and highlights on the wall behind.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 68 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/37th.jpg" class="book-img" alt="Prompt_68" />
            <div class="book-body">
              <h5 class="book-title">Red Saree Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Convert, 4k hd realistic, a stunning portrait of a young Indian woman with long, dark, wavy hair
                cascading over her shoulders. She is wearing a translucent, elegant red saree revealing a fitted blouse
                underneath, draped over one shoulder. White flowers are tucked behind her right ear. She is looking
                slightly to her right, with a soft, serene expression. I want the same face as I uploaded no alternation
                100 percent same. The background is a plain, warm-toned wall, illuminated by a warm.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 69 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/38th.jpg" class="book-img" alt="Prompt_69" />
            <div class="book-body">
              <h5 class="book-title">Dreamy Spotlight Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A cinematic, ultra-realistic portrait of a young woman in a full covered black outfit holding a single
                red rose. She gazes slightly upward with a dreamy, thoughtful expression. Soft circular spotlight on the
                wall behind her creates dramatic shadows and a stylish editorial mood. Ultra HD, sharp details,
                cinematic fashion photography aesthetic. Aspect ratio: 9:16 (vertical).
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 70 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/39th.jpg" class="book-img" alt="Prompt_70" />
            <div class="book-body">
              <h5 class="book-title">Sunlit Saree Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a soft, sunlit portrait of me wearing a flowing sheer yellow saree with delicate floral
                embroidery. She sits gracefully against a plain wall, bathed in warm natural light with a triangular
                patch of sunlight casting artistic shadows. She holds a vibrant bouquet of sunflowers close to her
                chest, and a small white flower is tucked behind her ear. Her gentle expression, loose hair strands
                moving slightly, and the dreamy golden glow create a serene, poetic, and romantic atmosphere.
              </p>
            </div>
          </div>
        </div>

        <!-- Prompt 71 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/40th.jpg" class="book-img" alt="Prompt_71" />
            <div class="book-body">
              <h5 class="book-title">Elegant Princess Gown Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A young woman in a formal setting is wearing an elegant pastel princess gown with a full, voluminous
                skirt. The dress has soft hues of blush pink and pale blue with delicate floral lace embroidery. She
                stands in profile view, her long, wavy brown hair styled down with a sparkly tiara on top. The bodice of
                her gown has a fitted, translucent fabric with floral detailing and half-length sleeves. Soft, warm
                studio lighting creates a distinct shadow of her figure on the wall behind, enhancing the dreamy and
                graceful atmosphere.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 72 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/41th.png" class="book-img" alt="Prompt_72" />
            <div class="book-body">
              <h5 class="book-title">Ethereal Repose</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                An ethereal close-up portrait of a woman, resting her head on an open, old-fashioned book. She has long,
                dark hair with soft bangs. Small pink-and-white sweet pea flowers are tucked behind her right ear and
                held in her right hand. She wears a light, off-white blouse with subtle lace details. The setting is a
                warmly lit window nook with soft green foliage in the

                background.

                Please keep the face same as the reference.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 73 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/42th.png" class="book-img" alt="Prompt_73" />
            <div class="book-body">
              <h5 class="book-title">Elegant Princess Gown Portrait</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Create a photo of me (take facial features from uploaded picture) She is wearing the clothes provided in

                the second picture, with dark brown hair in a classic high bun with braided details, small

                white pearls, and a

                white flower. Loose

                waves frame my face, and a few strands fall across it. I'm looking into the camera while

                walking a vintage white sedan on a red carpet. Wave her hand in the air to hello

                audience.The background is a festive night street scene with

                cheering crowds, a 'DREAMY GIRL'

                billboard, palm trees, and string lights. My face, clothes, and

                jewelry should be 100% consistent with the provided image, with no alterations or

                added, and. I want same face as I uploaded no alteration 100

                percent same.
              </p>
            </div>
          </div>
        </div>



        <!-- Prompt 74 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/43th.png" class="book-img" alt="Prompt_74" />
            <div class="book-body">
              <h5 class="book-title">Golden Afternoon Ride</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Using the face in the uploaded reference photo create a hyper-realistic candid photo of me riding a
                vintage bicycle with

                a front basket of flowers in a green summer park, sunny afternoon. She wears a light pastel with full
                sleeves dress, long dark brown wavy hair blowing in the wind, Warm golden sunlight, dreamy soft
                backlight, subtle lens flare. Vibrant park with trees, grass, and blue sky with white clouds. Shot on
                DSLR, 50mm f/1.8, size 9:16,shallow depth of field,

                creamy bokeh, natural candid style.
              </p>
            </div>
          </div>
        </div>



        <!-- Prompt 75 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/44th.png" class="book-img" alt="Prompt_75" />
            <div class="book-body">
              <h5 class="book-title">Music Mirror Selfie</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                A stylish young girl wearing a dark blue collared shirt and white pants,
                holding a smartphone to take a mirror selfie, with a vibrant collage background of various music album
                covers, song interfaces, and music graphics. The man should have a white outline effect around him,
                making him stand out from the background. The overall aesthetic should be trendy and music-focused,
                resembling a social media post.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 76 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/45th.png" class="book-img" alt="Prompt_76" />
            <div class="book-body">
              <h5 class="book-title">Studio Edge: Purpose & Path </h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Potret studio hitam putih ultra realistis, vertikal 9:16. Seorang anak muda bergaya duduk di kursi lipat
                sederhana, mengenakan blazer hitam oversized, kemeja hitam, rok panjang, dan sneakers tebal. Pose
                santai, satu tangan bertumpu di kursi, memakai kacamata hitam, ekspresi percaya diri.

                Latar belakang studio polos berwarna putih dengan pencahayaan studio lembut, bayangan halus jatuh di
                lantai sebelah kanan. Di sekitar subjek, ilustrasi doodle graffiti gambar tangan berwarna hitam, putih,

                dan oranye: kilat, garis zigzag, pusaran, panah, dan kata-kata motivasi: "PURPOSE,"

                "CREATE YOUR PATH," "FAITH," "BEAT." Ultra detail pada kulit, subjek monokrom bersih dengan sorotan

                doodle cerah. Santi wajah dengan tato yang diunggah, detail wajah, dan aksesoris konsisten. This text
                describes a very detailed request for an Al Image generator (a "prompt") fora realistic, vertical studio
                portrait with specific clothing, pose, setting, and doodle graffiti elements.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 77 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_girls_pictures/46th.png" class="book-img" alt="Prompt_77" />
            <div class="book-body">
              <h5 class="book-title">Serene Spotlight & Butterflies</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">
                Edit this photo into a young Asian woman with long dark wavy hair, wearing a light pastel blue spaghetti
                strap slip dress and clean white sneakers. She has a small white flower clip in her hair. She is sitting
                on a white floor against a plain white wall. A spotlight creates a bright circular halo behind her on

                the wall, with several dark butterfly silhouettes projected onto the wall, some within the light circle
                and some outside. She has a soft, neutral expression, looking directly at the camera. Minimalist,
                serene, and bright studio portrait. Shot with soft shadows, natural pose, slight low-angle view. Don't
                change the face too much.
              </p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <?php include("footer.php") ?>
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
  <!-- <script src="script.js"></script> -->
</body>

</html>