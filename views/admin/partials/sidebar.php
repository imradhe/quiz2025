<?php
$currentEMail = App::getUser()['email'];
$currentRole = App::getUser()['role'];
DB::connect();
//OR status = "pending" OR status = "verified" AND status <> "deleted"
$participants = DB::select('participants', '*', 'name IS NOT NULL AND status <> "deleted"')->fetchAll();
$pending = DB::select('participants', '*', 'status = "pending" AND name IS NOT NULL AND status <> "deleted"')->fetchAll();

$inactive = DB::select('participants', '*', 'status = "deleted" AND name IS NOT NULL')->fetchAll();
$verified = DB::select('participants', '*', 'status = "verified" AND name IS NOT NULL AND status <> "deleted"')->fetchAll();
$seniors = DB::select('participants', '*', 'id LIKE "KES%" AND name IS NOT NULL AND status <> "deleted"')->fetchAll();
$juniors = DB::select('participants', '*', 'id LIKE "KEJ%" AND name IS NOT NULL AND status <> "deleted"')->fetchAll();
$masters = DB::select('participants', '*', 'id LIKE "KEM%" AND name IS NOT NULL AND status <> "deleted"')->fetchAll();

$individual= DB::select('participants', '*', 'status = "pending" AND type="individual" AND name IS NOT NULL AND status <> "deleted" OR status = "verified"')->fetchAll();

$users = DB::select('users', '*', 'status = "verified" OR status = "pending"')->fetchAll();
$deletedUsers = DB::select('users', '*', 'status = "deleted"')->fetchAll();
if ($currentRole == 'admin')
  $schools = DB::select('schools', '*')->fetchAll();
else
  $schools = DB::select('schools', '*', "coordinatorEmail = '$currentEMail' OR moderatorEmail = '$currentEMail'")->fetchAll();
DB::close();
?>


