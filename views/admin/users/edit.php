<?php
//if(!preg_match("(KE[A-D][0-9]{5})", $_REQUEST['memberID'])) header("Location:".route("admin/".$_REQUEST['back']));
locked(['admin']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Edit User </h1>
    </div>

    <form method="POST" class="container">
        <?php
        //errors();
        $user = new Auth();
        $user = $user->getUser($_REQUEST['email']);
        if (isset($_REQUEST['btn-submit'])) {
            $user = new Auth();
            $data = [
                'name' => $_REQUEST['name'],
                'email' => $_REQUEST['email'],
                'phone' => $_REQUEST['phone'],
                'password' => App::getUserByEmail($_REQUEST['email'])['password'],
                'status' => $_REQUEST['status'],
                'role' => $_REQUEST['role']
            ];
            $edit = $user->edit($_REQUEST['email'], $data);
            if ($edit['error']) {
                echo '<div class="alert alert-danger" role="alert">';
                foreach ($edit['errorMsgs'] as $error)
                    if (!empty($error[0]))
                        echo $error[0] . '<br>';

                echo '</div>';
            } else {
                ?>
                <script>
                    window.location.href = "<?php echo route('admin/'.$_REQUEST['back']); ?>"
                </script>
                <?php
            }
        }
        ?>
        <div class="row">

            <div class="col-sm-4 mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="name" class="form-control" id="name" name="name" value="<?php echo (isset($_REQUEST['btn-submit'])) ? $_REQUEST['name'] : $user['name']; ?>"
                    required>
                <strong id="nameIDMsg" class="text-danger"></strong>
            </div>

            <div class="col-sm-4 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                value="<?php echo (isset($_REQUEST['btn-submit'])) ? $_REQUEST['email'] : $user['email']; ?>" required>
                <strong id="emailMsg" class="text-danger"></strong>
            </div>

            <div class="col-sm-4 mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="phone" class="form-control" id="phone" name="phone"
                value="<?php echo (isset($_REQUEST['btn-submit'])) ? $_REQUEST['phone'] : $user['phone']; ?>" required>
                <strong id="phoneMsg" class="text-danger"></strong>
            </div>

            <div class="col-sm-4 mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="user" <?php echo (isset($_REQUEST['role']) && $_REQUEST['role'] == 'user' || !isset($_REQUEST['role']) && $user['role'] == 'user') ?  "selected" : ""; ?>>User</option>
                    <option value="coordinator" <?php echo (isset($_REQUEST['role']) && $_REQUEST['role'] == 'coordinator' || !isset($_REQUEST['role']) && $user['role'] == 'coordinator') ?  "selected" : ""; ?>>Coordinator</option>
                    <option value="moderator" <?php echo (isset($_REQUEST['role']) && $_REQUEST['role'] == 'moderator' || !isset($_REQUEST['role']) && $user['role'] == 'moderator') ?  "selected" : ""; ?>>Moderator</option>
                    <option value="admin" <?php echo (isset($_REQUEST['role']) && $_REQUEST['role'] == 'admin' || !isset($_REQUEST['role']) && $user['role'] == 'admin') ?  "selected" : ""; ?>>Admin</option>
                </select>
                <strong id="roleMsg" class="text-danger"></strong>
            </div>

            
            <div class="col-sm-4 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-control" id="status" name="status" required>
                    <option value="verified" <?php echo (isset($_REQUEST['status']) && $_REQUEST['status'] == 'verified' || !isset($_REQUEST['status']) && $user['status'] == 'verified') ?  "selected" : ""; ?>>Verified</option>
                    <option value="pending" <?php echo (isset($_REQUEST['status']) && $_REQUEST['status'] == 'pending' || !isset($_REQUEST['status']) && $user['status'] == 'pending') ?  "selected" : ""; ?>>Pending</option>
                    <option value="deleted" <?php echo (isset($_REQUEST['status']) && $_REQUEST['status'] == 'deleted' || !isset($_REQUEST['status']) && $user['status'] == 'deleted') ?  "selected" : ""; ?>>Deleted</option>
                </select>
                <strong id="statusMsg" class="text-danger"></strong>
            </div>
            


            <div class="col-sm-12 my-5">
                <a href="<?php echo route('admin/'.$_REQUEST['back']); ?>" name="back" class="btn btn-secondary">Back</a>

                <button type="submit" name="btn-submit" id="btn-submit" class="btn btn-primary"> Update </button>
            </div>
        </div>

    </form>





</main>
</div>
</body>

</html>