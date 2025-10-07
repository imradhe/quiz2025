<?php
locked(['admin']);
view('admin/partials/head');
require('views/admin/partials/sidebar.php');
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
          <h1 class="h2">All Users</h1>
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
            <div style="text-align:right;"><a class="btn action-btn btn-secondary text-white" href="<?php echo route('admin/users/add'); ?>?back=users"> Add <i class="bi bi-plus-circle"></i></a></div>
  <div class="table-responsive mb-5">
              <table id="myTable" class="table table-striped table-sm">
                  
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach($users as $user){
                ?>
                  <tr>
                    <td class="text-wrap"><?php echo $user['name'];?></td>
                    <td class="text-wrap"><?php echo $user['email'];?></td>
                    <td class="text-wrap"><?php echo $user['phone'];?></td>
                    <td class="text-wrap"><?php echo $user['role'];?></td>
                    <td class="text-wrap"><?php echo $user['status'];?></td>
                    <td class="Action text-center text-nowrap">
                        
                        
                         
                    <a class="btn action-btn btn-sm btn-info text-white" href="<?php echo "tel:+91".$user['phone'];?>"> <i class="bi bi-telephone"></i></a>
                         
                         <a class="btn action-btn btn-sm btn-secondary text-white" href="<?php echo route("admin/users/edit")."?email=". $user['email'];?>&back=users"> <i class="bi bi-pencil-square"></i></a>
                         
                         
                         <a class="ms-3 btn action-btn btn-sm btn-danger text-white" data-bs-toggle="modal" data-bs-target="#delete<?php echo md5($user['email']);?>"> <i class="bi bi-trash"></i></a>
                         
                          
                    </td>
                  </tr>
                <?php }?>
                                  
                </tbody>
              </table>
            </div>


            <?php foreach($users as $user){
?>
          
          <div class="modal fade" id="delete<?php echo md5($user['email']); ?>" tabindex="-1" aria-labelledby="delete<?php echo md5($user['email']); ?>Label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Delete User - <?php echo $user['email'];?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    
                 Are you sure you want to delete this user?
                  

                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                  <form method="POST">
                  <a href="<?php echo route('admin/users/delete')."?email=".($user['email']).'&back=users';?>" class="btn btn-primary">Yes</a>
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