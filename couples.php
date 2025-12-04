<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Couples Collection | Techcess Infotech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>
  <?php
  include("Header.php")
  ?>
  <!-- Header -->
  <header class="bg-light py-4 text-center">
    <div class="container">
      <h1 class="fw-bold text-primary">Couples Prompts</h1>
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
            <img src="insta_couples_pictures/couples1.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Inspired look Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Turn this picture into prefect reality 636 without changing face features into He
                will be holding my saree pallu in his hand, dressed in a retro style with a black shirt, carrying a Dev
                Anand-inspired look. I will be in a perfect plain chiffon saree, red in color, giving a Pinteresty
                aesthetic retro vibe. Think of a 90s movie feel - dark brown wavy curly hair with a small flower tucked
                visibly into the curls, romanticizing in a windy environment. I'll be standing against a solid wall with
                deep shadows and contrast drama, creating a mysterious and artistic atmosphere. The lighting will be
                warm with golden tones, evoking a sunset or golden hour glow. The background will stay minimalistic and
                slightly textured, while my expression will be moody, calm, yet happy and introspective.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples2.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Feel Like a 90s Movie Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro vintage grainy but bright image of the reference picture but draped in
                a perfect baby pink saree with white blouse and wear jasmine hair back side for girl and blackshirt
                blackand gold borderd white dhoti for boy. It must feel like a 90s movie brown hair baddie with a small
                flower tuck visibly in the wavy curls and windy environment romanticising for girl. The girl and boy is
                standing against the solid wall deep shadows and contrast drama, creating a mysterious and artistic
                atmosphere. This boy and girl on romantic mood.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples3.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Vintage Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Bollywood retro Garba aesthetic, graihy vintage with cinematic lighting. The couple
                stands mid-Garba pose, girl in red traditional chaniya choli with intricate embroidery, dupatta flowing
                with movement. Her wavy curls frame her face, flower tucked in. The guy in white kurta with red jacket,
                holding dandiya sticks loosely while one hand rests on her waist. They lean into each other, romantic
                tension in their gaze. Behind them, a wall lit with warm golden fairy lights, deep shadows adding drama,
                moody Pinterest-style romance. nostalgic gos Bollywood vibe.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples4.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Romance Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Retro Bollywood-inspired Garba romance, cinematic gos aesthetic, grainy yet bright.
                Girl in flowing red and gold tehenga choli with mirror work, dupatta lifted in the wind, wavy hair with.
                a flower pinned in Guy in white kurta with Chinese collar and ornate jacket, dandiya sticks in hand.
                They pause mid-dance his hand around her waist, her hand on his chest, faces inches apart. Warm golden
                glow from festival lanterns, blurred crowd enchanting Pinterest-style cinematic scene. Don't forget to
                add in background, deep dramatic shadows, nostalgic retro vibe, smile on our faces.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples5.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Romance Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Retro Pinterest-style Garba scene, cinematic vintage mood. Girl in rich purple
                lehenga-choli with golden mirror work, dupatta noating in wind. Wavy brown hair. flower pinned. Guy in
                crisp white kurta with golden jacket, holding her waist. He leans in close, whispering something softly
                while she smiles, blushing. Dandiya sticks crossed in their free hands. Festive lights blurred in
                background, moody golden glow, dramatic retro vibe.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples6.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Diwali Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A couple celebrating Diwali together. The woman is wearing a royal blue lehenga with
                golden embroidery, bangles shimmering under the light, and a small bindi on her forehead. The man is in
                a maroon sherwani, standing beside her while helping her light diyas. Their smiles are warm and genuine,
                with fireworks faintly glowing in the blurred night sky behind them, giving a festive romantic charm.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples7.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Dramatic Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro, vintage-inspired image -grainy yet bright - based on the reference
                picture. The girl should be draped in a perfect blue cotton saree with small white flower prints, paired
                with a white blouse with sleeves, styled in a Pinterest- inspired aesthetic and the guy should wear a
                white kurta. The vibe must capture the essence of a 90s movie dark-brown-haired baddie, with silky hair
                and a small flower tucked visibly into her hair, enhanced by a windy, romantic atmosphere. She is
                sitting on a wooden bench as a few leaves blow in the air, while dramatic contrasts add mystery and
                artistry to the scene, creating a moody yet enchanting cinematic effect. Her pose should suggest that
                she is reading a book and the guys pose should be lying in her lap looking at her while she's reading.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples8.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Romantic effect Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro, cinematic-inspired image grainy yet luminous where the girl is draped
                in a pastel chiffon saree, slightly wet from light drizzle, clinging softly for a romantic effect. Her
                hair is loose, slightly messy from the rain, with a single jasmine flower tucked in. She should be
                standing under a vintage umbrella while leaning against an old brick wall, lost in thought. The man
                beside her holds the umbrella slightly tilted over her, his shirt damp, eyes fixed on her with a shy
                laugh, love and care. The street lamps glow warmly in the rain, casting reflections and creating a
                moody, old Bollywood love story atmosphere.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples9.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Vintage Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro, cinematic-inspired image - grainy, moody, and soft where the girl is
                in a deep maroon saree with gold detailing, styled with long wavy hair and a jasmine gajra. She sits in
                an old single-screen cinema hall, the red velvet seats around her glowing faintly in projector light.
                The man, in a classic black shirt, sits beside her, leaning slightly closer as if sharing popcorn, their
                hands brushing. The beam of the projector cuts through cigarette smoke in the air, creating a dramatic
                yet intimate atmosphere, evoking the nostalgia of

                a secret vintage date night.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples10.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Rooftop Romantic Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro, cinematic-inspired image - grainy and golden - where the girl is
                dressed in a mustard yellow saree with a deep border,hair loose and flowing with a rose tucked behind
                her ear. She stands on a rooftop terrace at golden hour, the wind catching her saree pallu dramatically.
                The man is in a vintage-style open shirt, leaning against the railing, gazing at her with a subtle
                smile. The skyline behind them glows orange, while pigeons fly across, adding movement. The mood should
                feel carefree yet deeply romantic, like a 70s movie love montage.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples11.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Golden Tones Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro vintage grainy but bright image of the reference picture but draped in
                a perfect brown Pinteresty aesthetic retro saree for girl and suite for boy. It must feel like a 90s
                movie black hair baddie with a small flower tuck visibly in long wavy hair and romanticising windy
                environment. The girl and boy standing against a solid wall deep shadows and contrast drama, creating a
                mysterious and artistic atmosphere where the lighting is warm with a golden tones of evoking a sunset or
                golden hour glow. The background is minimalist and slightly textured the expression on her face is
                moody, calm yet happy and introspective.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples12.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Traditional Kerala Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A romantic couple [ use uploaded photo as face reference] sitting on ancient stone
                steps beside a calm green pond, dressed in traditional Kerala attire. The man wears a green shirt with a
                white mundu with golden border, and the woman wears a green blouse with a white Kerala saree with golden
                border. They sit close together with bare feet touching the water, smiling warmly as the woman points
                into the distance. Their reflection is visible in the still pond. The background has mossy stone walls
                and greenery, giving a rustic and cultural Kerala temple tank atmosphere. Natural lighting, cinematic,
                soft tones, and highly detailed realistic 622 photography style in 8k resolution with 100 percent face
                accuracy.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples13.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Wall With a Relaxed Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Ultra-realistic full-body fashion portrait of a young man and his beautiful
                girlfriend standing against a large, modern, minimalistic background with a giant abstract white and
                black number 'A' design. The young man is leaning slightly against the wall with a relaxed posture,
                medium-length voluminous wavy black hair. trimmed beard, and a confident yet casual smile. He is wearing
                an all Mack casual athleisure outfit: relaxed-fit black sweatshirt, black jogger pants, and stylish
                black and white mixed sneakers. His beautiful girlfriend stands beside him. facing slightly towards him.
                laughing naturally. She is wearing a fashionable outfit (stylish and modern). with trendy sunglasses
                covering her face, exuding a chic and confident vibe. The scene captures a candid, joyful interaction
                between the couple, urban fashion style, soft natural lighting, cinematic A 4K.</p>
            </div>
          </div>
        </div>








        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples14.png " class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Romantic Couple Sitting Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Creat a vintage scene of romantic couple sitting in chair and table white
                coloured.man wearing black shirt and off white trouser women with off white anarkali and shawl on her
                head covering hair.women laying man's shoulder.red rose vase on the table.brown coffee mug books details
                on the table carpet under the table reflecting sunlight to the plain wall a light wind through the
                curtain of the window.make a vintage scene of couple love moment.dont change the facial details of
                character.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples15.png " class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Peaceful Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A young couple sitting inside a bus, looking peaceful and affectionate. The girl,
                with long black wavy hair, is wearing a blue patterned dress and is resting her head on the boy's
                shoulder with her eyes closed. The boy, with short dark hair, is wearing a green open shirt over a brown
                t-shirt and has a gentle smile on his face. They are holding hands warmly, showing closeness and
                comfort. The bus seats have red and yellow covers, and sunlight is softly entering through the windows,
                giving a warm and calm atmosphere.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples16.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Moody Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a retro, vintage-inspired image grainy yet bright - based on the reference
                picture. The girl should be draped in a perfect purple chiffon, Pinterest-style aesthetic saree. The
                vibe must capture the essence of a 90s movie dark-brown-haired baddie, with silky hair and a small
                flower tucked visibly into her hair, enhanced by a windy, romantic atmosphere. She is standing against a
                wall with the shadow of a tree, where deep shadows and dramatic contrasts add mystery and artistry to
                the scene, creating a moody yet enchanting cinematic effect. Her pose should suggest that she is
                adjusting her hair. And the boy must wear black shirt with suitable pants add watch he must be
                behind the girl.
              </p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples17.png " class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Nightlife Aesthetics Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A stylish couple photographed at night against a backdrop of blurred city lights. The
                man same fair face in image, same hairs in pic wears a fitted black leather jacket with dark jeans,
                while the woman is in a sequined mini dress with strappy heels. She rests her head on his shoulder while
                he holds her waist. The photo is taken with a shallow depth of field, making the glowing bokeh lights
                pop in the background. The portrait feels glamorous and cinematic, perfect for Instagram
                nightlife aesthetics.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples18.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Hollywood Glamour Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A dramatic black-and-white portrait of the couple in formal evening wear. The man,,
                same face features in image, same hairs, wears a classic tailored tuxedo, while the woman, same face
                features in image, is in a sleek floor-length gown with open back and statement earrings. They stand
                close, with his arm around her waist and her hand on his est, both looking directly at the camera with
                serious expressions. The background is a blurred grand staircase, giving the vibe of old-Hollywood
                glamour. High contrast lighting emphasizes their features.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples19.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Wooden Boat Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a 9:16 retro vintage-inspired image that is grainy yet bright, based on the
                reference picture. The woman should be wearing a Pinterest-aesthetic white kurta with a modest cut and a
                red shawl draped gracefully, styled in a way that refects Muslim elegance. The man should be wearing a
                black kurta with a Pinterest-style collar, giving a classic retro look. The vibe must capture the
                essence of a 90s movie, with the woman's wavy curls softly peeking out from under a loosely styled
                hijab, enhanced by a windy, romantic atmosphere. Both of them are sitting in a wooden boat, and the
                woman is holding a few water lilies in her hands. Deep shadows and dramatic contrast should add mystery
                and artistry to the scene, creating a moody yet cinematic efect. Their faces should be the same as in
                the reference image, and both of them should be looking at the camera and smiling.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples20.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Dandiya Dance Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Ultra hyper-realistic 4K cinematic photo of an 20-year-old slim boy and girl, same
                reference faces, wearing red mirror-work chaniya choli and red embroidered kurta with mirror jacket.
                They are dancing Garba with dandiya sticks, boy spinning the girl, both facing the camera with joyful
                smiles, colorful festive lights and cinematic bokeh in the background.</p>
            </div>
          </div>
        </div>
        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="festivals/navarathri3.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Navarathri Couples Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">create an ultra-realistic, close-up scene showing only the upper bodies (waist-up) of
                a young man and a woman in a soft, intimate garba dance moment. the young man should look exactly like
                the reference image – same face, hairstyle, and traditional embroidered garba outfit, holding dandiya
                sticks. beside him stands a young woman in a colorful traditional garba dress with mirror work, also
                holding dandiya sticks in one hand. she gently rests her head on the man's shoulder while the man softly
                places his head over hers, showing a sweet and caring gesture. both are smiling softly, radiating warmth
                and happiness. the atmosphere should feel romantic yet subtle, full of festive energy. the background is
                softly blurred, filled with colorful fairy lights to maintain the navratri vibe, while the camera angle
                is focused closely at chest-to-head level, capturing only the two of them with emotional clarity and
                soft lighting.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples21.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Lovers Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Vertical studio photoshoot of a couple sitting on wooden chairs, holding a "LOVERS
                DAY 14-02-2026" board.
                Captured at eye-level angle, straight-on framing.
                The couple leans slightly forward, wearing sunglasses with a playful-serious expression. Soft front
                lighting using studio softboxes, evenly illuminating their faces without harsh shadows. Minimalist plain
                white background, clean studio setup with elegant and modern atmosphere.
                Natural pastel color grading with warm beige and cream tones, sharp focus, no blur. Replace both faces
                with the ones from the uploaded photo (keep exact face details, hairstyles, accessories, and natural
                expressions).
                Keep the outfits, hair, and accessories from the uploaded photo exactly as they are. Maintain realistic
                skin texture, photorealistic style.
                Ratio: 9:16.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples22.png" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">lift Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Keep the original facial details from the reference photo without altering their
                features. A photo of two young people inside a small photo booth room with plain gray walls and a wooden
                brown floor. They are standing side by side with their hands behind their backs, leaning slightly
                forward, tilting their heads closer together, and smiling naturally. Captured in a wide angle/fisheye
                style with curved wall effect, soft natural lighting, and a realistic, natural look.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/ninetysix.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">96 Movie Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Photorealistic cinematic shot of a man and woman(from uploaded image) walking on the middle of the empty road at flyover bridge with street lights both ends of bridge at night time. The woman wears a mustard yellow cotton long kurta with subtle stitch detailing, denim ice blue straight pants, and a mid sky blue dupatta with
                white abstract, linear shapes, on a solid blue background, folded and draped around the neck, both ends hang down in the front from the
                shoulders(like scarf). She has small stud earrings, thin gold bangle on wrist, white ballat flats, a thin gold chain with a tiny circular pendant, neatly tied di, natural makeup. The man wears a light grey cotton white logo, dark beige sand-toned cargo pants, a black dial and beige strap wristwatch, tan colour sneakers, and a thin black thread(short length) with a square shaped green pendant. They walking together with slight distance. The woman is looking towards the man, while the man is looking straight ahead, this can be interpreted as her being more focused on their interaction, while he is more focused on their path forward, soft diffused warm lighting at night time, shallow depth of field, blurred background and Bokeh effect from street lights, cinematic and intimate romantic mood. Note: Faces should match exactly the same.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples23.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Romantic Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Romantic couple photoshoot at sunset, with a creative double-exposure effect. The main focus is on the couple standing close together, facing each other with foreheads touching, eyes closed, expressing deep love and intimacy. The man has a neatly trimmed beard and short hair, wearing a stylish black suit jacket with intricate white floral embroidery, while the woman has long flowing black hair and wears a sleeveless elegant black gown. Behind them, the warm orange sunset glows softly, with the sun setting near the horizon. The lower part of the composition shows a full-body portrait of the couple standing back to
                back, the man with hands folded in front and the woman with her gown flowing dramatically across the ground, adding a sense of elegance and grandeur. The overall mood is cinematic, warm, romantic, and emotional, with a perfectly blended double-exposure artistic style face as I uploaded no alternation 10O.</p>
            </div>
          </div>
        </div>




        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/deepawalicouple1.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Deepawali Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Ultra-realistic 8K DSLR Happy Diwali rooftop portrait of the same young Indian couple (faces, hairstyles, and features must remain 100% identical to the uploaded reference photos, no changes. Do not alter or replace faces in any way. Only outfit, pose, and background should be adjusted). The young woman is wearing a modern Indo-western festive outfit - a sleeveless crop top paired with a flowy long skirt and a light dupatta draped elegantly over one shoulder, accessorized with delicate earrings and bangles. The young man is dressed in a cream-white kurta with subtle golden embroidery and a round black smartwatch. Both are captured waist-up, standing close together, holding a decorated brass diya plate (thali) with glowing diyas in their hands. They are facing the camera directly, smiling warmly with joyful festive expressions. The rooftop terrace is beautifully decorated with rows of diyas along the railing, marigold garlands, fairy lights, and colorful lanterns. The background glows with blurred fireworks in the Jaipur night sky and soft cinematic bokeh of festive lights. Cinematic shallow depth of field, dreamy golden tones, ultra-realistic skin textures, professional DSLR framing, hyper-detailed 8K sharpness. Reminder: Both faces must remain exactly identical to the reference images, no changes allowed.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/deepawalicouple2.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Deepawali Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Ultra-realistic 8K DSLR festive portrait of the same young Indian couple (faces, hairstyles, and features must remain 100% identical to the uploaded reference photos, no changes). Captured from a slightly different camera angle on a beautifully decorated Indian rooftop terrace glowing with fairy lights, rows of diyas, and a soft blurred city background with fireworks in the distance. The boy (20, slim fit, South Asian) is dressed in a royal golden embroidered kurta with churidar, smiling warmly. The girl wears a matching golden lehenga with shimmering embroidery, festive hairstyle, maang tikka, earrings, and bangles.Both are holding a sky lantern together in their hands, looking up with bright happy expressions as the golden glow of diyas and lanterns softly lights their faces. Sky lanterns float in the background, adding dreamy cinematic vibes.
                Cinematic shallow depth of field, warm golden tones, sparkling festive highlights, ultra-realistic skin textures, hyper-detailed photorealism. Professional DSLR framing, 8K sharpness.
                Text overlay at the bottom is "HAPPY DIWALI".</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples26.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Couples Shoot Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Flash photography, ultra-realistic cinematic beach portrait at twilight. The scene captures a couple of barefoot figures standing gracefully on the wet shoreline, posed in a standing position with faces turned to one side, her long soft curly hair and A flowing silk dress pools elegantly around, catching the soft reflections of the sand and water. Husband hugging wife from behind. The fading daylight creates a moody bluish tone, while subtle flash highlights the subject's form, expression, and textures of fabric, skin, and sand. Looking towards the camera. Keep the faces the same as the reference picture.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples24.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Macho song Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a high-quality 4K cinematic image set in a sunny daytime urban scene, inspired by the vibe of the "Maacho" song from Mersal. The setting should resemble cities like Gdańsk, Poznań, or Rzeszów in Poland, or Skopje, North Macedonia, with classic buildings on both sides of the street. In the foreground, the woman is walking ahead happily with a bright smile and her arms open in joy. She is wearing a yellow cap and a light blue denim crop shirt with subtle white polka dots and rolled-up sleeves. Pair this with white jeans and grey shoes. Her long brown hair is left open and free-flowing, enhancing the cheerful and breezy atmosphere. I am walking just behind her, smiling and looking at her fondly. I'm wearing a long-sleeve white t-shirt with black stripes and the sleeves casually rolled up. Over it, I have an unbuttoned, sleeveless light blue denim hoodie shirt with the hood resting on my back. I'm also wearing light blue skinny-fit denim jeans and grey shoes. On my right wrist, there's a black watch and a silver bangle A white pigeon is perched on my right hand. In the background, there are a few people walking along the street, and some are tossing red rose petals into the air, adding a romantic and festive vibe to the scene. Please ensure that our facial features are an exact match to the uploaded references, and the overall image should have a cinematic tone with vibrant colors and clear lighting.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples25.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Couples Shoot Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Flash photography captures a stunning, ultra-realistic cinematic beach couple portrait at twilight. The scene features a couple of barefoot figures elegantly lying on the wet shoreline. Her loose curly hair is slightly damp, and her earrings and flowing dress pool gracefully around her, reflecting the soft hues of the sand and water nearby. Guy is wearing a white shirt and lying beside her holding hands. The camera angle is positioned above them. The fading daylight creates a moody bluish tone, while subtle flash highlights enhance the subject's form, expression, and texture of fabric, skin, and sand. Both poshing toward the camera, and it's important to maintain the same facial features as in the reference picture.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples35.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Trending Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a cinematic night-time portrait of the couple in the reference image as they sitting together outdoors, softly lit against a dark background with blurred city lights glowing in the distance. The boy and girl are facing each other closely, sharing an intimate moment, with natural expressions that look candid and realistic. The details are sharp and clear, with warm tones that highlight their faces. Ultra HD 8K resolution, realistic, and natural like a photo clicked on a camera.</p>
            </div>
          </div>
        </div>










        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples27.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Couples Shoot Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A romantic couple sits together in a snowy winter forest. The woman is on the man's lap, and they embrace lovingly. Soft snowflakes fall around them, and the snow-covered trees and glowing blue flowers create a serene and dreamy atmosphere. The scene is shot with cinematic photography, natural light, and high detail, creating a cozy and romantic mood.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples33.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Trending Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a bright outdoor portrait of a young couple in the reference pic as they posing together with a cheerful vibe. The boy is wearing a crisp white kurta and black sunglasses, smiling confidently while holding a phone in one hand. The girl stands close beside him, dressed in a purple saree with silver stripes, accessorized with simple bangles, and smiling softly. Behind them are green potted plants against a light blue wall, giving the scene a fresh and natural background. The overall mood is warm, romantic, and joyful. Ultra HD 8K resolution, realistic and cinematic style.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples40.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title"> Couples Shoot Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Use same face as uploaded in refference image. 100 percent same no alternation. A romantic portrait of a 20-year-old young couple sitting on a large tree branch against a nighttime backdrop with a full moor. The girl is 18 years old, wearing a traditional blue dress with white embroidery and a long braid, while the boy is dressed in a white kurta pajama. The boy has a fair skin tone, a slim body, a lightly trimmed beard, and trendy messy haircut. The image is full body, captured from an ultra low angle, with soft, diffused lighting illuminating the scene, creating a dreamy, gentle mood. The background is deep blue suggesting a starlit sky. The image is 8K, hyper-realistic, and full display format.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples28.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Couples Shoot Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A serene and artistic portrait of a young Indian couple sitting gracefully in a wooden boat on a lotus filled lake during golden hour. The woman (face preserved exactly from reference) is dressed in a traditional white saree with a golden border, adorned with golden bangles, earrings, and a small black bindi. Her hair is styled with flowers at the back, and she touches her face gently with a calm, poised expression. Beside her, the man (face preserved exactly from reference) wears a simple cream kurta with golden detailing, sitting close with one hand resting lightly on the edge of the boat as he gazes warmly at her. The soft golden sunlight bathes the lotus filled lake, creating a dreamy, romantic atmosphere. Ultra high resolution (3024x5376+). Ratio 9:16.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples29.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Couples Shoot Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Merge the two provided images-one of the girl and one of the man-so that it looks like both are hugging each other. The final composition should have a retro, vintage, grainy yet bright Pinterest aesthetic. The atmosphere should feel windy, dreamy, and blessed, as if the God is lovingly giving blessings to the girl The girl must look happy and smiling, wearing a Pinterest style brown saree with a vintage effect.The man must also appear happy and smiling, radiating warmth and blessings Both are standing against a solid wall deep shadows and contrast drama, creating a mysterious anartistic atmosphere where the lighting is warm with a golden tones of evoking a sunset or golden hour glow. Make sure both of their eyes is closed. The background is minimalist and slightly textured the expression on her face is moody, calm yet happy and introspective.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/photoframe.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Photo Frame Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">A realistic polaroid instant photograph of me and the boy together in a cute pose keep our faces unchanged and natural exactly as in the original photo change the background to soft white curtains make it look like an ordinary snapshot, not staged or overly polished Add a slight blur and a consistent flash effect to create authenticity. Ensure natural lightning, causal clothing and allow subtile imperfections such as small shadows or grain so it resembles an everyday photo taken quickly. Keep the original expressions and skin tones perfectly intact. Avoid any heavy editing filters or over smoothing.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples37.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">1940's Romantic Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable"> Create a monochrome, black-and-white cinematic image - emotional and grainy. The girl should be draped in a plain black saree with a puff-sleeve blouse, a neat bun, and a small indi. The guy should be in a vintage suit with fedora hat. 96 TI stand at a railway platform with steam rising from a train. The girl looks back over her shoulder while walking away, the guy extending his hand as if stopping her.</p>
            </div>
          </div>
        </div>

        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples30.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Trending Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a cinematic ultra realistic image of a 20 year old slime fit boy and girl stand on road at a cafe and wear a white lose tshirt and white cargo pant with luxury white watch and white frame sunglasses with holding a coffee or another hand in hair. Baddie hairstyle and looks in camera white avanti car park in background and a tree of flowers face 100% match from uploaded image.hd sharpen image ultra realistic resolution and windy environment.mild smile on face.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples31.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Trending Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Take a photo taken with a Polaroid camera. The photo should look like an ordinary photograph, without an explicit subject or property. The photo should have a slight blur and a consistent light source, like a flash from a dark room, scattered throughout the photo. Don't change the face. Change the background behind those two people with white curtains. With that boy and me make a cute poses.</p>
            </div>
          </div>
        </div>


        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples32.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Trending Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Ultra HD 8K resolution, a natural outdoor photo of a couple standing under a blooming cherry blossom tree. The background has soft pink flowers filling the branches, with warm sunlight filtering through. The girl is wearing a light floral printed dress with a soft dupatta, her long hair flowing naturally, and she stands gracefully with her eyes closed and a smile. The boy is wearing a dark green traditional kurta with golden patterns, standing close to her and gently placing a pink flower in her hair. The scene looks cinematic, realistic, and captured like a candid moment from real life.</p>
            </div>
          </div>
        </div>




        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples40.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title"> Couples Shoot Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Use same face as uploaded in refference image. 100 percent same no alternation. Ultra realistic fantasy-style Karwa Chauth evening in a misty forest clearing, 20-year-old slim boy in moss-greer Indo-western jacket with bronze embroidery, 18-year-old girl in flowy pastel pink gown with Indian jewelry, moonlight filtering through trees, couple holding hands with glowing diyas floating on the ground, magical cinematic tone, dreamy 8K realism.</p>
            </div>
          </div>
        </div>





        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples34.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">Trending Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create a sweet, natural daytime portrait of the couple in the reference pic as they standing together in front of a vibrant wall of blooming pink flowers. They are standing close, with her resting her head gently on his shoulder while holding his arm, both of us looking happy and relaxed. He is wearing a casual Gray t-shirt with black baggy jeans, while she is dressed in a beautiful light pink traditional outfit with a matching dupatta, looking elegant and graceful. The bright flowers in the background add a colorful, romantic touch, making the photo look candid, realistic, and naturally captured like a real outdoor moment. Ultra realistic, high quality, DSLR photography style, soft natural lighting.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples36.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title">1940's Romantic Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable"> Create a retro sepia-toned photograph - cinematic and timeless. The girl should be in a pink pastel chiffon saree with pearls, vintage sunglasses, and an umbrella. The guy should be in suspenders with a cap.They walk down an old cobblestone street holding hands, as if captured in a 1940s city romance.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples38.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title"> Engagement Post Prompt</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Ultra realistic cinematic full frame wide photo of a young man, (5'5", slim-fit body), with the exact same face and hairstyle as the uploaded image, including matching nose, eyes, cheeks, and eyebrows. and woman outdoors in a rustic setting. The woman is sitting slightly sideways, wearing a traditional embroidered outfit with detailed patterns, jewelry,and rings, looking calmly to the side with a soft smile. The man is standing beside her, facing her with a composed expression, wearing a dark traditional outfit and an embroidered shawl draped over his shoulder. Their posture is natural and relaxed, with subtle emotional connection. Background shows a brick wall, scattered leaves, and greenery, softly blurred. Natural daylight, smooth cinematic tones, not overly sharp, full frame wide composition.</p>
            </div>
          </div>
        </div>



        <!-- Prompt 6 -->
        <div class="col-md-4 prompt-item">
          <div class="book-card">
            <img src="insta_couples_pictures/couples42.jpg" class="book-img" alt="Prompt 6">
            <div class="book-body">
              <h5 class="book-title"> Candid Night-Time Selfie</h5>
              <button class="copy-btn" onclick="copyText(this)">Copy</button>
              <p class="book-text scrollable">Create image of A cute 20 year old Indian young couple taking a night-time selfie outdoors. The boy is wearing a white and white check shirt and smiling while hugging the girl from behind. The girl is in a white puff-sleeve dress, eyes closed, smiling happily. They are standing near green plants with small lights, and a red heart emoji in glow is above them in the dark background. Bright and candid romantic moment, natural lighting with a flash.</p>
            </div>
          </div>
        </div>












































      </div>
    </div>
  </section>

  <?php
  include("Footer.php")
  ?>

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