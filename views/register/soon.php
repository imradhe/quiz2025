<!DOCTYPE html>
<html lang="en" class="h-100">
  <title>School Wise Registration - QUIZ 2025</title>
  <?php include('views/partials/head.php'); ?>
<head>
  <meta property="og:title" content="School Wise Registration - QUIZ 2025" />
  <style>
    <?php include("assets/css/forms.css") ?>
  </style>
</head>
  <body class="text-center bg-dark bg-quiz text-quiz">
    <div
      id="register"
      class="cover-container d-flex w-100 p-3 mx-auto flex-column"
    >

    <?php backButton('register');?>
    
      <header class="mb-2 pt-4">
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
            Vivekananda QUIZ 2025
          </h1>
          <h2 class="fw-bolder h1">Register Now</h2>
        </div>
      </header>

      <main class="text-quiz text-center">       
      
        <form id="register" method="post" autocomplete="off">
          <section>
                <div class="alert alert-success mx-4 mb-5" role="alert"> <h3 class="fw-bolder">Registration Starts Soon</h3>Click the button below to know more about the event</p><a  href="<?php echo route('');?>#guidelines" class="btn btn-danger mx-3 mb-2">Know More</a><a  href="<?php assets('docs/brochure.pdf');?>" class="btn btn-danger mx-3 mb-2"><i class="bi bi-filetype-pdf"></i> Brochure</a></div>
          
            <footer class="mt-5">
              <?php include('views/partials/footer.php'); ?>
            </footer>
          </section>

        </form>
      </main>
    </div>