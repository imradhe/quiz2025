<?php
locked(['user','coordinator','moderator','admin']);
// Include necessary files and initialize Auth class
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
$auth = new Auth();

// Handle form submission
if (isset($_REQUEST['btn-submit'])) {
    $oldPassword = $_REQUEST['oldPassword'];
    $newPassword = $_REQUEST['newPassword'];
    $confirmPassword = $_REQUEST['confirmPassword'];

    $errorMessage = [];

    // Validate the form fields
    if (empty($oldPassword)) {
        $errorMessage['oldPassword'] = "Old Password can't be empty";
    }

    if (empty($newPassword)) {
        $errorMessage['newPassword'] = "New Password can't be empty";
    } elseif (strlen($newPassword) < 6) {
        $errorMessage['newPassword'] = "New Password must be at least 6 characters";
    }

    if (empty($confirmPassword)) {
        $errorMessage['confirmPassword'] = "Confirm Password can't be empty";
    } elseif ($newPassword !== $confirmPassword) {
        $errorMessage['confirmPassword'] = "New Password and Confirm Password must match";
    }

    if (empty($errorMessage)) {
        // Check if old password matches the current password
        $currentUser = App::getUser();
        $currentPassword = $currentUser['password'];
        if ($currentPassword === md5($oldPassword)) {
            // Change password
            $result = $auth->changePassword(App::getUser()['email'],$newPassword);
            if (!$result['error']) {
                $successMessage = 'Password changed successfully!';
            } else {
                $errorMessage['general'] = 'Failed to change password. Please try again.';
            }
        } else {
            $errorMessage['oldPassword'] = 'Old Password is incorrect';
        }
    }
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Change Password</h1>
    </div>


    <!-- Change Password Form -->
    <form method="post">
    <!-- Display success or error messages -->
    <?php if(isset($successMessage)) {?>
        <div class="alert alert-success">
           <?php echo $successMessage;?>
        </div>
    <?php }else if (isset($errorMessage['general'])){ ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $errorMessage['general']; ?>
        </div>
    <?php } ?>
        <div class="mb-3">
            <label for="oldPassword" class="form-label">Old Password</label>
            <input type="password" class="form-control" id="oldPassword" name="oldPassword" required>
            <?php if (isset($errorMessage['oldPassword'])): ?>
                <div class="text-danger"><?php echo $errorMessage['oldPassword']; ?></div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label for="newPassword" class="form-label">New Password</label>
            <input type="password" class="form-control" id="newPassword" name="newPassword" required>
            <?php if (isset($errorMessage['newPassword'])): ?>
                <div class="text-danger"><?php echo $errorMessage['newPassword']; ?></div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
            <?php if (isset($errorMessage['confirmPassword'])): ?>
                <div class="text-danger"><?php echo $errorMessage['confirmPassword']; ?></div>
            <?php endif; ?>
        </div>
        <a href="<?php echo route('admin')?>" class="btn btn-secondary">Back</a>
        <button type="submit" name="btn-submit" class="btn btn-primary">Change Password</button>
    </form>
</main>
