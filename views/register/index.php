<!DOCTYPE html>
<html lang="en" class="h-100">
<?php title("Register Now - Vivekananda QUIZ 2025");?>
  <?php include('views/partials/head.php'); ?>
<head>
  <style>
    <?php include("assets/css/forms.css") ?>
  </style>
</head>
  <body class="bg-dark bg-quiz text-quiz">

    <div
      id="register"
      class="cover-container d-flex w-100 p-3 mx-auto flex-column"
    >

    
    <?php backButton('');?>

      <header class="mb-2 pt-4 text-center">
        <a href="<?php echo home();?>" style="text-decoration: none; font-weight: bolder">
          <div>
            <img
              src="<?php assets('img/logo.png');?>"
              alt=""
              class="img-fluid"
              style="max-height: 10vh"
            />
            <h4 class="mb-0 fw-bolder">
              Swami Vivekananda Yuvajana Samiti
            </h4>
          </div>
        </a>
        <div class="text-quiz mt-1">
          <h1 class="text-quiz text-center fw-bolder">
            QUIZ 2025
          </h1>
          <h2 class="fw-bolder h1">Register</h2>
        </div>
      </header>

      <main class="text-quiz text-center px-5">       
        <!-- <div class="d-flex flex-column">
            <a href="<?php echo route('results');?>" class="btn btn-danger btn-lg">Results</a>
        </div> -->
        <div class="d-flex flex-column">
            <a href="<?php echo route('register/individual');?>" class="btn btn-danger btn-lg">Individual Registration</a>
        </div>
        <div class="d-flex flex-column">
            <a href="<?php echo route('register/school');?>" class="btn btn-danger btn-lg">School Registration</a>
        </div>
        <div class="mt-5">
            <a href="<?php echo route('status');?>" class="btn btn-danger btn-lg"><i class="bi bi-check2-circle"></i> Check Status</a>
            <a href="<?php echo route('getcertificate');?>" class="btn btn-danger btn-lg"><i class="bi bi-patch-check"></i> Get Certificate</a>
            <a href="<?php echo route('#guidelines');?>" class="btn btn-danger btn-lg"><i class="bi bi-card-checklist"></i> Guidelines</a>
            <a href="<?php echo route('#prizes');?>" class="btn btn-danger btn-lg"><i class="bi bi-award"></i> Prizes</a>
            <a href="<?php echo route('#timeline');?>" class="btn btn-danger btn-lg"><i class="bi bi-calendar-week"></i> Timeline</a>
            <a href="<?php echo route('assets/docs/screeningTestPattern.pdf');?>" class="btn btn-danger btn-lg"><i class="bi bi-filetype-pdf"></i> Screening Test Pattern</a>
            <a href="<?php echo route('assets/docs/brochure.pdf');?>" class="btn btn-danger btn-lg"><i class="bi bi-filetype-pdf"></i> Brochure</a>
        </div>
            <footer class="mt-5">
              <?php include('views/partials/footer.php'); ?>
            </footer>
      </main>
    </div>

    <script type="module">
  // Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/9.9.1/firebase-app.js";
  import { getAnalytics } from "https://www.gstatic.com/firebasejs/9.9.1/firebase-analytics.js";
  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  const firebaseConfig = {
    apiKey: "AIzaSyCUcE5HscDaYXQtY310HWcKYcL3hzmzv_c",
    authDomain: "yuvajana-samiti.firebaseapp.com",
    projectId: "yuvajana-samiti",
    storageBucket: "yuvajana-samiti.appspot.com",
    messagingSenderId: "842044946233",
    appId: "1:842044946233:web:9a9a8a72f89ecb3ef95ae8",
    measurementId: "G-7VZPZX1C6E"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getAnalytics(app);
</script>

      <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-7VZPZX1C6E"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){window.dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-7VZPZX1C6E');
  </script>  
  </body>
</html>
