<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Welcome to Valet AI System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-blue: #4A90E2;
      --dark-blue: #2C5F9C;
      --light-grey: #F0F4F8;
      --text-dark: #333C4E;
      --text-light: #6A7B8E;
      --white: #ffffff;
      --overlay-dark: rgba(0, 0, 0, 0.6);
      --yellow: #f1c40f;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
    }

    .hero {
  min-height: 100vh;
  background-image: url('https://content.jdmagicbox.com/comp/def_content/valet-parking-services/4-valet-parking-services-4-0p6bk.jpg');
  background-size: cover;
  background-position: center;
  background-attachment: fixed; /* 👈 This line makes the image stay fixed */
  position: relative;
  color: var(--white);
  text-align: center;
}


    .logo {
      position: absolute;
      top: 20px;
      left: 30px;
      width: 100px;
    }

    .header-links {
      position: absolute;
      top: 25px;
      right: 30px;
      display: flex;
      gap: 20px;
    }

    .header-links a {
      color: var(--yellow);
      text-decoration: none;
      font-weight: 500;
      padding: 8px 12px;
      border-radius: 20px;
      transition: all 1s;
    }

    .header-links a:hover {
  background-color: rgba(255, 255, 255, 0.2);
  transform: scale(1.05);
  font-weight: 600;
  color: #ffd700; /* Optional: golden highlight */
}


    .overlay {
      position: absolute;
      top: 0; left: 0; width: 100%; height: 100%;
      background-color: var(--overlay-dark);
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      padding: 20px;
      box-sizing: border-box;
    }

    .content-wrapper {
      max-width: 700px;
      padding: 40px;
      border-radius: 12px;
      background-color: rgba(12, 12, 12, 0.1);
      backdrop-filter: blur(5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    h1 {
      font-size: clamp(2.5em, 5vw, 4.5em);
      color: var(--white);
      margin-bottom: 0.5em;
    }

    p {
      font-size: clamp(1em, 2vw, 1.3em);
      color: rgba(255,255,255,0.9);
      margin-bottom: 2em;
    }

    .btn-group {
      display: flex;
      gap: 20px;
      justify-content: center;
      margin-top: 30px;
    }

    .btn-group a {
      padding: 15px 35px;
      background-color: var(--primary-blue);
      color: white;
      text-decoration: none;
      border-radius: 50px;
      transition: 0.3s;
      font-weight: 600;
      font-size: 1.1em;
    }

    .btn-group a:hover {
      background-color: var(--dark-blue);
    }

   .section {
  padding: 60px 20px;
  text-align: center;
  background-color: rgba(235, 224, 224, 0.2); /* 👈 Transparent white */
  backdrop-filter: blur(5px); /* Optional blur */
}

    .section:nth-child(even) {
      background-color: #fcf9f9ff;
    }

    .section h2 {
      font-size: 2em;
      color: var(--text-dark);
      margin-bottom: 20px;
    }

    .section p {
      font-size: 1.1em;
      color: var(--text-light);
      max-width: 800px;
      margin: auto;
      line-height: 1.8;
    }

    .feedback-form {
      margin-top: 30px;
    }

    .feedback-form input, .feedback-form textarea {
      width: 100%;
      max-width: 500px;
      margin: 10px auto;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-family: 'Poppins', sans-serif;
      font-size: 1em;
    }

    .feedback-form button {
      background-color: var(--primary-blue);
      color: white;
      padding: 12px 30px;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      font-size: 1em;
      margin-top: 10px;
    }

    .feedback-form button:hover {
      background-color: var(--dark-blue);
    }

    .dummy-feedbacks {
      max-width: 600px;
      margin: 30px auto;
      text-align: left;
    }

    .feedback {
      background: #444545ff;
      padding: 15px 20px;
      border-radius: 8px;
      margin-bottom: 15px;
      border-left: 5px solid var(--primary-blue);
    }

    .feedback strong {
      color: #080808ff;
    }

    .stars {
      color: var(--yellow);
      margin: 5px 0;
    }
  </style>
</head>
<body>

  <div class="hero">
    <!-- <img src="https://logowik.com/resize-image.php?id=7577&size=sid" alt="Valet AI System Logo" class="logo"> -->
    <body>

  <!-- Top Header Bar (Matches Screenshot) -->
  <div style="background-color: #2c3e50; padding: 10px 30px; display: flex; align-items: center; justify-content: space-between;">
    <!-- Left logo + name -->
    <div style="display: flex; align-items: center; gap: 10px;">
      <div style="background-color: #f1c40f; color: black; font-weight: 700; font-size: 20px; border-radius: 6px; padding: 5px 10px;">P</div>
      <span style="color: white; font-weight: 700; font-size: 20px;">Valet AI</span>
    </div>
    <!-- Right links -->
    <div style="display: flex; gap: 30px;">
      <a href="status.php" style="color: white; text-decoration: none; font-weight: 600;">About us</a>
      <a href="profile.php" style="color: white; text-decoration: none; font-weight: 600;">contact</a>
      <a href="logout.php" style="color: white; text-decoration: none; font-weight: 600;">Feedback</a>
    </div>
  </div>


    <!-- Header navigation -->
    <!-- <div class="header-links">
      <a href="#about">About Us</a>
      <a href="#contact">Contact</a>
      <a href="#feedback">Feedback</a>
    </div> -->

    <div class="overlay">
      <div class="content-wrapper">
        <h1>Welcome to Valet Parking System</h1>
        <p>Experience the fast, smart, and secure! Your seamless parking journey begins here.</p>
        <div class="btn-group">
          <a href="login.php">Login</a>
          <a href="signup.php">Sign Up</a>
        </div>
      </div>
    </div>
  </div>

  <!-- About Us Section -->
  <div class="section" id="about">
    <h2>About Us</h2>
    <p>
      Valet AI System is built for modern cities and smart parking needs. Whether you're managing a hotel, a shopping complex,
      or an office lot — our platform enables smooth parking check-ins, real-time tracking, and efficient vehicle retrieval.
    </p>
  </div>

  <!-- Contact Us Section -->
  <div class="section" id="contact">
    <h2>Contact Us</h2>
    <p>
      📍 123, Smart Parking Lane, Tech City, India<br>
      📞 +91 9876543210<br>
      📧 support@valetaisystem.com
    </p>
  </div>

  <!-- Feedback Section -->
  <div class="section" id="feedback">
    <h2>Feedback</h2>
    <p>Let us know what you think about our service. We value your input!</p>
    <!-- <form class="feedback-form" action="#" method="post">
      <input type="text" name="name" placeholder="Your Name" required />
      <input type="email" name="email" placeholder="Your Email" required />
      <textarea name="message" placeholder="Your Feedback" rows="5" required></textarea>
      <button type="submit">Send Feedback</button>
    </form> -->

    <div class="dummy-feedbacks">
      <div class="feedback">
        <strong>Rahul M:</strong>
        <div class="stars">★★★★★</div>
        Great system, very efficient and saves so much time!
      </div>
      <div class="feedback">
        <strong>Divya S:</strong>
        <div class="stars">★★★★☆</div>
        Valet was prompt and polite. App UI could be even smoother.
      </div>
      <div class="feedback">
        <strong>Arjun P:</strong>
        <div class="stars">★★★★★</div>
        Loved the quick vehicle retrieval. Highly recommend it.
      </div>
    </div>
  </div>

</body>
</html>
