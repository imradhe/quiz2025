<?php
locked(['admin', 'moderator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
$members = $participants;
controller('Participant');
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
          <h1 class="h2">All Participants</h1>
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
              <table id="myTable" class="table table-striped table-sm">
                <thead>
                  <tr>
                    <th></th>
                    <th class="text-nowrap">Team ID</th>
                    <th class="text-nowrap">Participant ID</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                    <th>Class</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>DOB</th>
                    <th>School/College</th>
                    <th>Home Town</th>
                    <th>Type</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach($members as $member){
                ?>
                  <tr>
                         <td>
                         <?php
                         if(Participant::getParticipant($member['id'])['type'] == 'individual'){
                         ?>
                         <a class="btn action-btn btn-sm btn-success text-white" target="_blank" href="https://api.whatsapp.com/send/?phone=+91<?php echo $member['phone']; ?>&text=Hello *<?php echo $member['name'];?>!*%0A%0APlease add your team mate to your team %0A%0AYour Team ID is *<?php echo $member['teamID'];?>*.%0A%0A<?php echo route('register/individual/add')."?teamID=".$member['teamID'];?>%0A%0AThanks for participating in *Vivekananda QUIZ 2025* %0ALet's meet soon! 😉 "><i class="bi bi-whatsapp"></i></a>
                         <?php } ?>
                         </td>
                         
                    <td class="text-wrap"><?php echo $member['teamID'];?></td>
                    <td class="text-nowrap"><?php
                        echo $pid = (($member['status'] == "verified"))? $member['id'].' <i class="bi bi-patch-check-fill text-success"></i>':$member['id'];?></td>
                    <td class="text-wrap"><?php echo $member['name'];?></td>
                    <td class="text-wrap"><?php echo $member['fatherName'];?></td>
                    <td class="text-wrap"><?php echo $member['class'];?></td>
                    <td class="text-wrap"><?php echo $member['email'];?></td>
                    <td class="text-wrap"><a href="tel:+91<?php echo $member['phone'];?>"><?php echo $member['phone'];?></a></td>
                    <td class="text-wrap"><?php echo $member['dob'];?></td>
                    <td class="text-wrap"><?php echo $member['school'];?></td>
                    <td class="text-wrap"><?php echo $member['homeTown'];?></td>
                    <td class="text-wrap"><?php echo $member['type'];?></td>
                    <td class="Action text-center text-nowrap">
                        
                        
                         
                         <a class="btn action-btn btn-sm btn-secondary text-white" href="<?php echo route('admin/participants/').$member['id'];?>?back=all"> <i class="bi bi-pencil-square"></i></a>
                         
                         <?php
                         if(Participant::getParticipant($member['id'])['type'] == 'individual'){
                         ?>
                         <a class="btn action-btn btn-sm btn-primary text-white" href="tel:+91<?php echo $member['phone'];?>"> <i class="bi bi-telephone-fill"></i></a>
                         
                         <a class="btn action-btn btn-sm btn-success text-white"  data-bs-toggle="modal" data-bs-target="#message<?php echo $member['id'];?>"> <i class="bi bi-whatsapp"></i></a>
                         
                         <?php
                         if(!$member['status'] == "verified"){
                         ?>
                         <a class="btn action-btn btn-sm btn-dark text-white disabled" href="mailto:<?php echo $member['memberEmail'];?>"> <i class="bi bi-envelope"></i></a>
                         <?php
                            }
                         ?>
                         <?php } ?>
                         
                    </td>
                  </tr>
                <?php }?>
                                  
                </tbody>
              </table>
            </div>
      
      
<?php foreach($members as $member){
?>
          <div class="modal fade" id="message<?php echo $member['id']; ?>" tabindex="-1" aria-labelledby="message<?php echo $member['id']; ?>Label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Send message</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    
                  <a target="_blank" href="https://api.whatsapp.com/send/?phone=+91<?php echo $member['phone']; ?>&text=Hello *<?php echo $member['name'];?>!*%0A%0APlease check your mail to verify your email ID for *QUIZ 2025* %0A%0AYou won't be considered for the event if you don't verify your mail ID.%0A%0AThanks for participating in *QUIZ 2025* %0ALet's meet soon! 😉 " class="btn btn-secondary mx-1 my-2">Verification</a>
                  
                  

                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
          
  
<?php 
}?>              
  
  
  
  <script>
  $(document).ready( function () {
      $('#myTable').DataTable( {
      language: {
          search: ""
      }
      } )
      let search = document.querySelector("#myTable_filter input")
      search.placeholder = "Search"
      search.classList.remove("form-control-sm")
      search.style.width = "350px"
  } )
  
  
  </script>
            </main>
</div>     
</body>
</html>