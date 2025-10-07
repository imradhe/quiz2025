<?php
//errors();
// If necessary, add authentication or permission checks here
locked(['admin', 'moderator', 'coordinator']);

// Include necessary files
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');

// Main content
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Add School</h1>
    </div>

    <!-- School Creation Form -->
    <form method="POST" class="container">
        <?php
        DB::connect();
        $coordinators = DB::select('users', 'email', "role='coordinator' AND status <> 'deleted'")->fetchAll();
        $moderators = DB::select('users', 'email', "(role='moderator' OR role='admin') AND status <> 'deleted'")->fetchAll();
        DB::close();
        if(App::getUser()['role'] == 'coordinator') $coordinators = [['email' => App::getUser()['email']]];
        if(App::getUser()['role'] == 'moderator') $moderators = [['email' => App::getUser()['email']]];

        // Check if the form is submitted
        if (isset($_REQUEST['btn-submit'])) {
            controller('School');
            // Create an instance of the School class
            $schoolInstance = new School();

            // Create an array with school data from the form
            $newSchoolData = [
                'name' => $_REQUEST['name'],
                'city' => $_REQUEST['city'],
                'coordinatorEmail' => $_REQUEST['coordinatorEmail'],
                'moderatorEmail' => $_REQUEST['moderatorEmail'],
            ];

            // Call the createSchool method to add the school
            $newSchoolResult = $schoolInstance->createSchool($newSchoolData);

            // Check for errors and display messages
            if ($newSchoolResult['error']) {
                echo '<div class="alert alert-danger" role="alert">';
                foreach ($newSchoolResult['errorMsgs'] as $error) {
                    if (!empty($error)) {
                        echo $error . '<br>';
                    }
                }
                echo '</div>';
            } else {
                // Redirect to the school list page on success
                ?>
                <script>
                    window.location.href = "<?php echo route('admin/schools'); ?>"
                </script>
                <?php
            }
        }
        ?>

        <div class="row">

            <div class="col-6 mb-3">
                <label for="name" class="form-label">School Name</label>
                <input type="name" class="form-control" id="name" name="name" value="<?php echo $_REQUEST['name']; ?>"
                    required>
                <strong id="nameIDMsg" class="text-danger"></strong>
            </div>

            <div class="col-6 mb-3">
                <label for="city" class="form-label">City</label>
                <input type="city" class="form-control" id="city" name="city" value="<?php echo $_REQUEST['city']; ?>"
                    required>
                <strong id="cityMsg" class="text-danger"></strong>
            </div>

            <div class="col-6 mb-3">
                <label for="coordinatorEmail" class="form-label">Coordinator</label>

                <select class="form-control" id="coordinatorEmail" name="coordinatorEmail" required>
                    <?php foreach ($coordinators as $coordinator): ?>
                        <option value="<?php echo $coordinator['email']?>" <?php echo ($_REQUEST['coordinatorEmail'] == $coordinator['email']) ? "selected" : ""; ?>>
                            <?php echo $coordinator['email']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <strong id="coordinatorEmailMsg" class="text-danger"></strong>
            </div>

            <div class="col-6 mb-3">
                <label for="moderatorEmail" class="form-label">Moderator</label>

                <select class="form-control" id="moderatorEmail" name="moderatorEmail" required>
                    <?php foreach ($moderators as $moderator): ?>
                        <option value="<?php echo $moderator['email']?>" <?php echo ($_REQUEST['moderatorEmail'] == $moderator['email']) ? "selected" : ""; ?>>
                            <?php echo $moderator['email']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <strong id="moderatorEmailMsg" class="text-danger"></strong>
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