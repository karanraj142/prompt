<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Us - Prompt Collection</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-dark: #565449;
      --accent-light: #D8CFBC;
      --card-bg: #f7f7fb;
      --text-dark: #22223b;
      --white: #fff;
      --button-shadow: #a29383;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--white);
      color: var(--text-dark);
      margin: 0;
      padding: 0;
      min-height: 100vh;
      transition: background 0.6s;
    }

    .about {
      margin: 48px auto 42px auto;
      background: linear-gradient(105deg, var(--accent-light) 84%, #fffef6 100%);
      border-radius: 22px;
      box-shadow: 0 7px 28px 0 rgba(86, 84, 73, 0.13);
      padding: 36px 20px 30px 20px;
      max-width: 850px;
      position: relative;
    }

    /* .about-inner { display: flex; align-items: center; gap: 42px; flex-wrap: wrap; } */
    /* .about-content { flex: 1 1 290px; } .about-content h2 { color: var(--primary-dark); font-size: 2rem; font-weight: 900; margin-bottom: 18px; letter-spacing: 1px; } .about-content h3 { color: var(--primary-dark); font-size: 20px; font-weight: 900; margin-bottom: 18px; letter-spacing: 1px; } .about-content ul { color: #473f33; padding-left: 19px; font-size: 1.09rem; margin: 16px 0 18px 0; } .about-content p { font-size: 1.13rem; color: #453e3d; line-height: 1.7; } .about-content button { box-shadow:2px 1px 20px black ; color:#453e3d; font-weight:900 } .about-visual { flex: 0 0 230px; display: flex; align-items: center; justify-content: center; /* } */
    .about-visual img {
      border-radius: 12px;
      box-shadow: 0 6px 25px #56544922;
      width: 100%;
      max-width: 230px;
    }

    /* @media (max-width: 900px) { .about-inner { flex-direction: column; gap: 20px; align-items: stretch; } .about-visual { justify-content: left; } } */
  </style>
</head>

<body>
  <?php
  include("Header.php")
  ?>
  <div
    style="max-width:900px; margin:32px auto; background:#fff; border-radius:12px; box-shadow:0 6px 20px rgba(86,84,73,0.09); padding:40px;">
    <!-- Intro Section -->
    <header style="text-align:center;">
      <h1 style="color:#565449; margin-bottom:10px;">About Us</h1>
      <p style="font-size:18px; color:#565449;">
        Welcome to <strong>Prompt Website</strong> – creative hub for high-quality prompts!
      </p>
      <p>
        We collect, organize, and share powerful prompts designed to spark ideas, boost productivity, and unlock
        creativity. Whether a writer, student, developer, or explorer, our curated prompt collection helps you think
        differently and get inspired.
      </p>
    </header>

    <!-- Our Story -->
    <section style="margin:36px 0;">
      <h2 style="color:#565449;">Our Story</h2>
      <p>
        Founded with a passion for innovation, <strong>Prompt Website</strong> began as a small project to break
        creative blocks. Inspired by real needs in writing, coding, and learning communities, the team set out to make
        creativity accessible to all. Overcoming resource constraints and technical hurdles, we launched a comprehensive
        library that now serves thousands of users every month.
      </p>
    </section>

    <!-- Mission Section -->
    <section style="margin-bottom:36px;">
      <h2 style="color:#565449;">Our Mission & Values</h2>
      <ul style="padding-left:22px; line-height:1.8; color:#565449;">
        <li>✨ Make creativity accessible to everyone</li>
        <li>✨ Provide easy-to-use prompts for every need</li>
        <li>✨ Build a growing, welcoming community of idea-seekers</li>
      </ul>
      <p>
        Every prompt and product reflects our core belief: inspiration should be effortless, fun, and open to all.
      </p>
    </section>

    <!-- Services / What We Do -->
    <section style="margin-bottom:36px;">
      <h2 style="color:#565449;">What We Do</h2>
      <ul style="padding-left:22px;">
        <li>Curate diverse, high-quality prompts for creative professionals, students, developers, and business teams
        </li>
        <li>Organize prompts into clear categories for easier discovery</li>
        <li>Offer regular updates and new collections for trending topics and seasonal themes</li>
        <li>Guide users on using prompts to overcome challenges and boost skills</li>
      </ul>
    </section>

    <!-- Social Proof / Testimonials -->
    <section style="margin-bottom:36px; background:#D8CFBC; padding:22px; border-radius:8px;">
      <h2 style="color:#565449;">What Users Say</h2>
      <blockquote style="margin:12px 0; font-style:italic;">
        "This site helped me finish my novel and break creative blocks. Love the variety of prompts!" .
      </blockquote>
      <blockquote style="margin:12px 0; font-style:italic;">
        "As a teacher, my students now look forward to writing assignments. Thank you for these inspiring prompts!" .
      </blockquote>
    </section>

    
    <!-- Team Section -->
    <section class="about">
      <div class="about-content">
        <div class="text-center mb-12">
          <h2>Meet Our Team</h2>
        </div>
       



          <div class="about-visual">
            <center><img src="meet_img/hari.jpg" alt="Hari" class="w-full h-64 object-cover object-top" /> </center>
          </div>
          <div>
              <div class="about-content">
              <center>
                <h3 class="text-xl font-semibold text-primary mb-3">Hari</h3>
                <p class="text-primary font-medium mb-3">UI/UX Designer</p>
                <p class="text-secondary text-sm mb-4"> Crafts clean, user-friendly designs for the application. Focuses on intuitive layouts and smooth user experiences </p>
              </center>
            </div>
          </div>
        </div>
        <div class="about-visual">
          <center><img src="meet_img/pencil.png" alt="Hari" class="w-full h-64 object-cover object-top" /> </center>
        </div>
        <div>
          <div class="about-content">
            <center>
              <h3 class="text-xl font-semibold text-primary mb-3">Karan</h3>
              <p class="text-primary font-medium mb-3">Backend Developer</p>
              <p class="text-secondary text-sm mb-4"> Handles server-side APIs, database integration, and security. Ensures the system runs smoothly and efficiently </p>
            </center>
          </div>
          <div class="about-visual">
            <center><img src="meet_img/aathi.png" alt="Hari" class="w-full h-64 object-cover object-top" /></center>
          </div>
          <div>
            <div class="about-content">
              <center>
                <h3 class="text-xl font-semibold text-primary mb-3">Aathi Prakash</h3>
                <p class="text-primary font-medium mb-3">QA & Testing Lead</p>
                <p class="text-secondary text-sm mb-4"> Responsible for testing modules, debugging, and quality assurance. Makes sure every feature works as intended </p>
              </center>
            </div> <!-- You can add more team members as above -->
          </div>
        </div>
    </section>
    <!-- Call to Action -->
    <section style="text-align:center; margin-bottom:24px;">
      <h2 style="color:#565449;">Ready to Get Inspired?</h2>
      <p>Start exploring our prompt library and unlock new creative possibilities today!</p>
      <a href="index.php"
        style="display:inline-block; background:#565449; color:#EDE4F0; padding:10px 28px; border-radius:6px; font-size:17px; text-decoration:none;">Explore
        Now</a>
    </section>
  </div>
  <center><?php
          // include("count.php");
          include("Footer.php");

          ?></center>
</body>

</html>