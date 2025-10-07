<?php 

locked(['admin', 'moderator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');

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
 <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
          <h1 class="h2">Results- Participants</h1>
        </div>
  <head>
    <title><?=$title?> - QUIZ 2025</title>
    <style type="text/css">
      th{
        text-transform: capitalize;
      }
      .action-btn{
        margin-right: 5px;
      }
      label{
        font-size: 16px;
        font-weight: bold;
      }
      small kbd{
        vertical-align: middle;
        padding: 2px 6px;
        user-select: none !important;
        font-size: 16px;
        font-weight: bold;
        background: white;
        color: black;
        border: 1px solid black;
      }
      .table-responsive::-webkit-scrollbar {
          height:12px !important;
          cursor: pointer !important;
      }
    </style>
  </head>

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
