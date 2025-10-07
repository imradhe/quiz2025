<?php
locked(['admin','moderator','coordinator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
$members = $participants;
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Edit Participant -
            <?php echo $_REQUEST['id'] ?>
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

    $p1=new Participant();
    $cateOfParticipant=$p1->getTeamCategory($_REQUEST['teamID']);

    if($cateOfParticipant=="J"){
        $minclass=5;
        $maxclass=6;
    }
    elseif ($cateOfParticipant=="S") {
         $minclass=7;
         $maxclass=8;
    }else{
         $minclass=9;
         $maxclass=10;
    }


    if (isset($_POST['btn-submit'])) {

        $register = new Participant();
        $data = [];
        $data['name'] = $_REQUEST['name'];
        $data['email'] = $_REQUEST['email'];
        $data['phone'] = $_REQUEST['phone'];
        $data['dob'] = $_REQUEST['dob'];
        $data['class'] = $_REQUEST['class'];
        $data['school'] = $_REQUEST['school'];
        $data['homeTown'] = $_REQUEST['homeTown'];
        $data['fatherName'] = $_REQUEST['fatherName'];
        $data['status'] = $_REQUEST['status'];
        $data['verifiedAt'] = getTime();
        $data['verifiedBy'] = App::getUser()['email'];
        $register = $register->edit($participant['id'], $data);
        
        if (empty($register['errors'])) {

            ?>
            <script>
                window.location.href = "<?php echo route('admin/'.$_REQUEST['back']); ?>"
            </script>
        <?php
        } else {
            echo "Internal Server Error";
            exit;
        }

    }
    ?>
    <form action="" method="post">
        <div class="row">
            <div class="mb-3 col-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="<?php echo isset($_REQUEST['name']) ? $_REQUEST['name'] : $participant['name']; ?>" required>
            </div>
            <div class="mb-3 col-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="<?php echo isset($_REQUEST['email']) ? $_REQUEST['email'] : $participant['email']; ?>">
            </div>
        </div>
        <div class="row">
            <div class="mb-3 col-6">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo isset($_REQUEST['phone']) ? $_REQUEST['phone'] : $participant['phone']; ?>">
            </div>
            <div class="mb-3 col-6">
                <label for="dob" class="form-label">Date of Birth</label>
                <input type="date" class="form-control" id="dob" name="dob"
                    value="<?php echo isset($_REQUEST['dob']) ? $_REQUEST['dob'] : $participant['dob']; ?>"
                    required>
            </div>
        </div>
        <div class="row">
            <div class="mb-3 col-6">
                <label for="class" class="form-label">Class</label>
                <select class="form-select" aria-label="Select class" required id="class" name="class"
              class="form-control" required>
              <option selected hidden disabled>
                Select your Class/Grade
              </option>
              <?php for ($i = $minclass; $i <= $maxclass; $i++) { ?>
                <option <?php echo ($i == $_REQUEST['class'] || $i == $participant['class'] ) ? "selected" : ''; ?> value="<?php echo $i; ?>">
                  <?php echo $i; ?>th
                </option>
              <?php } ?>
            </select>
            </div>
            <div class="mb-3 col-6">
                <label for="school" class="form-label">School</label>
                <input type="text" class="form-control" id="school" name="school"
                    value="<?php echo $participant['school']; ?>" required <?php if(Participant::getParticipant($_REQUEST['id'])['type'] == 'school') echo "readonly";?>>
            </div>
        </div>
        <div class="row">
            <div class="mb-3 col-6">
                <label for="homeTown" class="form-label">Home Town</label>
                <input type="text" class="form-control" id="homeTown" name="homeTown"
                    value="<?php echo $participant['homeTown']; ?>" required <?php if(Participant::getParticipant($_REQUEST['id'])['type'] == 'school') echo "readonly";?>>
            </div>
            <div class="mb-3 col-6">
                <label for="fatherName" class="form-label">Father's Name</label>
                <input type="text" class="form-control" id="fatherName" name="fatherName"
                    value="<?php echo $participant['fatherName']; ?>" required>
            </div>
        <div class="mb-3 col-6">
            <label for="type" class="form-label">Type</label>
            <select class="form-select" id="type" name="type" required>
                <option value="individual" <?php echo ($participant['type'] == 'individual') ? 'selected' : ''; ?>>Individual
                </option>
                <option value="school" <?php echo ($participant['type'] == 'school') ? 'selected' : ''; ?>>School Wise
                </option>
                <!-- Add more options as needed -->
            </select>
        </div>
        <div class="mb-3 col-6">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
                <option value="verified" <?php echo ($participant['status'] == 'verified') ? 'selected' : ''; ?>>Verified
                </option>
                <option value="pending" <?php echo ($participant['status'] == 'pending') ? 'selected' : ''; ?>>Pending
                </option>
                <option value="deleted" <?php echo ($participant['status'] == 'deleted') ? 'selected' : ''; ?>>Deleted
                </option>
                <!-- Add more options as needed -->
            </select>
        </div> 
        </div>
        <a href="<?php echo route('admin/' . $_REQUEST['back']) ?>" class="btn btn-secondary">Back</a>
        <button type="submit" name="btn-submit" class="btn btn-primary">Update</button>
    </form>

</main>
</div>
</body>

</html>