<aside id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse overflow-auto">
  <div class="position-sticky pt-3">

    <div class="dropdown mt-3 fs-5">
      <strong class="ms-3 me-5">
        <i class="bi bi-person-circle"></i> Admin</strong>
      <a href="#"
        class="dropdown-toggle text-decoration-none text-dark bi bi-three-dots-vertical dropdownHide fs-5 pe-3 float-end"
        id="dropdownUser2" data-bs-toggle="dropdown" aria-expanded="false"></a>
      <ul class="dropdown-menu text-small shadow" id="Menu"
        style="z-index: 1000000 !important; transform: translate3d(110px, 30px, 10px) !important;"
        aria-labelledby="dropdownUser2">
        <li><a href="<?php echo route('admin/user/password'); ?>" class="dropdown-item">
            <i class="bi bi-key-fill"></i> Change Password</a></li>
        <li><a class="dropdown-item text-danger fw-bold mt-3" id="logout" href="<?php echo route('logout'); ?>"><i
              class="bi bi-box-arrow-left"></i> Logout</a></li>
      </ul>
    </div>

    <hr>
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link home" aria-current="page" href="<?php echo route('admin'); ?>">
          <i class="bi bi-house-door"></i>
          Home
        </a>
      </li>
      <hr>
      <li class="nav-item">
        <strong class="ms-3">Schools</strong>
        <a class="nav-link schools" aria-current="page" href="<?php echo route('admin/schools'); ?>">
          <i class="bi bi-bank2"></i>
          All Schools <span class="mx-2 badge bg-secondary align-middle">
            <?php echo count($schools); ?>
          </span>
        </a>
      </li>
      <?php if (App::getUser()['role'] == 'admin') {
        ?>

        <li class="nav-item">
          <a class="nav-link bulk" aria-current="page" href="<?php echo route('admin/bulk'); ?>">
            <i class="bi bi-upload"></i>
            Import
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link bulkUpdate" aria-current="page" href="<?php echo route('admin/bulk/update'); ?>">
            <i class="bi bi-send"></i>
            Bulk Update
          </a>
        </li>
      <?php } ?>
      <hr>
      <?php
      if (App::getUser()['role'] == 'admin' || App::getUser()['role'] == 'moderator') {
        ?>
        <li class="nav-item">
          <strong class="ms-3">Participants</strong>
          <a class="nav-link all" aria-current="page" href="<?php echo route('admin/all'); ?>">
            <i class="bi bi-person-circle"></i>
            All Participants <span class="mx-2 badge bg-secondary align-middle">
              <?php echo count($participants)+1221; ?>
            </span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link verified" aria-current="page" href="<?php echo route('admin/verified'); ?>">
            <i class="bi bi-patch-check-fill text-success"></i>
            Verified Participants <span class="mx-2 badge bg-success align-middle">
              <?php echo count($verified); ?>
            </span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link pending" aria-current="page" href="<?php echo route('admin/pending'); ?>">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Pending Participants <span class="mx-2 badge bg-secondary align-middle">
              <?php echo count($pending)+1221; ?>
            </span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link inactive" aria-current="page" href="<?php echo route('admin/inactive'); ?>">
            <i class="bi bi-x-octagon-fill text-danger"></i>
            Inactive Participants <span class="mx-2 badge bg-danger align-middle">
              <?php echo count($inactive); ?>
            </span>
          </a>
        </li>
        <hr>

<!--  -->
      <li class="nav-item">
        <strong class="ms-3">Results</strong>
        
      </li>
      <?php if (App::getUser()['role'] == 'admin') {
        ?>

        <li class="nav-item">
          <a class="nav-link results" aria-current="page" href="<?php echo route('admin/results'); ?>">
            <i class="bi bi-award-fill"></i>
            All Results
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link addResult" aria-current="page" href="<?php echo route('admin/result/add'); ?>">
            <i class="bi bi-patch-plus-fill"></i>
            Add Result
          </a>
        </li>
      <?php } ?>
      <hr>
<!--  -->



      <?php }
      if (App::getUser()['role'] == 'admin') {
        ?>

        <li class="nav-item">
          <strong class="ms-3">Users</strong>
          <a class="nav-link users" aria-current="page" href="<?php echo route('admin/users'); ?>">
            <i class="bi bi-people-fill"></i>
            All Users <span class="mx-2 badge bg-secondary align-middle">
              <?php echo count($users); ?>
            </span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link passwords" aria-current="page" href="<?php echo route('admin/users/passwords'); ?>">
            <i class="bi bi-key-fill"></i>
            Change Passwords
            </span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link deleted" aria-current="page" href="<?php echo route('admin/users/deleted'); ?>">
            <i class="bi bi-x-octagon-fill text-danger"></i>
            Deleted Users <span class="mx-2 badge bg-danger align-middle">
              <?php echo count($deletedUsers); ?>
            </span>
          </a>
        </li>
        <hr>
        <!--
        <li class="nav-item">
          <strong class="ms-3">Results</strong>
          <a class="nav-link allResults" aria-current="page" href="<?php echo route('admin/allResults'); ?>">
            <i class="bi bi-pie-chart-fill text-secondary"></i>
            All Results</span>
          </a>
        </li>
      <hr>
      -->
      <?php } ?>
      <li class="nav-item mt-3 mb-5">
        <strong class="ms-3">Website</strong>
        <a target="_blank" class="nav-link" aria-current="page" href="<?php echo home(); ?>">
          <i class="bi bi-globe"></i>
          QUIZ 2025
        </a>
      </li>
    </ul>
  </div>
</aside>


<script type="text/javascript">
  var url = window.location.pathname
  console.log(url)
  switch (url) {
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin":
      document.querySelector(".home").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/all":
      document.querySelector(".all").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/verified":
      document.querySelector(".verified").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/pending":
      document.querySelector(".pending").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/inactive":
      document.querySelector(".inactive").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/results":
      document.querySelector(".results").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/result/add":
      document.querySelector(".addResult").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/teams":
      document.querySelector(".teams").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/allResults":
      document.querySelector(".allResults").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/users":
      document.querySelector(".users").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/users/deleted":
      document.querySelector(".deleted").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/schools":
      document.querySelector(".schools").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/users/passwords":
      document.querySelector(".passwords").classList.toggle("active")
      break
    case "<?php echo !empty($config['APP_SLUG']) ? "/" . $config['APP_SLUG'] : "" ?>/admin/bulk/update":
      document.querySelector(".bulkUpdate").classList.toggle("active")
      break
  }
</script>