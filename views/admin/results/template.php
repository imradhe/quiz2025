<?php 

locked(['admin', 'moderator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');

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

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
          <h1 class="h2"><?=$title?></h1>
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
                    <th>Rank</th>
                    <th>Action</th>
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
                     <td>
                      <a class="btn action-btn btn-sm btn-danger text-white" data-bs-toggle="modal" data-bs-target="#delete<?php echo md5($team['data'][0]['id']);?>"> <i class="bi bi-trash"></i></a>

                    </td>

                    </tr>
                  <tr>
                    <td class="px-3"><a target="_blank" href="<?php echo route('certificate')?>?id=<?=$team['data'][1]['id']?>&name=<?=$team['data'][1]['name']?>&round=<?=$round?>&rank=<?php if($round == "Finals") echo "securing ".$rank; else echo $rank;?>" class="btn btn-quiz btn-sm"><i class="bi bi-download"></i></a></td>
                    <td class="text-wrap"><?=$team['data'][0]['teamID']?></td>
                    <td class="text-wrap"><?=$team['data'][1]['name']?></td>
                    <td class="text-wrap"><?=($team['data'][0]['class'] <=7) ? 'Juniors' : 'Seniors' ;?></td>
                    <td class="text-wrap"><?=$team['data'][0]['school'].", ".$team['data'][0]['homeTown'];?></td>
                    <td class="text-wrap"><?=$team['data'][0]['type'];?></td>
                    <td class="text-wrap"><?=$team['position'];?></td>
                    <td>
                      <a class="btn action-btn btn-sm btn-danger text-white" data-bs-toggle="modal" data-bs-target="#delete<?php echo md5($team['data'][1]['id']);?>"> <i class="bi bi-trash"></i></a>

                    </td>


                    </tr>

            <div class="modal fade" id="delete<?php echo md5($team['data'][0]['id']); ?>" tabindex="-1" aria-labelledby="delete<?php echo md5($team['data'][1]['id']); ?>Label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Delete result - <?php echo $team['data'][0]['teamID'];?>-<?=$team['position'];?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    
                 Are you sure you want to delete this result?
                  

                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                  <form method="POST">
                  <a href="<?php echo route('admin/results/'.($team['data'][0]['teamID']).'/'.($round).'/delete').'?back=results';?>" class="btn btn-primary">Yes</a>
                  </form>
                </div>
              </div>
            </div>
          </div>

            <div class="modal fade" id="delete<?php echo md5($team['data'][1]['id']); ?>" tabindex="-1" aria-labelledby="delete<?php echo md5($team['data'][1]['id']); ?>Label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Delete result - <?php echo $team['data'][1]['teamID'];?>-<?=$team['position'];?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    
                 Are you sure you want to delete this result?
                  

                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                  <form method="POST">
                  <a href="<?php echo route('admin/results/'.($team['data'][1]['teamID']).'/'.($round).'/delete').'?back=results';?>" class="btn btn-primary">Yes</a>
                  </form>
                </div>
              </div>
            </div>
          </div>


                <?php
                 }?>
                           
            </tbody>
        </table>
    </div>
</main>
</div>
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
