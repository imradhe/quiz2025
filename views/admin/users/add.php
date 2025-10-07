<?php
//if(!preg_match("(KE[A-D][0-9]{5})", $_REQUEST['memberID'])) header("Location:".route("admin/".$_REQUEST['back']));
locked(['admin']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Add User </h1>
    </div>

    <form method="POST" class="container" autocomplete="off">
        <?php

        if (isset($_REQUEST['btn-submit'])) {
            $user = new Auth();
            $register = $user->register($_REQUEST['name'], $_REQUEST['email'], $_REQUEST['phone'], $_REQUEST['password'], $_REQUEST['role'], "verified");
            
            if ($register['error']) {
                echo '<div class="alert alert-danger" role="alert">';
                foreach ($register['errorMsgs'] as $error)
                    if (!empty($error[0]))
                        echo $error[0] . '<br>';

                echo '</div>';
            } else {
                ?>
                <script>
                    window.location.href = "<?php echo route('admin/users'); ?>"
                </script>
                <?php
            }
        }
        ?>
        <div class="row">

            <div class="col-sm-4 mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="name" class="form-control" id="name" name="name" value="<?php echo $_REQUEST['name']; ?>"
                    required>
                <strong id="nameIDMsg" class="text-danger"></strong>
            </div>

            <div class="col-sm-4 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="<?php echo $_REQUEST['email']; ?>" required>
                <strong id="emailMsg" class="text-danger"></strong>
            </div>

            <div class="col-sm-4 mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="phone" class="form-control" id="phone" name="phone"
                    value="<?php echo $_REQUEST['phone']; ?>" required>
                <strong id="phoneMsg" class="text-danger"></strong>
            </div>

            <div class="col-sm-4 mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="text" class="form-control" id="password" name="password"
                    value="<?php echo $_REQUEST['password']; ?>" required>
                <strong id="passwordMsg" class="text-danger"></strong>
            </div>


            <div class="col-sm-4 mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="user" <?php echo ($_REQUEST['role'] == "user") ? "selected" : ""; ?>>User</option>
                    <option value="coordinator" <?php echo ($_REQUEST['role'] == "coordinator") ? "selected" : ""; ?>>Coordinator</option>
                    <option value="moderator" <?php echo ($_REQUEST['role'] == "moderator") ? "selected" : ""; ?>>Moderator
                    </option>
                    <option value="admin" <?php echo ($_REQUEST['role'] == "admin") ? "selected" : ""; ?>>Admin</option>
                </select>
                <strong id="roleMsg" class="text-danger"></strong>
            </div>


            <div class="col-sm-12 my-5">
                <a href="<?php echo route('admin/'.$_REQUEST['back']); ?>" name="back" class="btn btn-secondary">Back</a>

                <button type="submit" name="btn-submit" id="btn-submit" class="btn btn-primary"> Add </button>
            </div>
        </div>

    </form>





</main>
</div>
</body>

</html>