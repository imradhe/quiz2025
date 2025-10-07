
<?php
locked(['admin', 'moderator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
DB::connect();
$results = DB::select("results", "*" , "")->fetchAll();
DB::close();
controller('Participant');
?>
 <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
          <h1 class="h2">Results</h1>
        </div>
  <head>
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
  <div class="table-responsive mb-5">
              <table id="resultsTable" class="table table-striped table-sm">
            <thead class="bg-quiz-secondary">
                <tr>
                    <th></th>
                    <th>TeamID</th>
                    <th>Participants</th>
                    <th>Category</th>
                    <th>School</th>
                    <th>Type</th>
                    <th>Position</th>
                    <th>Rank</th>
                </tr>
            </thead>
            <tbody>
               
                  <?php  
                  foreach($results as $key => $team){
                    DB::connect();
                    $team= DB::select('participants', '*', "teamId = '".$team['teamId']."' ORDER BY class")->fetchAll();
                    DB::close();
                
                    $round = $results[0]['round'];
                    $rank =$results[0]['position'];
                   

                ?>
                  <tr>
                    <td class="px-3"><a target="_blank" href="<?php echo route('certificate')?>?id=<?=$team[0]['id']?>&name=<?=$team[0]['name']?>&round=<?=$round?>&rank=<?php if($round == "Finals") echo "securing ".$rank; else echo $rank;?>" class="btn btn-quiz btn-sm"><i class="bi bi-download"></i></a></td>
                    <td class="text-wrap"><?=$team[0]['teamID']?></td>
                    <td class="text-wrap"><?=$team[0]['name'];?></td>
                    <td class="text-wrap"><?php  if($team[0]['class'] <=6){echo 'Juniors';}else if($team[0]['class'] <=8){echo 'Seniors';}else{echo 'Masters';}  ?></td>
                    <td class="text-wrap"><?=$team[0]['school'].", ".$team[0]['homeTown'];?></td>
                    <td class="text-wrap"><?=$team[0]['type'];?></td>
                    <td class="text-wrap"><?=$round;?></td>
                    <td class="text-wrap"><?=$rank;?></td>
                    </tr>
                 <tr>
                    <td class="px-3"><a target="_blank" href="<?php echo route('certificate')?>?id=<?=$team[1]['id']?>&name=<?=$team[1]['name']?>&round=<?=$round?>&rank=<?php if($round == "Finals") echo "securing ".$rank; else echo $rank;?>" class="btn btn-quiz btn-sm"><i class="bi bi-download"></i></a></td>
                    <td class="text-wrap"><?=$team[1]['teamID']?></td>
                    <td class="text-wrap"><?=$team[1]['name'];?></td>
                    <td class="text-wrap"><?php  if($team[1]['class'] <=6){echo 'Juniors';}else if($team[1]['class'] <=8){echo 'Seniors';}else{echo 'Masters';}  ?></td>
                    <td class="text-wrap"><?=$team[1]['school'].", ".$team[1]['homeTown'];?></td>
                    <td class="text-wrap"><?=$team[1]['type'];?></td>
                    <td class="text-wrap"><?=$round;?></td>
                    <td class="text-wrap"><?=$rank;?></td>
                    </tr>
                <?php }?>
                           
            </tbody>
        </table>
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


</main>

</div>


</body>
</html>
