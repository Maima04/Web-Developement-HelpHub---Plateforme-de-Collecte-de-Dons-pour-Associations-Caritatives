<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - HelpHub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Header -->
  <header>
    <div class="container">
      <nav class="navbar">
        <a href="index.html" class="logo">
          <i class="fas fa-hands-helping logo-icon"></i>
          <span class="logo-text">HelpHub</span>
        </a>
        <ul class="nav-menu">
          <li class="nav-item">
            <a href="index.html" class="nav-link">Accueil</a>
          </li>
          <li class="nav-item">
            <a href="projets.html" class="nav-link">Projets</a>
          </li>
          <li class="nav-item">
            <a href="inscription.html" class="nav-link">Inscription</a>
          </li>
          <li class="nav-item">
            <a href="connexion.html" class="nav-link active">Connexion</a>
          </li>
        </ul>
        <button class="hamburger">
          <i class="fas fa-bars"></i>
        </button>
      </nav>
    </div>
  </header>

  <!-- Login Form Section -->
  <section class="form-section">
    <div class="container">
      <div class="form-container" style="max-width: 500px;">
        <h2 class="form-title">Connexion</h2>
        
        <form id="login-form">
          <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" class="form-input" required>
          </div>
          
          <div class="form-group">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" id="password" class="form-input" required>
          </div>

          <div class="form-check">
            <input type="checkbox" id="remember-me" class="form-check-input">
            <label for="remember-me">Se souvenir de moi</label>
          </div>
          
          <button type="submit" name="submit" class="btn btn-primary">Se connecter</button>
          
          <div id="login-message" class="form-message" style="display: none;"></div>
          
          <div style="text-align: center; margin-top: 20px;">
            <a href="#">Mot de passe oublié ?</a>
          </div>
        </form>    
        <p class="text-center mt-4">Vous n'avez pas de compte ? <a href="inscription.html">Inscrivez-vous</a></p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-column">
          <h3 class="footer-title">HelpHub</h3>
          <p>Une plateforme de collecte de dons pour les associations caritatives afin de financer des projets d'aide aux personnes nécessiteuses.</p>
          <div class="social-links">
            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
        <div class="footer-column">
          <h3 class="footer-title">Liens rapides</h3>
          <ul class="footer-links">
            <li class="footer-link"><a href="index.html">Accueil</a></li>
            <li class="footer-link"><a href="projets.html">Projets</a></li>
            <li class="footer-link"><a href="inscription.html">Inscription</a></li>
            <li class="footer-link"><a href="connexion.html">Connexion</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h3 class="footer-title">Contact</h3>
          <div class="contact-info">
            <i class="fas fa-map-marker-alt contact-icon"></i>
            <span>41 Avenue de la Liberté, Tunis</span>
          </div>
          <div class="contact-info">
            <i class="fas fa-phone contact-icon"></i>
            <span>+216 71 123 456</span>
          </div>
          <div class="contact-info">
            <i class="fas fa-envelope contact-icon"></i>
            <span>contact@helphub.org</span>
          </div>
        </div>
        <div class="footer-column">
          <h3 class="footer-title">Newsletter</h3>
          <p>Inscrivez-vous pour recevoir nos actualités</p>
          <form class="newsletter-form">
            <input type="email" class="newsletter-input" placeholder="Votre email" required>
            <button type="submit" class="newsletter-btn">S'abonner</button>
          </form>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 HelpHub. Tous droits réservés. | Mini-projet Programmation Web2</p>
      </div>
    </div>
  </footer>
  
  <script>
    // Login Form Handling
    const loginForm = document.getElementById('login-form');
    const loginMessage = document.getElementById('login-message');
    
    // Listens for when the form is submitted and runs a custom function
    loginForm.addEventListener('submit', function(e) {
      e.preventDefault(); //matkhalich page tamel reload w tkhali js traite 
      
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
  
      if (email && password) {  // Check if both email and password are filled in
        localStorage.setItem('isLoggedIn', 'true'); // tkhalih ilogy ala eses connecter 
  
        // Redirect to projects page after 2 seconds
        setTimeout(() => {
          window.location.href = 'projets.html';
        }, 2000);
      } else {
        // Changes the text inside the element
        loginMessage.textContent = 'Veuillez remplir tous les champs.';
        // Changes which CSS classes apply
        loginMessage.className = 'form-message error';
        // Makes the element show up on the page
        loginMessage.style.display = 'block';
      }
    });
  </script>
  <?php
  //idha form a ete soumis
  if (isset($_POST['submit'])) {
//jibna les valuer kima getelemnt fl js 
$email = $_POST["email"];
$password = $_POST["password"];
$link = mysqli_connect("localhost", "root", "", "pweb2"); //connectina base mysql
$result= mysqli_query($link,"SELECT * FROM donateur WHERE email = '$email' and password = '$password'"); //yaaml request sql 

if (empty($email)) {
echo "<font color='red'><b> Veuillez inserer votre nom d'utilisateur </b></font>";
} else if (empty($password )) {
echo "<font color='red'><b> Veuillez inserer votre mot de passe </b></font>";
}
else if  (mysqli_num_rows($result)!=0){ //te7seb nb de ligne idha 0 maneha mawjudin f list mail w mdp
session_start();
$_SESSION["email"]=$email;
if ($row=mysqli_fetch_assoc($result)){
$_SESSION["email"]=$row['email'];
var_dump($_SESSION);
header("Location: projets.html"); 
exit(); }} else {
              echo "<font color='red'><b> Utilisateur non existant ou bien vous avez mal saisie vos coordonnees !  </b></font>";
            }
}
?>
</body>
</html>
