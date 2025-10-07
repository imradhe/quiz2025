<!DOCTYPE html>
<html lang="en" class="h-100">
<?php title("School Wise Registration - QUIZ 2025");?>
  <?php include('views/partials/head.php'); ?>
<head>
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
            QUIZ 2025
          </h1>
          <h2 class="fw-bolder h1">Register Now</h2>
        </div>
      </header>

      <main class="text-quiz text-center">       
      
    <div class="alert alert-info">Registrations Closed!</div>
      <form id="register" method="post" autocomplete="off" class="d-none">
          <section>
                <div class="alert alert-success mx-4 mb-5" role="alert"> <h3 class="fw-bolder">School Wise Registration</h3>
                <h5 class="fw-bold">If you're a teacher/faculty representing your school</h5>
                <p>Press the button below to start school wise registration</p><a href="<?php echo route('auth/register');?>" class="btn btn-danger mx-3 mb-2"> Create Account</a></div>
          
            <footer class="mt-5">
              <?php include('views/partials/footer.php'); ?>
            </footer>
          </section>

        </form>
      </main>
    </div>