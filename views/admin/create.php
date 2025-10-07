<?php
// errors(1);
locked(['admin','moderator','coordinator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
$members = $participants;
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2"> School Wise Registration
        </h1>
    </div>

    <head>
        <style type="text/css">
            th {
                text-transform: capitalize;
            }

            .action-btn {
                margin-right: 5px;
            }

            label {
                font-size: 16px;
                font-weight: bold;
            }

            small kbd {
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
                height: 12px !important;
                cursor: pointer !important;
            }
        </style>
    </head>


    <?php
    controller('Participant');
    $participant = Participant::getParticipant($_REQUEST['id']);
    if (isset($_POST['btn-create'])) {
        $register = new Participant();
        $data = [];
        $data['name'] = $_REQUEST['name'];
        $data['dob'] = $_REQUEST['dob'];
        $data['class'] = $_REQUEST['class'];
        $data['fatherName'] = $_REQUEST['fatherName'];
        $data['school'] = $_REQUEST['school'];
        $data['homeTown'] = $_REQUEST['homeTown'];
        $data['verifiedAt'] = getTime();
        $data['verifiedBy'] = App::getUser()['email'];
        // print_r($data);
        $register = $register->schoolWiseRegistration1($data); 

            // Check for errors and display messages
            if ($register['error']) {
                echo '<div class="alert alert-danger" role="alert">';
                foreach ($register['errorMsgs'] as $error) {
                    
                    foreach ($error as $value) {
                        if (!empty($value)) {
                            echo $value . '<br>';
                        }
                    }
                }
                echo '</div>';
            } else {
                // Redirect to the school list page on success
                ?>
                <script>

                    window.location.href = "<?php echo route('admin/'.$_REQUEST['back']); ?>";

                   
                </script>
                <?php
            }
        }
    
    
    ?>
    <form method="post" autocomplete="off">
            <h4>Register Participant</h4>
        <div class="row">
            <div class="mb-3 col-6">
                <label for="school" class="form-label">School</label>
                <input type="text" class="form-control" id="school" name="school"
                    value="<?php echo $_REQUEST['school']; ?>" required readonly>
            </div>
            <div class="mb-3 col-6">
                <label for="homeTown" class="form-label">City</label>
                <input type="text" class="form-control" id="homeTown" name="homeTown"
                    value="<?php echo $_REQUEST['homeTown']; ?>" required readonly>
            </div>
            <div class="mb-3 col-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="<?php echo isset($_REQUEST['name']) ? $_REQUEST['name'] : $participant['name']; ?>" required >
            </div>


            <div class="mb-3 col-6">
                <label for="dob" class="form-label">Date of Birth</label>
                <input type="date" class="form-control" id="dob" name="dob"
                    value="<?php echo isset($_REQUEST['dob']) ? $_REQUEST['dob'] : $participant['dob']; ?>"
                    required>
            </div>
            
            
            <div class="mb-3 col-6">
                <label for="class" class="form-label">Class</label>
                <select class="form-select" aria-label="Select class" required id="class" name="class"
              class="form-control" required>
              <option selected hidden disabled>
                Select your Class/Grade
              </option>
              <?php for ($i = Participant::MIN_CLASS; $i <= Participant::MAX_CLASS; $i++) { ?>
                <option <?php echo ($i == $_REQUEST['class'] || $i == $participant['class'] ) ? "selected" : ''; ?> value="<?php echo $i; ?>">
                  <?php echo $i; ?>th
                </option>
              <?php } ?>
            </select>
            </div>
            
            <div class="mb-3 col-6">
                <label for="fatherName" class="form-label">Father's Name</label>
                <input type="text" class="form-control" id="fatherName" name="fatherName"
                value="<?php echo isset($_REQUEST['fatherName']) ? $_REQUEST['fatherName'] : $participant['fatherName']; ?>"  required>
            </div>
            
        </div>
        <a href="<?php echo route('admin/' . $_REQUEST['back']) ?>" class="btn btn-secondary">Back</a>
        <button type="submit" name="btn-create" class="btn btn-primary">Register</button>
    </form>

</main>
</div>
</body>

</html>