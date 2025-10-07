<?php 
$round = $_REQUEST['round'];
$category = ($_REQUEST['category'] == 'seniors') ? "class >7" : "class <=7";
DB::connect();
$results = DB::select("results", "*" , "round = '$round'")->fetchAll();
DB::close();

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
                    <th>Rank</th>
                </tr>
            </thead>
            <tbody>
               
                  <?php  foreach($results as $team){
                    DB::connect();
                    $team['data'] = DB::select('participants', '*', "teamID = '".$team['teamId']."' ORDER BY class")->fetchAll();
                    DB::close();
                    
                    switch ($round) {
                        case 'finals':
                            $round = 'Finals';
                            break;
                            
                        case 'screeningTest':
                            $round = 'Screening Test';
                            $rank = 'qualifying';
                            break;
                        case 'preliminary':
                            $round = 'Preliminary';
                            $rank = 'qualifying';
                            break;
                        case 'semiFinals':
                            $round = 'Semi Finals';
                            $rank = 'qualifying';
                            break;
                    }

                ?>
                  <tr>
                    <td class="px-3"><a target="_blank" href="<?php echo route('certificate')?>?id=<?=$team['data'][0]['id']?>&name=<?=$team['data'][0]['name']?>&round=<?=$round?>&rank=<?php if($round == "Finals") echo "securing ".$rank; else echo $rank;?>" class="btn btn-quiz btn-sm"><i class="bi bi-download"></i></a></td>
                    <td class="text-wrap"><?=$team['data'][0]['teamID']?></td>
                    <td class="text-wrap"><?=$team['data'][0]['name'];?></td>
                    <td class="text-wrap"><?=($team['data'][0]['class'] <=7) ? 'Juniors' : 'Seniors' ;?></td>
                    <td class="text-wrap"><?=$team['data'][0]['school'].", ".$team['data'][0]['homeTown'];?></td>
                    <td class="text-wrap"><?=$team['data'][0]['type'];?></td>
                    <td class="text-wrap"><?=$team['position'];?></td>
                    </tr>
                  <tr>
                    <td class="px-3"><a target="_blank" href="<?php echo route('certificate')?>?id=<?=$team['data'][1]['id']?>&name=<?=$team['data'][1]['name']?>&round=<?=$round?>&rank=<?php if($round == "Finals") echo "securing ".$rank; else echo $rank;?>" class="btn btn-quiz btn-sm"><i class="bi bi-download"></i></a></td>
                    <td class="text-wrap"><?=$team['data'][0]['teamID']?></td>
                    <td class="text-wrap"><?=$team['data'][1]['name']?></td>
                    <td class="text-wrap"><?=($team['data'][0]['class'] <=7) ? 'Juniors' : 'Seniors' ;?></td>
                    <td class="text-wrap"><?=$team['data'][0]['school'].", ".$team['data'][0]['homeTown'];?></td>
                    <td class="text-wrap"><?=$team['data'][0]['type'];?></td>
                    <td class="text-wrap"><?=$team['position'];?></td>
                    </tr>
                <?php }?>
                           
            </tbody>
        </table>
    </div>

    <footer class="mt-5">
        <?php include('views/partials/footer.php'); ?>
    </footer>
</main>

<script>
$(document).ready(function () {
    $('#resultsTable').DataTable({
        "order": [
            [6, 'asc'],
            [3, 'desc']
        ]
    });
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
