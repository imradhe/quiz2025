<!DOCTYPE html>
<html lang="en" class="h-100">
<title>Check Status - QUIZ 2025</title>
<?php include('views/partials/head.php'); ?>

<head>
  <meta property="og:title" content="Check Status - QUIZ 2025" />
  <style>
    <?php include("assets/css/forms.css") ?>
  </style>
</head>

<body class="bg-dark bg-quiz text-quiz">


  <div class="cover-container text-center d-flex w-100 p-3 mx-auto flex-column">

    <?php backButton('register'); ?>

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
        <h2 class="fw-bolder h1">Check Status</h2>
        </h3>
      </div>
    </header>

    <main class="text-quiz text-center">

      <form id="register" method="post" autocomplete="off">
        <section>
          <?php
          controller('Participant');
          $participant = new Participant();
          $register['error'] = true;
          if (isset($_REQUEST['btn-submit'])) {
                

            $_REQUEST['participantDOB'] = str_pad($_REQUEST['participantDOBYear'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($_REQUEST['participantDOBMonth'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($_REQUEST['participantDOBDate'], 2, "0", STR_PAD_LEFT);

            $participant = $participant->getParticipant($_REQUEST['id']);
            if ($_REQUEST['participantDOB'] == $participant['dob'])
              $register['error'] = false;
            
            

            if ($register['error']) {
              ?>

              <div class="alert alert-danger mx-4 mb-5" role="alert">
                Date of Birth doesn't match
            <h5 class="text-quiz">For any changes in details</h5>

<a target="_blank" href="https://wa.me/+918019423325?text=Please update my details%0A%0AParticipant ID: <?php echo $participant['id'];?>%0AName: <?php echo $participant['name'];?>%0AFather Name: <?php echo $participant['fatherName'];?>%0ADOB: <?php echo $_REQUEST['participantDOBDate']."-".$_REQUEST['participantDOBMonth']."-".$_REQUEST['participantDOBYear'];?>%0AClass: <?php echo $participant['class'];?>%0A%0AThank You"
      class="btn btn-danger text-white rounded-pill mx-3 mb-2"><i class="bi bi-whatsapp" aria-hidden="true"></i> Send Message</a>
              </div>
              <?php

            }

          }
          ?>



          <div class="mb-3">
            <label for="id" class="form-label">Participant ID</label>
            <input type="id" class="form-control" name="id" id="id" placeholder="Enter your Participant ID" required
              value="<?php echo (empty($_REQUEST['id'])) ? "" : $_REQUEST['id']; ?>" />
            <strong id="idMsg" class="text-danger errorMsg my-2 fw-bolder"></strong>
          </div>

          <div class="mb-3">
            <label for="participantDOBDate" class="form-label">Date of Birth</label>
            <div class="input-group">
              <select class="form-select mx-2" aria-label="Select participantDOBDate" required id="participantDOBDate"
                name="participantDOBDate" class="form-control" required>
                <option selected hidden disabled>
                  DD
                </option>
                <?php for ($i = 1; $i <= 31; $i++) { ?>
                  <option <?php echo ($i == $_REQUEST['participantDOBDate']) ? "selected" : ''; ?>
                    value="<?php echo $i; ?>">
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
                  <option <?php echo ($i == $_REQUEST['participantDOBMonth']) ? "selected" : ''; ?>
                    value="<?php echo $i; ?>">
                    <?php echo date('F', strtotime('01.' . $i . '.2001')) ?>
                  </option>
                <?php } ?>
              </select>

              <select class="form-select mx-2" aria-label="Select participantDOBYear" required id="participantDOBYear"
                name="participantDOBYear" class="form-control" required>
                <option selected hidden disabled>
                  YYYY
                </option>
                <?php for ($i = Participant::MIN_YEAR; $i <= Participant::MAX_YEAR; $i++) { ?>
                  <option <?php echo ($i == $_REQUEST['participantDOBYear']) ? "selected" : ''; ?>
                    value="<?php echo $i; ?>">
                    <?php echo $i ?>
                  </option>
                <?php } ?>
              </select>
            </div>
            <strong id="participantDOBMsg" class="text-danger errorMsg my-3 fw-bolder"></strong>
          </div>


          <button type="submit" name="btn-submit" id="btn-submit" class="mt-3 btn-quiz btn">
            Check <i class="fa fa-check2-circle-right"></i>
          </button>

          <?php
          if (!$register['error']) {
            ?>

            <div class="alert alert-success border-rounded px-4 my-3" role="alert">

            <h5 class="text-quiz">For any changes in details</h5>

<a target="_blank" href="https://wa.me/+918019423325?text=Please update my details%0A%0AParticipant ID: <?php echo $participant['id'];?>%0AName: <?php echo $participant['name'];?>%0AFather Name: <?php echo $participant['fatherName'];?>%0ADOB: <?php echo $_REQUEST['participantDOBDate']."-".$_REQUEST['participantDOBMonth']."-".$_REQUEST['participantDOBYear'];?>%0AClass: <?php echo $participant['class'];?>%0A%0AThank You"
      class="btn btn-danger text-white rounded-pill mx-3 mb-2"><i class="bi bi-whatsapp" aria-hidden="true"></i> Send Message</a>

              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead class="bg-quiz-secondary">
                    <tr>
                      <th>Status</th>
                      <th>Team ID</th>
                      <th>ID</th>
                      <th>Name</th>
                      <th>Class</th>
                      <th>DOB</th>
                      <th>School</th>
                      <th>Home Town</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $teamID = $participant['teamID'];
                    $id = $participant['id'];
                    $name = $participant['name'];
                    $class = $participant['class'];
                    $dob = $participant['dob'];
                    $status = $participant['status'];
                    $school = $participant['school'];
                    $homeTown = $participant['homeTown'];

                    echo "<tr>
                    <td>$status</td>
            <td>$teamID</td>
            <td>$id</td>
            <td>$name</td>
            <td>$class</td>
            <td class='text-nowrap'>$dob</td>
            <td>$school</td>
            <td>$homeTown</td>
          </tr>";
                    ?>
                  </tbody>
                </table>
              </div>

              <a target="_blank" href="https://chat.whatsapp.com/DyHRcVkLUTYIlL7eoZMDqe"
                class="btn btn-success text-white rounded-pill mx-3 mb-2"><i class="bi bi-whatsapp" aria-hidden="true"></i> Join Whatsapp Group</a>
            </div>

            <?php


            unset($_REQUEST);
            exit;
          }

          ?>
          <footer class="mt-5">
            <?php include('views/partials/footer.php'); ?>
          </footer>
        </section>

      </form>

    </main>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.0.0/core.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/md5.js"></script>

  <script>



    let idError = true;
    let participantDOBDateError = true;
    let participantDOBMonthError = true;
    let participantDOBYearError = true;



    let id = document.querySelector("#id");
    let participantDOBDate = document.querySelector("#participantDOBDate");
    let participantDOBMonth = document.querySelector("#participantDOBMonth");
    let participantDOBYear = document.querySelector("#participantDOBYear");


    checkErrors()

    function validateid() {
      let idValue = id.value;
      let idMsg = document.querySelector("#idMsg");
      const re = /^(KE)(S|J|M)([0-9]{4})$/;
      if (id.value.trim() == "") {
        idError = true;
        checkErrors();
        idMsg.innerText = "Participant ID can't be empty";
        id.classList.add("is-invalid");
      } else if (!re.test(idValue)) {
        idError = true;
        checkErrors();
        idMsg.innerText = "Invalid Participant ID";
        id.classList.add("is-invalid");
      } else {
        idError = false;
        checkErrors();
        id.classList.remove("is-invalid");
        id.classList.add("is-valid");
        idMsg.innerText = "";
      }
    }

    id.addEventListener("focusout", function () {
      validateid()
    })
    id.addEventListener("keyup", function () {
      validateid()
    })


    function validateparticipantDOBDate() {
      let participantDOBDateValue = participantDOBDate.value;
      let participantDOBMsg = document.querySelector("#participantDOBMsg");
      if (participantDOBDate.selectedIndex == 0) {
        participantDOBDateError = true;
        checkErrors();
        participantDOBMsg.innerText = "Invalid Date";
        participantDOBDate.classList.add("is-invalid");
      } else {
        participantDOBDateError = false;
        checkErrors();
        participantDOBDate.classList.remove("is-invalid");
        participantDOBDate.classList.add("is-valid");
        participantDOBMsg.innerText = "";
      }
    }

    participantDOBDate.addEventListener("focusout", function () {
      validateparticipantDOBDate()
    })
    participantDOBDate.addEventListener("keyup", function () {
      validateparticipantDOBDate()
    })


    function validateparticipantDOBMonth() {
      let participantDOBMonthValue = participantDOBMonth.value;
      let participantDOBMsg = document.querySelector("#participantDOBMsg");
      if (participantDOBMonth.selectedIndex == 0) {
        participantDOBMonthError = true;
        checkErrors();
        participantDOBMsg.innerText = "Invalid Date";
        participantDOBMonth.classList.add("is-invalid");
      } else {
        participantDOBMonthError = false;
        checkErrors();
        participantDOBMonth.classList.remove("is-invalid");
        participantDOBMonth.classList.add("is-valid");
        participantDOBMsg.innerText = "";
      }
    }

    participantDOBMonth.addEventListener("focusout", function () {
      validateparticipantDOBMonth()
    })
    participantDOBMonth.addEventListener("keyup", function () {
      validateparticipantDOBMonth()
    })

    function validateparticipantDOBYear() {
      let participantDOBYearValue = participantDOBYear.value;
      let participantDOBMsg = document.querySelector("#participantDOBMsg");
      if (participantDOBYear.selectedIndex == 0) {
        participantDOBYearError = true;
        checkErrors();
        participantDOBMsg.innerText = "Invalid Date";
        participantDOBYear.classList.add("is-invalid");
      } else {
        participantDOBYearError = false;
        checkErrors();
        participantDOBYear.classList.remove("is-invalid");
        participantDOBYear.classList.add("is-valid");
        participantDOBMsg.innerText = "";
      }
    }

    participantDOBYear.addEventListener("focusout", function () {
      validateparticipantDOBYear()
    })
    participantDOBYear.addEventListener("keyup", function () {
      validateparticipantDOBYear()
    })


    function checkErrors() {
      errors =
        idError +
        participantDOBDateError +
        participantDOBMonthError +
        participantDOBYearError

      if (errors) {
        document.querySelector("#btn-submit").disabled = true;
      } else {
        document.querySelector("#btn-submit").disabled = false;
      }
    }

    <?php if (isset($_REQUEST['btn-submit'])) { ?>
      validateid()
      validateparticipantDOBDate()

      validateparticipantDOBMonth()

      validateparticipantDOBYear()
    <?php }


    if (!empty($register['errorMsgs']['id'])) {
      ?>
      id.classList.remove('is-valid')
      id.classList.add('is-invalid')
      idMsg.innerText = "Invalid Participant ID"
      <?php
    }
    ?>
  </script>


</body>

</html>