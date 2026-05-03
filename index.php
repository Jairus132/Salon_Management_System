<?php session_start()?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Luxe Salon</title>

<!-- Bootstrap CSS (local) -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">

<!-- Font Awesome CSS (local or CDN) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Your custom CSS -->
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<header>
     <h1>Elegance Salon</h1>
    <nav>
    

  <button onclick="openLogin()">Login</button>

    </nav>
</header>

<!-- HERO -->
<section class="hero" style="background-image:url('assets/images/HERO1.jpg'); height:100vh; background-size:cover; background-position:center;">
    <div class="hero-overlay"></div>
    <div class="hero-text">
        <h1>Welcome to Elegance Salon</h1>
        <p>Illuminate Your World, Illuminate Your Beauty</p>
        <button class="btn" onclick="window.location='booking.php'">Book Appointment</button>
    </div>
</section>
<section id="static-services" class="container mt-5">
    <h2 class="text-center mb-4"style="color:#5d4037;">Our Services</h2>

    <div class="row g-4">
        <!-- NAIL SERVICES -->
        <div class="col-12 col-md-4">
            <div class="static-service-card">
                <div class="service-group">
                    <img src="assets/images/hair2.jpg" alt="Nail Services">
                    <div class="service-list">
                        <h3>HAIR SERVICES</h3>
                        <p>Classic Haircut <span>$25</span></p>
                        <p>Layered Haircut <span>$35</span></p>
                        <p>Bob Cut <span>$35</span></p>
                        <p>Pixie Cut <span>$40</span></p>
                        <p>Short Layers <span>$40</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="static-service-card">
                <div class="service-group">
                    <img src="assets/images/nail.jpg" alt="Nail Services">
                    <div class="service-list">
                        <h3>NAIL SERVICES</h3>
                        <p>Manicure <span>$25</span></p>
                        <p>Pedicure <span>$35</span></p>
                        <p>Gel Polish <span>$35</span></p>
                        <p>Acrylic Nails <span>$50</span></p>
                        <p>Nail Art <span>$5</span></p>
                    </div>
                </div>
            </div>
        </div>
             
       <div class="col-12 col-md-4">
            <div class="static-service-card">
                <div class="service-group">
                    <img src="assets/images/makeup2.jpg" alt="Nail Services">
                    <div class="service-list">
                        <h3>MAKEUP SERVICES</h3>
                        <p>Party Makeup <span>$30</span></p>
                        <p>HD Makeup <span>$90</span></p>
                        <p>Glam Makeup <span>$50</span></p>
                        <p>Bridal Makeup <span>$120</span></p>
                        <p>Natural Makeup <span>$30</span></p>
                    </div>
                </div>
            </div>
        </div>


        <!-- SKINCARE SERVICES -->
        <div class="col-12 col-md-4">
            <div class="static-service-card">
                <div class="service-group">
                    <img src="assets/images/skin2.jpg" alt="Skincare Services">
                    <div class="service-list">
                        <h3>SKINCARE SERVICES</h3>
                        <p>Basic Facial <span>$50</span></p>
                        <p>Deep Cleansing <span>$70</span></p>
                        <p>Anti-Aging <span>$90</span></p>
                        <p>Chemical Peel <span>$80</span></p>
                        <p>Hydra Facial <span>$100</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- WAXING SERVICES -->
        <div class="col-12 col-md-4">
            <div class="static-service-card">
                <div class="service-group">
                    <img src="assets/images/wax.jpg" alt="Waxing Services">
                    <div class="service-list">
                        <h3>WAXING SERVICES</h3>
                        <p>Brow Waxing <span>$15</span></p>
                        <p>Lip Waxing <span>$10</span></p>
                        <p>Full Leg Wax <span>$50</span></p>
                        <p>Bikini Wax <span>$35</span></p>
                        <p>Brazilian Wax <span>$50</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ADDITIONAL SERVICES (will wrap to next row if more than 3) -->
        <div class="col-12 col-md-4">
            <div class="static-service-card">
                <div class="service-group">
                    <img src="assets/images/spa.jpg" alt="Additional Services">
                    <div class="service-list">
                        <h3>BODY&SPA SERVICES</h3>
                        <p>Hot Stone Massage <span>$60</span></p>
                        <p>Foot Spa <span>$20</span></p>
                        <p> Body Massage <span>$40</span></p>
                        <p>Body Scrub <span>$35</span></p>
                        
  
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- GALLERY --><section id="gallery" class="container mt-5">
    <h2 class="text-center mb-4"style="color:#5d4037;">Salon Gallery</h2>
    <div class="gallery">
        <!-- Card 1: Vertical -->
        <div class="artist-card vertical">
            <img src="assets/images/Simi.jpg" alt="Style 1">
            <div class="artist-info">
                <h3>Simi Sher Gill</h3>
                <p>Beauty Stylist</p>
            </div>
        </div>

        <!-- Card 2: Horizontal -->
        <div class="artist-card horizontal">
         <img src="assets/images/nabila.jpg" alt="Style 1">
            <div class="artist-info">
                <h3>Nabila Maqsood</h3>
                <p>Spa & Relaxation Therapy.</p>
            </div>
        </div>

        <!-- Card 3: Vertical -->
        <div class="artist-card vertical">
      <img src="assets/images/tariq.jpg" alt="Style 1">
            <div class="artist-info">
                <h3>Tariq Amin</h3>
                <p>Nail & Beauty Innovation</p>
            </div>
        </div>

        <!-- Card 4: Horizontal -->
        <div class="artist-card horizontal">
           <img src="assets/images/Ather1.jpg" alt="Style 1">
            <div class="artist-info">
                <h3>Ather Shahzad</h3>
                <p>Creative & Stage Makeup</p>
            </div>
        </div>
    </div>
