<?php
locked(['admin', 'moderator', 'coordinator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
          <h1 class="h2">All Schools</h1>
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
                         
            <div style="text-align:right;"><a class="btn action-btn btn-secondary text-white" href="<?php echo route('admin/school/new'); ?>?back=schools"> Add School <i class="bi bi-plus-circle"></i></a></div>
  <div class="table-responsive mb-5">
              <table id="myTable" class="table table-striped table-sm">
                <thead>
                  <tr>
                    <th></th>
                    <th class="text-nowrap">School ID</th>
                    <th></th>
                    <th class="text-nowrap">Name</th>
                    <th>City/Town</th>
                    <th>Moderator</th>
                    <th>Coordinator</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach($schools as $school){
                ?>
                  <tr>
                  <td class="text-nowrap">
                      
                <?php if (App::getUser()['role'] == 'admin') : ?>
                  <a class="btn action-btn btn-sm btn-success text-white" target="_blank" href="https://api.whatsapp.com/send/?phone=+91<?php echo App::getUserByEmail($school['coordinatorEmail'])['phone'];?>&text=Namaste *<?php echo App::getUserByEmail($school['coordinatorEmail'])['name'];?>* garu%0A%0APlease%20join%20Vivekananda%20QUIZ%202025%20Whatsapp%20group%0A%0AWhatsapp%20group%20link:%20https://chat.whatsapp.com/DyHRcVkLUTYIlL7eoZMDqe";?> <i class="bi bi-whatsapp"></i></a>
                  <?php endif; ?>
                <?php if (App::getUser()['role'] == 'admin' || App::getUser()['role'] == 'moderator') :
                    if(stristr($school['coordinatorEmail'], "yuvajanasamiti.org")):
                  ?>
                    
                  

                  <?php else: ?>
<a class="btn action-btn btn-sm btn-secondary text-white" target="_blank" href="https://api.whatsapp.com/send/?phone=+91<?= App::getUserByEmail($school['coordinatorEmail'])['phone']?>&text=నమస్తే *<?= App::getUserByEmail($school['coordinatorEmail'])['name']?>* గారు 🙏%0A%0Aమా ప్రతిష్ఠాత్మక *Vivekananda QUIZ 2025* కి మిమ్మల్ని హృదయపూర్వకంగా స్వాగతిస్తున్నాము! 🎉%0A%0Aమా moderator ముందే మిమ్మల్ని సంప్రదించారు, మరియు *<?= trim($school['name']).", ".trim($school['city']) ?>* ను మా contest లో భాగం చేసుకోవడం పట్ల మేము చాలా సంతోషిస్తున్నాము!%0A%0Aమీ విద్యార్థులను ఈ క్విజ్ లో పాల్గొనమని ప్రోత్సహించండి. మీరు విద్యార్థుల జాబితా మాకు పంపవచ్చు లేదా వారి పేర్లను నేరుగా మా portal లో జోడించవచ్చు.%0A%0Aమీ విద్యార్థులు ఈ అద్భుతమైన అవకాశాన్ని పొందేలా చూసి, తాము ప్రతిభ కనపరచడానికి సహకరించండి! 🌟%0A%0Aఎటువంటి సహాయం కావాలన్నా లేదా మీకు ఏవైనా ప్రశ్నలుంటే, ఎప్పుడైనా మమ్మల్ని సంప్రదించండి! 😄%0A%0Aమీ మద్దతుకు మళ్ళీ ధన్యవాదాలు! 🙏%0A%0Aశుభాకాంక్షలు,%0Aస్కూల్ రిలేషన్స్,%0Aస్వామి వివేకానంద యువజన సమితి%0A%0Ahttps://vivekananda.yuvajanasamiti.org/"> <i class="bi bi-chat-square-dots"></i></a> 

                  <a class="btn action-btn btn-sm btn-primary text-white" target="_blank" href="https://api.whatsapp.com/send/?phone=+91<?php echo App::getUserByEmail($school['coordinatorEmail'])['phone'];?>&text=Namaste *<?php echo App::getUserByEmail($school['coordinatorEmail'])['name'];?>* garu%0A%0AYour Coordinator account have been activated.%0A%0AYour Password is%0A*Vivekananda@2023*%0A%0ALogin to your account to add your students%0A%0AYou can change the password once you login%0A%0A<?php echo route('admin');?>";?> <i class="bi bi-key"></i></a>
                  
                  <?php endif; endif; ?>
                  </td>
                    <td class="text-wrap"><?php echo $school['id'];?></td>
                    <td>
                <?php if(App::getUser()['role'] == 'admin'):?>
                    <?php echo $school['coordinatorEmail'];?>
                  <?php endif; ?>
                    </td>
                    <td class="text-wrap"><?php echo $school['name'];?></td>
                    <td class="text-wrap"><?php echo $school['city'];?></td>
                    <td class="text-wrap"><?php echo App::getUserByEmail($school['moderatorEmail'])['name'];?></td>
                    
                    <td class="text-wrap"><?php echo App::getUserByEmail($school['coordinatorEmail'])['name'];?></td>
                    <td class="Action text-center text-nowrap">
                        
                    <a class="btn action-btn btn-sm btn-primary text-white" href="<?php echo route('admin/schools/').$school['id'];?>?back=schools"> <i class="bi bi-eye"></i></a>

                    
                        <?php if(App::getUser()['role'] == 'admin'):?>
                         
                    <a class="btn action-btn btn-sm btn-info text-white" href="<?php echo "tel:".App::getUserByEmail($school['coordinatorEmail'])['phone'];?>"> <i class="bi bi-telephone"></i></a>
                         <a class="btn action-btn btn-sm btn-secondary text-white" href="<?php echo route('admin/schools/').$school['id'];?>/edit?back=schools"> <i class="bi bi-pencil-square"></i></a>
                         
                         <a class="btn action-btn btn-sm btn-danger text-white" data-bs-toggle="modal" data-bs-target="#delete<?php echo md5($school['id']);?>"> <i class="bi bi-trash"></i></a>
                         
                         
                         <?php endif;?>
                    </td>
                  </tr>
                <?php }?>
                                  
                </tbody>
              </table>
            </div>
      
      
            
            <?php foreach($schools as $school){
?>
          
          <div class="modal fade" id="delete<?php echo md5($school['id']); ?>" tabindex="-1" aria-labelledby="delete<?php echo md5($school['id']); ?>Label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Delete school - <?php echo $school['id'];?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    
                 Are you sure you want to delete this school?
                  

                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                  <form method="POST">
                  <a href="<?php echo route('admin/schools/'.($school['id']).'/delete').'?back=schools';?>" class="btn btn-primary">Yes</a>
                  </form>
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