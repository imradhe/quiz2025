<?php
locked(['admin']);
view('admin/partials/head');
require('views/admin/partials/sidebar.php');
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
          <h1 class="h2">Deleted Users</h1>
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
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach($deletedUsers as $user){
                ?>
                  <tr>
                    <td class="text-wrap"><?php echo $user['name'];?></td>
                    <td class="text-wrap"><?php echo $user['email'];?></td>
                    <td class="text-wrap"><?php echo $user['role'];?></td>
                    <td class="Action text-center text-nowrap">
                        
                        
                         
                         <a class="btn action-btn btn-sm btn-secondary text-white" href="<?php echo route("admin/users/edit")."?email=". $user['email'];?>&back=users/deleted"> <i class="bi bi-pencil-square"></i></a>
                         
                         
                         
                    </td>
                  </tr>
                <?php }?>
                                  
                </tbody>
              </table>
            </div>

  
  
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