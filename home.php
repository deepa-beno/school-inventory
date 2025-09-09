<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ABC School</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      line-height: 1.6;
      color: #333;
    }

    /* Header */
    header {
      background: #004080;
      color: #fff;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      margin: 0;
    }
    nav a {
      color: #fff;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
    }
    nav a:hover {
      text-decoration: underline;
    }

    /* Hero Section */
    .hero {
      background: url('https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=60') no-repeat center center/cover;
      height: 80vh;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
    }
    .hero h2 {
      font-size: 3rem;
      background: rgba(0,0,0,0.5);
      padding: 20px;
      border-radius: 10px;
    }

    /* About Us */
    .about, .vision-mission, .gallery, .contact {
      padding: 50px 20px;
      max-width: 1100px;
      margin: auto;
    }
    .about h2, .vision-mission h2, .gallery h2, .contact h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #004080;
    }

    /* Vision Mission */
    .vm-cards {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    .card {
      background: #f4f4f4;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    /* Gallery */
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 15px;
    }
    .gallery-grid img {
      width: 100%;
      border-radius: 10px;
    }

    /* Contact */
    .contact-info {
      text-align: center;
      line-height: 2;
    }

    /* Footer */
    footer {
      background: #004080;
      color: white;
      text-align: center;
      padding: 15px;
    }

    @media(max-width: 768px) {
      .vm-cards {
        grid-template-columns: 1fr;
      }
      .hero h2 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <h1>ABC School</h1>
    <nav>
         <p style="color:aliceblue; margin-right:0%;" >Today: <?php echo date("d M Y"); ?>
                <span id="time"></span>
                </p>
      <a href="#">Home</a>
      <a href="#about">About</a>
      <a href="#vision">Vision & Mission</a>
      <a href="#gallery">Gallery</a>
      <a href="#contact">Contact</a>
      <a href="dashboard.php">Dashboard</a>

    </nav>
  </header>

  <!-- Hero -->
  <section class="hero">
    <h2>Welcome to ABC School – A Place to Learn & Grow</h2>
  </section>

  <!-- About Us -->
  <section class="about" id="about">
    <h2>About Us</h2>
    <p>
      ABC School is dedicated to providing quality education and holistic development for students. 
      With experienced teachers, modern classrooms, and a focus on extracurricular activities, 
      we aim to shape responsible and successful citizens.
    </p>
  </section>

  <!-- Vision & Mission -->
  <section class="vision-mission" id="vision">
    <h2>Our Vision & Mission</h2>
    <div class="vm-cards">
      <div class="card">
        <h3>Vision</h3>
        <p>To be a leading school that nurtures creativity, knowledge, and values to prepare students for a bright future.</p>
      </div>
      <div class="card">
        <h3>Mission</h3>
        <p>To provide a supportive environment that encourages learning, innovation, and personal growth while instilling discipline and respect.</p>
      </div>
    </div>
  </section>

  <!-- Gallery -->
  <section class="gallery" id="gallery">
    <h2>School Life</h2>
    <div class="gallery-grid">
      <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="classroom">
      <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="students">
      <img src="https://images.unsplash.com/photo-1596495577886-d920f1fb7238?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="library">
    </div>
  </section>

  <!-- Contact -->
  <section class="contact" id="contact">
    <h2>Contact Us</h2>
    <div class="contact-info">
      <p><strong>Address:</strong> No.123, Main Road, City, Country</p>
      <p><strong>Phone:</strong> +94 77 123 4567</p>
      <p><strong>Email:</strong> info@abcschool.com</p>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 ABC School. All Rights Reserved.</p>
  </footer>

   <script>
function updateTime() {
    let now = new Date();
    let hours = now.getHours().toString().padStart(2, '0');
    let minutes = now.getMinutes().toString().padStart(2, '0');
    let seconds = now.getSeconds().toString().padStart(2, '0');
    let currentTime = hours + ":" + minutes + ":" + seconds;
    document.getElementById("time").textContent = currentTime;
}

// Update every 1 second
setInterval(updateTime, 1000);

// First load
updateTime();
</script>

</body>
</html>
