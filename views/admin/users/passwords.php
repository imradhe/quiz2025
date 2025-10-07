<?php
errors();
locked(['admin']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
$auth = new Auth();

// Get all users
$users = $auth->getUsers();

// Handle form submission
if (isset($_REQUEST['btn-submit'])) {
    $selectedEmail = $_REQUEST['userEmail'];
    $newPassword = $_REQUEST['newPassword'];

    $errorMessage = [];


    if (empty($errorMessage)) {
        // Change password
        $result = $auth->changePassword($selectedEmail, $newPassword);

        if (!$result['error']) {
            $successMessage = 'Password changed successfully!';
        } else {
            $errorMessage['general'] = 'Failed to change password. Please try again.';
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
        <!-- Dropdown for selecting user email -->
        <div class="mb-3">
            <label for="userEmail" class="form-label">Select User Email</label>
            <select class="form-select" name="userEmail" required>
                <?php foreach ($users as $user): ?>
                    <option value="<?php echo $user['email']; ?>"><?php echo $user['email']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Display success or error messages -->
        <?php if(isset($successMessage)) {?>
            <div class="alert alert-success">
               <?php echo $successMessage;?>
            </div>
        <?php } else if (isset($errorMessage['general'])){ ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $errorMessage['general']; ?>
            </div>
        <?php } ?>

        <!-- New Password input field -->
        <div class="mb-3">
            <label for="newPassword" class="form-label">New Password</label>
            <input type="password" class="form-control" id="newPassword" name="newPassword" required>
            <?php if (isset($errorMessage['newPassword'])): ?>
                <div class="text-danger"><?php echo $errorMessage['newPassword']; ?></div>
            <?php endif; ?>
        </div>

        <!-- Back and Change Password buttons -->
        <a href="<?php echo route('admin')?>" class="btn btn-secondary">Back</a>
        <button type="submit" name="btn-submit" class="btn btn-primary">Change Password</button>
    </form>
</main>
