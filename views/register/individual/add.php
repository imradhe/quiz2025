<?php 

//errors(1);
DB::connect();
$participants = DB::select('participants', '*', 'name IS NOT NULL AND status <> "deleted"')->fetchAll();
DB::close();

?>

<!DOCTYPE html>
<html lang="en" class="h-100">
<?php title("Create Team - Individual Registration - QUIZ 2025");?>
<?php include('views/partials/head.php'); ?>

<head>
  <style>
    <?php include("assets/css/forms.css") ?>
  </style>
  <!-- Jquery -->
  <script src="<?php assets("jquery/jquery.min.js");?>"></script>

</head>

<body class="bg-dark bg-quiz text-quiz">


  <div id="register" class="cover-container text-center d-flex w-100 p-3 mx-auto flex-column">

    <?php backButton('register/individual'); ?>

    <header class="mb-2 pt-4">
      <a href="<?php echo home(); ?>" style="text-decoration: none; font-weight: bolder">
        <div>
          <img src="<?php assets('img/logo.png'); ?>" alt="Swami Vivekananda Yuvajana Samiti" class="img-fluid"
            style="max-height: 10vh" />
          <h4 class="mb-0 fw-bolder">
            Swami Vivekananda Yuvajana Samiti
          </h4>
        </div>
      </a>
      <div class="text-quiz mt-1">
        <h1 class="text-quiz text-center fw-bolder">
          QUIZ 2025
        </h1>
        <!-- <h2 class="fw-bolder h1">Create your Team</h2> -->
        <h2 class="fw-bolder h3">Create Team</h2>
        <h3 class="mt-4 fw-bolder text-quiz-secondary"><span class="badge bg-quiz-secondary">Team Mates</span>
        </h3>
      </div>
    </header>

    <main class="text-quiz text-center">

    <div class="alert alert-info">Registrations Closed!</div>
      <form id="register" method="post" autocomplete="off" class="d-none">
        <section>
          <?php
          controller('Participant');
          $participant = new Participant();
          $register = "";
          if (isset($_REQUEST['btn-submit'])) {


            $_REQUEST['participantDOB'] = str_pad($_REQUEST['participantDOBYear'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($_REQUEST['participantDOBMonth'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($_REQUEST['participantDOBDate'], 2, "0", STR_PAD_LEFT);

            $_REQUEST['participantDOB2'] = str_pad($_REQUEST['participantDOB2Year'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($_REQUEST['participantDOB2Month'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($_REQUEST['participantDOB2Date'], 2, "0", STR_PAD_LEFT);
            
            $register = $participant->createTeam($_REQUEST['participantID1'],$_REQUEST['participantDOB'],$_REQUEST['participantID2'],$_REQUEST['participantDOB2']);


            if (!$register['error']) {
              ?>
              <div class="alert alert-success mx-4 mb-5" role="alert">
                <h3 class="fw-bolder">Success!</h3>
                <p class="m-0">Team Created succesfully. Click the button below to join our whatsapp group</p>
                <a target="_blank" href="https://chat.whatsapp.com/DyHRcVkLUTYIlL7eoZMDqe"
                  class="btn btn-danger mx-3 mb-2"><i class="bi bi-whatsapp" aria-hidden="true"></i> Join Whatsapp Group</a>
              </div>

              <?php
              // notify participants through email:
              controller('SendEmail');

              $mailerObj=new SendEmail();

              $subject="Vivekananda Quiz 2025";
              
              $emailBody="<b>Congratulations</b><br><p>You have successfully registered for Vivekananda Quiz 2025. </p> For more details:  <a target='_blank' href='https://chat.whatsapp.com/DyHRcVkLUTYIlL7eoZMDqe' class='btn btn-danger mx-3 mb-2'><i class='bi bi-whatsapp' aria-hidden='true'></i> Join Whatsapp Group</a>";

              // $mailerObj->sendmail($register['email'],$subject,$emailBody);

              unset($_REQUEST);
              exit;
            }
            else{
              echo '<div class="alert alert-danger" role="alert">'.$register['errorMsgs'].'</div>';
            }

          }
          ?>

           <div class="mb-3">
            <label for="participantID1" class="form-label">Participant 1 ID</label>
            <input type="participantID1" class="form-control" name="participantID1" id="participantID1"
              placeholder="Enter Participant 1 ID" required
              value="<?php echo (empty($_REQUEST['participantID1'])) ? "" : $_REQUEST['participantID1']; ?>" />
            <strong id="participantID1Msg" class="text-danger errorMsg my-2 fw-bolder"></strong>
          </div>

                    <div class="mb-3">
            <label for="participantDOBDate" class="form-label">Participant 1 DOB</label>
            <div class="input-group">
              <select class="form-select mx-2" aria-label="Select participantDOBDate" required id="participantDOBDate"
                name="participantDOBDate" class="form-control" required>
                <option selected hidden disabled>
                  DD
                </option>
                <?php for ($i = 1; $i <= 31; $i++) { ?>
                  <option <?php echo ($i == $_REQUEST['participantDOBDate']) ? "selected" : ''; ?> value="<?php echo $i; ?>">
                    <?php echo $i ?>
                  </option>
                <?php } ?>
              </select>

              <select class="form-select mx-2" aria-label="Select participantDOBMonth" required id="participantDOBMonth"
                name="participantDOBMonth" class="form-control" required>
                <option selected hidden disabled>
                  MM
                </option>
                <?php for ($i = 1; $i <= 12; $i++) { ?>
                  <option <?php echo ($i == $_REQUEST['participantDOBMonth']) ? "selected" : ''; ?> value="<?php echo $i; ?>">
                    <?php echo date('F', strtotime('01.' . $i . '.2001')) ?>
                  </option>
                <?php } ?>
              </select>

              <select class="form-select mx-2" aria-label="Select participantDOBYear" required id="participantDOBYear"
                name="participantDOBYear" class="form-control" required>
                <option selected hidden disabled>
                  YYYY
                </option>
                <?php for ($i = $participant::MIN_YEAR; $i <= $participant::MAX_YEAR; $i++) { ?>
                  <option <?php echo ($i == $_REQUEST['participantDOBYear']) ? "selected" : ''; ?> value="<?php echo $i; ?>">
                    <?php echo $i ?>
                  </option>
                <?php } ?>
              </select>
            </div>
            <strong id="participantDOBMsg" class="text-danger errorMsg my-3 fw-bolder"></strong>
          </div>

          <div class="mb-3">
            <label for="participantID2" class="form-label">Participant 2 ID</label>
            <input type="participantID2" class="form-control" name="participantID2" id="participantID2"
              placeholder="Enter Participant 2 ID" required
              value="<?php echo (empty($_REQUEST['participantID2'])) ? "" : $_REQUEST['participantID2']; ?>" />
            <strong id="participantID2Msg" class="text-danger errorMsg my-2 fw-bolder"></strong>
          </div>

                    <div class="mb-3">
            <label for="participantDOB2Date" class="form-label">Participant 2 DOB</label>
            <div class="input-group">
              <select class="form-select mx-2" aria-label="Select participantDOB2Date" required id="participantDOB2Date"
                name="participantDOB2Date" class="form-control" required>
                <option selected hidden disabled>
                  DD
                </option>
                <?php for ($i = 1; $i <= 31; $i++) { ?>
                  <option <?php echo ($i == $_REQUEST['participantDOB2Date']) ? "selected" : ''; ?> value="<?php echo $i; ?>">
                    <?php echo $i ?>
                  </option>
                <?php } ?>
              </select>

              <select class="form-select mx-2" aria-label="Select participantDOB2Month" required id="participantDOB2Month"
                name="participantDOB2Month" class="form-control" required>
                <option selected hidden disabled>
                  MM
                </option>
                <?php for ($i = 1; $i <= 12; $i++) { ?>
                  <option <?php echo ($i == $_REQUEST['participantDOB2Month']) ? "selected" : ''; ?> value="<?php echo $i; ?>">
                    <?php echo date('F', strtotime('01.' . $i . '.2001')) ?>
                  </option>
                <?php } ?>
              </select>

              <select class="form-select mx-2" aria-label="Select participantDOB2Year" required id="participantDOB2Year"
                name="participantDOB2Year" class="form-control" required>
                <option selected hidden disabled>
                  YYYY
                </option>
                <?php for ($i = $participant::MIN_YEAR; $i <= $participant::MAX_YEAR; $i++) { ?>
                  <option <?php echo ($i == $_REQUEST['participantDOB2Year']) ? "selected" : ''; ?> value="<?php echo $i; ?>">
                    <?php echo $i ?>
                  </option>
                <?php } ?>
              </select>
            </div>
            <strong id="participantDOB2Msg" class="text-danger errorMsg my-3 fw-bolder"></strong>
          </div>

          <div class="mb-3 bg-quiz-primary form-control form-inline">
            <label class="form-check-label user-select-none" for="participantAgreement">
              Read the <a target="_blank" href="<?php echo route('#guidelines') ?>">Guidelines</a> clearly before
              proceeding with the registration
            </label>
          </div>
          <label class="h5">Haven't registered yet? <b><a href="<?php echo route('register/individual/create') ?>"
                style="text-decoration:underline !important;">Register</a></b></label>

          <button type="submit" name="btn-submit" id="btn-submit" class="mt-3 btn-quiz btn">
            Create <i class="fa fa-arrow-circle-right"></i>
          </button>
          <footer class="mt-5">
            <?php include('views/partials/footer.php'); ?>
          </footer>
        </section>

      </form>

    </main>
  </div>



  <script>

  <?php
        DB::connect();
        $participants = DB::select('participants', '*', 'status = "pending" OR status = "verified"')->fetchAll();
        DB::close();

    $participantIDs = [md5("null")];
    foreach ($participants as $participant) {
      $participantIDs[] = md5($participant['id']);
    }
    ?>


    participantIDs = <?php echo json_encode($participantIDs); ?>

    let participantID1Error = true;
    let participantID2Error = true;

    let participantID1 = document.querySelector("#participantID1");
    let participantID2 = document.querySelector("#participantID2");

    checkErrors();

    function validateparticipantID1() {
      
      let participantID1Value = participantID1.value;

      let participantID1Msg = document.querySelector("#participantID1");
      const re = /^(KE)([SMJ])([0-9]{4})$/;
      if (participantID1.value.trim() == "") {
        participantID1Error = true;
        checkErrors();
        participantID1Msg.innerText = "Participant ID can't be empty";
        participantID1.classList.add("is-invalid");
      } else if (!re.test(participantID1Value)) {
        participantID1Error = true;
        checkErrors();
        participantID1Msg.innerText = "Invalid Participant ID";
        participantID1.classList.add("is-invalid");
      } else {
        participantID1Error = false;
        checkErrors();
        participantID1.classList.remove("is-invalid");
        participantID1.classList.add("is-valid");
        participantID1Msg.innerText = "";
      }
    }

    participantID1.addEventListener("focusout", function () {
      validateparticipantID1()
    })
    participantID1.addEventListener("keyup", function () {
      validateparticipantID1()
    })

    function validateparticipantID2() {
      let participantID1Value = participantID1.value;
      let participantID2Value = participantID2.value;
      let participantID2Msg = document.querySelector("#participantID2");
      const re = /^(KE)([SMJ])([0-9]{4})$/;
      if (participantID2.value.trim() == "") {
        participantID2Error = true;
        checkErrors();
        participantID2Msg.innerText = "Participant ID can't be empty";
        participantID2.classList.add("is-invalid");
      } else if (!re.test(participantID2Value)) {
        participantID2Error = true;
        checkErrors();
        participantID2Msg.innerText = "Invalid Participant ID";
        participantID2.classList.add("is-invalid");
      } else if (!(participantID1Value[2] === participantID2Value[2])) {
        participantID2Error = true;
        checkErrors();
        participantID2Msg.innerText = "Invalid Participant age group";
        participantID2.classList.add("is-invalid");
      }
      else {
        participantID2Error = false;
        checkErrors();
        participantID2.classList.remove("is-invalid");
        participantID2.classList.add("is-valid");
        participantID2Msg.innerText = "";
      }
    }

    participantID2.addEventListener("focusout", function () {
      validateparticipantID2()
    })
    participantID2.addEventListener("keyup", function () {
      validateparticipantID2()
    })

    function checkErrors() {
      errors =
        participantID1Error +
        participantID2Error

      if (errors) {
        document.querySelector("#btn-submit").disabled = true;
      } else {
        document.querySelector("#btn-submit").disabled = false;
      }
    }

    <?php if (isset($_REQUEST['btn-submit'])) { ?>
      validateparticipantID1();
      validateparticipantID2();
    <?php } ?>

  </script>


</body>

</html>