</section>
<!-- ABOUT -->
<section class="about">
    <div class="about-overlay"></div> <!-- Overlay 1 -->
    <div class="about-container">
        <div class="about-text">
            <h2>About Elegance Salon</h2>
            <p>At Elegance Salon, we believe that beauty is an experience, not just a look. Our skilled professionals provide luxurious hair, skincare, and spa treatments in a serene environment. Every service rejuvenates your mind, body, and spirit, leaving you confident, refreshed, and radiant.</p>
        </div>
        <div class="about-image">
            <div class="image-overlay"></div> <!-- Overlay 2 -->
            <img src="assets/images/about.jpg" alt="Elegance Salon Interior">
        </div>
    </div>
</section>

<!-- CONTACT -->

<section id="contact" class="container mt-5">
    <h2 class="text-center my-2"style="color:#5d4037;">Contact Us</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">

            <!-- Display session messages -->
            <?php if(isset($_SESSION['feedback_success'])){ ?>
                <div class="alert alert-success">
                    <?= $_SESSION['feedback_success']; unset($_SESSION['feedback_success']); ?>
                </div>
            <?php } ?>
            <?php if(isset($_SESSION['feedback_error'])){ ?>
                <div class="alert alert-danger">
                    <?= $_SESSION['feedback_error']; unset($_SESSION['feedback_error']); ?>
                </div>
            <?php } ?>

            <!-- Contact Form -->
            <form class="contact-form" method="POST" action="feedback.php">
                <div class="mb-3">
                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                </div>
                <div class="mb-3">
                    <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                </div>
                <div class="mb-3">
                    <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
                </div>
                <button type="submit" name="submit_feedback" class="btn btn-primary w-100">Send Message</button>
            </form>

        </div>
    </div>
