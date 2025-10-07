<?php 

switch ($round) {
    case 'screeningTest':
        $title = 'Screening Test';
        break;
    case 'preliminary':
        $title = 'Preliminary';
        break;
    case 'semiFinals':
        $title = 'Semi Finals';
        break;
    default:
        $title = 'Finals';
        break;
}
         
$title .= " Results";
?>
         
<!DOCTYPE html>
<html lang="en" class="h-100">
  <title><?=$title?> - QUIZ 2025</title>
  <?php include('views/partials/head.php'); ?>
    <script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
<head>
  <meta property="og:title" content="<?=$title?> - QUIZ 2025" />
  <style>
    <?php include("assets/css/forms.css") ?>
  </style>
</head>
  <body class="bg-dark bg-quiz text-quiz">

    <div
      id="register"
      class="cover-container d-flex w-100 py-3 mx-auto flex-column"
    >

    
    <?php backButton('results');?>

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
          <h2 class="fw-bolder h1"><?=$title?></h2>
        </div>
      </header>

<main class="text-quiz text-center px-4">

    <div class="mt-3 table-responsive">
        <table id="resultsTable" class="table table-striped">
            <thead class="bg-quiz-secondary">
                <tr>
                    <th></th>
                    <th>TeamID</th>
                    <th>Participants</th>
                    <th>Category</th>
                    <th>School</th>
                    <th>Type</th>
                </tr>
            </thead>
            <tbody>
               
                  <?php
                  
                  
                    DB::connect();
                    $participants = DB::select('participants', '*', 'status = "pending" AND name IS NOT NULL AND status <> "deleted" OR status = "verified"')->fetchAll();
                    DB::close();

                ?>
                  <?php foreach($participants as $participant){ ?>
                  
                  <tr>
                    <td class="px-3"><a target="_blank" href="<?php echo route('certificate')?>?id=<?=$participant['id']?>&name=<?=$participant['name']?>&round=Screening Test&rank=participating" class="btn btn-quiz btn-sm"><i class="bi bi-download"></i></a></td>
                    <td class="text-wrap"><?=$participant['teamID']?></td>
                    <td class="text-wrap"><?=$participant['name'];?></td>
                    <td class="text-wrap"><?=($participant['class'] <=7) ? 'Juniors' : 'Seniors' ;?></td>
                    <td class="text-wrap"><?=$participant['school'].", ".$participant['homeTown'];?></td>
                    <td class="text-wrap"><?=$participant['type'];?></td>
                    </tr>
                    
                  <?php } ?>
                           
            </tbody>
        </table>
    </div>

    <footer class="mt-5">
        <?php include('views/partials/footer.php'); ?>
    </footer>
</main>

<script>
$(document).ready(function () {
    $('#resultsTable').DataTable();
});
</script>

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