</section>
<!-- LOGIN / REGISTER MODAL -->
<!-- INDEX MODAL WRAPPER -->
<div class="index-modal-wrapper">

  <div id="login-modal" class="modal">

    <div class="modal-content">

      <span class="close">&times;</span>

      <h2 id="form-title">Login</h2>

      <!-- LOGIN MESSAGE -->
      <?php if(isset($_SESSION['login_message']) && $_SESSION['login_message'] != ""): ?>
        <div class="message">
          <?php 
          echo $_SESSION['login_message']; 
          unset($_SESSION['login_message']); 
          ?>
        </div>
      <?php endif; ?>

      <!-- LOGIN FORM -->
      <form id="login-form" method="POST" action="login.php">

        <div class="input-group">
          <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-group password-wrapper">
          <input type="password" name="password" placeholder="Password" required id="password-field">
          <i class="fa fa-eye toggle-password" onclick="togglePassword(this,'login')"></i>
        </div>

        <button type="submit" name="login" class="btn">Login</button>

        <div class="toggle-btn" onclick="toggleForm()">
          Don't have an account? Register
        </div>

      </form>


      <!-- REGISTER MESSAGE -->
      <?php if(isset($_SESSION['register_message']) && $_SESSION['register_message'] != ""): ?>
        <div class="message <?php echo $_SESSION['register_message']=='Registration successful! You can now login.' ? 'success' : ''; ?>">
          <?php 
          echo $_SESSION['register_message']; 
          unset($_SESSION['register_message']); 
          ?>
        </div>
      <?php endif; ?>


      <!-- REGISTER FORM -->
      <form id="register-form" method="POST" action="login.php" style="display:none;">

        <div class="input-group">
          <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-group">
          <input type="text" name="contact" placeholder="Contact (optional)">
        </div>

        <div class="input-group password-wrapper">
          <input type="password" name="password" placeholder="Password" required id="password-field-register">
          <i class="fa fa-eye toggle-password" onclick="togglePassword(this,'register')"></i>
        </div>

        <div class="input-group">
          <select name="role" required>
            <option value="">Select Role</option>
            <option value="stylist">Stylist</option>
            <option value="receptionist">Receptionist</option>
            <option value="admin">Admin</option>
            <option value="client">Client</option>
          </select>
        </div>

        <button type="submit" name="register" class="btn">Register</button>

        <div class="toggle-btn" onclick="toggleForm()">
          Already have an account? Login
        </div>

      </form>

    </div>

  </div>

</div><!-- FOOTER -->
<footer>
    <p>© 2026 Luxury Glow Salon. All Rights Reserved.</p>
</footer>


<script>

// ===== OPEN MODAL =====
function openLogin(){
  document.getElementById("login-modal").style.display = "block";
}


// ===== CLOSE MODAL BUTTON =====
document.addEventListener("DOMContentLoaded", function(){

  const modal = document.getElementById("login-modal");
  const closeBtn = document.querySelector(".close");

  if(closeBtn){
    closeBtn.onclick = function(){
      modal.style.display = "none";
    }
  }

  // ===== CLOSE WHEN CLICK OUTSIDE =====
  window.onclick = function(event){
    if(event.target === modal){
      modal.style.display = "none";
    }
  }

});


// ===== TOGGLE LOGIN / REGISTER =====
function toggleForm(){

  const login = document.getElementById("login-form");
  const register = document.getElementById("register-form");
  const title = document.getElementById("form-title");

  if(login.style.display !== "none"){
    login.style.display = "none";
    register.style.display = "block";
    title.innerText = "Register";
  }
  else{
    login.style.display = "block";
    register.style.display = "none";
    title.innerText = "Login";
  }

}


// ===== PASSWORD EYE TOGGLE =====
function togglePassword(icon,formType=""){

  let input;

  if(formType === "register"){
    input = document.getElementById("password-field-register");
  } 
  else{
    input = document.getElementById("password-field");
  }

  if(input.type === "password"){
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  }
  else{
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }

}
</script>
<script>

// AUTO OPEN MODAL IF THERE ARE SESSION MESSAGES

<?php if(isset($_SESSION['register_message'])): ?>

openLogin();

<?php if($_SESSION['register_message'] == "Registration successful! You can now login."): ?>

document.getElementById("login-form").style.display = "block";
document.getElementById("register-form").style.display = "none";
document.getElementById("form-title").innerText = "Login";

<?php else: ?>

document.getElementById("login-form").style.display = "none";
document.getElementById("register-form").style.display = "block";
document.getElementById("form-title").innerText = "Register";

<?php endif; ?>

<?php endif; ?>


<?php if(isset($_SESSION['login_message'])): ?>

openLogin();

<?php endif; ?>

</script>
<!-- Bootstrap JS Bundle (local) -->
<script src="assets/js/bootstrap.bundle.min.js"></script>

<!-- Font Awesome JS if needed (local) -->
<script src="assets/js/all.min.js"></script>

<!-- Your custom JS -->
<script src="assets/js/script.js"></script>>
</body>
</html>