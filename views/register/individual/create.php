<?php

      //errors(1);

?>

<!DOCTYPE html>
<html lang="en" class="h-100">
<?php title("Individual Registration - Register Participant - QUIZ 2025");?>
<?php include('views/partials/head.php'); ?>

<head>
  <style>
    <?php include("assets/css/forms.css") ?>
  </style>
</head>

<body class="bg-dark bg-quiz text-quiz">


  <div id="register" class="cover-container text-center d-flex w-100 p-3 mx-auto flex-column">

    <?php backButton('register/individual'); ?>

    <header class="mb-2 pt-4">
      <a href="<?php echo home(); ?>" style="text-decoration: none; font-weight: bolder">
        <div>
          <img src="<?php assets('img/logo.png'); ?>" alt="Swami Vivekananda Yuvajana Samiti" class="img-fluid" style="max-height: 10vh" />
          <h4 class="mb-0 fw-bolder">
            Swami Vivekananda Yuvajana Samiti
          </h4>
        </div>
      </a>
      <div class="text-quiz mt-1">
        <h1 class="text-quiz text-center fw-bolder">
          QUIZ 2025
        </h1>
        <h2 class="fw-bolder h1">Individual Registration</h2>
        <!-- <h3 class="fw-bold">Register</h3> -->
        <h3 class="mt-4 fw-bolder text-quiz-secondary"><span class="badge bg-quiz-secondary">Register Participant</span>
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
          if (isset($_REQUEST['btn-submit'])) {


            $_REQUEST['participantDOB'] = str_pad($_REQUEST['participantDOBYear'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($_REQUEST['participantDOBMonth'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($_REQUEST['participantDOBDate'], 2, "0", STR_PAD_LEFT);
            
            $register = $participant->registerParticipant1($_REQUEST['participantName'], $_REQUEST['participantEmail'], $_REQUEST['participantPhone'], $_REQUEST['participantDOB'], $_REQUEST['participantClass'], "individual", $_REQUEST['participantFather'], $_REQUEST['participantSchool'], $_REQUEST['participantHomeTown']);


            if (empty($register['error'])) {
              ?>
              <div class="alert alert-success mx-4 mb-5" role="alert">
                <h3 class="fw-bolder">Success!</h3>
                <p class="m-0">You have registered successfully! <br><br>Note your Participant ID: <b><?= $register['id']; ?></b> </p>

                <!-- <a target="_blank"
                  href="https://wa.me/+918019423325?text=Team Created" class="btn btn-danger mx-3 mb-2"><i
                    class="bi bi-whatsapp" aria-hidden="true"></i> Send Screenshot</a> -->
              
              </div>
              <a target="_blank"
                  href="https://chat.whatsapp.com/DyHRcVkLUTYIlL7eoZMDqe" class="btn btn-danger mx-3 mb-2"><i
                    class="bi bi-whatsapp" aria-hidden="true"></i> Join Whatsapp Group</a>
              <?php

              // notify through mail: 
              
              controller('SendEmail');

              $mailerObj=new SendEmail();

              $subject="Vivekananda Quiz 2025";
              
              $emailBody="<b>Congratulations</b><br> <p>You have successfully registered for Vivekananda Quiz 2025. </p> <br>
                Note your Participant ID: <b>".$register['id']."</b><br><br>For more details:  <a target='_blank' href='https://chat.whatsapp.com/DyHRcVkLUTYIlL7eoZMDqe' class='btn btn-danger mx-3 mb-2'>Join Whatsapp Group</a>";
                

              $mailerObj->sendmail($register['email'],$subject,$emailBody);
              
              unset($_REQUEST);
              exit;
            }

          }
          ?>

          <div class="mb-3">
            <label for="participantName" class="form-label">Participant Name</label>
            <input type="participantName" class="form-control" name="participantName" id="participantName"
              placeholder="Enter your name" required
              value="<?php echo (empty($_REQUEST['participantName'])) ? "" : $_REQUEST['participantName']; ?>" />
            <strong id="participantNameMsg" class="text-danger errorMsg my-2 fw-bolder"></strong>
          </div>

          <div class="mb-3">
            <label for="participantFather" class="form-label">Father Name</label>
            <input type="participantFather" class="form-control" name="participantFather" id="participantFather"
              placeholder="Enter your father's name" required
              value="<?php echo (empty($_REQUEST['participantFather'])) ? "" : $_REQUEST['participantFather']; ?>" />
            <strong id="participantFatherMsg" class="text-danger errorMsg my-2 fw-bolder"></strong>
          </div>

          <div class="mb-3">
            <label for="participantEmail" class="form-label">Participant Email</label>
            <input type="Email" class="form-control" name="participantEmail" id="participantEmail" placeholder="Enter your Email"
              required value="<?php echo (empty($_REQUEST['participantEmail'])) ? "" : $_REQUEST['participantEmail']; ?>" />
            <strong id="participantEmailMsg" class="text-danger errorMsg my-2 fw-bolder"></strong>
          </div>

          <div class="mb-3">
            <label for="participantClass" class="form-label">Class/Grade</label>
            <select class="form-select" aria-label="Select participantClass" required id="participantClass" name="participantClass"
              class="form-control" required>
              <option selected hidden disabled>
                Select your Class/Grade
              </option>
              <?php for ($i = $participant::MIN_CLASS; $i <= $participant::MAX_CLASS; $i++) { ?>
                <option <?php echo ($i == $_REQUEST['participantClass']) ? "selected" : ''; ?> value="<?php echo $i; ?>">
                  <?php echo $i; ?>th
                </option>
              <?php } ?>
            </select>
            <strong id="participantClassMsg" class="text-danger errorMsg my-2 fw-bolder"></strong>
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
            <label for="participantPhone" class="form-label">Mobile Number (Whatsapp only)</label>
            <input type="participantPhone" class="form-control" id="participantPhone" name="participantPhone"
              placeholder="Enter your Mobile Number" required
              value="<?php echo (empty($_REQUEST['participantPhone'])) ? "" : $_REQUEST['participantPhone']; ?>" />
            <strong id="participantPhoneMsg" class="text-danger errorMsg my-2 fw-bolder"></strong>
          </div>


          <div class="mb-3">
            <label for="participantSchool" class="form-label">School/College</label>
            <input type="participantSchool" class="form-control" id="participantSchool" name="participantSchool"
              placeholder="Enter your School/College Name" required
              value="<?php echo (empty($_REQUEST['participantSchool'])) ? "" : $_REQUEST['participantSchool']; ?>" />
            <strong id="participantSchoolMsg" class="text-danger errorMsg my-2 fw-bolder"></strong>
          </div>

          <div class="mb-3">
            <label for="participantHomeTown" class="form-label">Home Town</label>
            <input type="participantHomeTown" class="form-control" id="participantHomeTown" name="participantHomeTown"
              placeholder="Enter your Home Town Name" required
              value="<?php echo (empty($_REQUEST['participantHomeTown'])) ? "" : $_REQUEST['participantHomeTown']; ?>" />
            <strong id="participantHomeTownMsg" class="text-danger errorMsg my-2 fw-bolder"></strong>
          </div>



          <div class="mb-3 bg-quiz-primary form-control form-inline">
            <label class="form-check-label user-select-none" for="participantAgreement">
              Read the <a target="_blank" href="<?php echo route('#guidelines') ?>">Guidelines</a> clearly before proceeding with the registration
            </label>
          </div>
          <label class="h5">Already have a team? <b><a href="<?php echo route('register/individual/add') ?>"
                style="text-decoration:underline !important;">Add participant</a></b></label>

          <button type="submit" name="btn-submit" id="btn-submit" class="mt-3 btn-quiz btn">
            Next <i class="fa fa-arrow-circle-right"></i>
          </button>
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

    <?php
        DB::connect();
        $participants = DB::select('participants', '*', 'status = "pending" OR status = "verified"')->fetchAll();
        DB::close();

    $emails = [md5("null")];
    $phones = [md5("null")];
    foreach ($participants as $participant) {
      $emails[] = md5($participant['email']);
      $phones[] = md5($participant['phone']);
    }
    ?>


    emails = <?php echo json_encode($emails); ?>

    mobiles = <?php echo json_encode($phones); ?>

    let participantNameError = true;
    let participantEmailError = true;
    let participantFatherError = true;
    let participantPhoneError = true;
    let participantClassError = true;
    let participantClassOtherError = true;
    let participantDOBDateError = true;
    let participantDOBMonthError = true;
    let participantDOBYearError = true;
    let participantSchoolError = true;
    let participantHomeTownError = true;



    let participantName = document.querySelector("#participantName");
    let participantFather = document.querySelector("#participantFather");
    let participantEmail = document.querySelector("#participantEmail");
    let participantClass = document.querySelector("#participantClass");
    let participantClassOther = document.querySelector("#participantClassOther input");
    let participantDOBDate = document.querySelector("#participantDOBDate");
    let participantDOBMonth = document.querySelector("#participantDOBMonth");
    let participantDOBYear = document.querySelector("#participantDOBYear");
    let participantPhone = document.querySelector("#participantPhone");
    let participantSchool = document.querySelector("#participantSchool");
    let participantHomeTown = document.querySelector("#participantHomeTown");


    checkErrors()

    function validateparticipantName() {
      let participantNameValue = participantName.value;
      let participantNameMsg = document.querySelector("#participantNameMsg");
      if (participantName.value.trim() == "") {
        participantNameError = true;
        checkErrors();
        participantNameMsg.innerText = "Participant Name can't be empty";
        participantName.classList.add("is-invalid");
      } else if (participantName.value.trim().length < 6) {
        participantNameError = true;
        checkErrors();
        participantNameMsg.innerText = "Participant Name can't be less than 6 Characters";
        participantName.classList.add("is-invalid");
      } else {
        participantNameError = false;
        checkErrors();
        participantName.classList.remove("is-invalid");
        participantName.classList.add("is-valid");
        participantNameMsg.innerText = "";
      }
    }

    participantName.addEventListener("focusout", function () {
      validateparticipantName()
    })
    participantName.addEventListener("keyup", function () {
      validateparticipantName()
    })

    function validateparticipantFather() {
      let participantFatherValue = participantFather.value;
      let participantFatherMsg = document.querySelector("#participantFatherMsg");
      if (participantFather.value.trim() == "") {
        participantFatherError = true;
        checkErrors();
        participantFatherMsg.innerText = "Father Name can't be empty";
        participantFather.classList.add("is-invalid");
      } else if (participantFather.value.trim().length < 6) {
        participantFatherError = true;
        checkErrors();
        participantFatherMsg.innerText = "Father Name can't be less than 6 Characters";
        participantFather.classList.add("is-invalid");
      } else {
        participantFatherError = false;
        checkErrors();
        participantFather.classList.remove("is-invalid");
        participantFather.classList.add("is-valid");
        participantFatherMsg.innerText = "";
      }
    }

    participantFather.addEventListener("focusout", function () {
      validateparticipantFather()
    })
    participantFather.addEventListener("keyup", function () {
      validateparticipantFather()
    })


    function validateEmail(email) {
      const re =
        /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      return re.test(email);
    }

    function validateparticipantEmail() {
      let participantEmailValue = participantEmail.value;
      let participantEmailMsg = document.querySelector("#participantEmailMsg");
      if (participantEmailValue == "") {
        participantEmailError = true;
        checkErrors();
        participantEmailMsg.innerText = "Participant Email can't be empty";
        participantEmail.classList.add("is-invalid");
      } else if (!validateEmail(participantEmailValue)) {
        participantEmailError = true;
        checkErrors();
        participantEmailMsg.innerText = "Email is invalid";
        participantEmail.classList.add("is-invalid");
      }
      else if (
        emails.includes(CryptoJS.MD5(participantEmail.value).toString())) {
        participantEmailError = true
        checkErrors()
        participantEmailMsg.innerText = "Email already in use"
        participantEmail.classList.add('is-invalid')
      }
      else {
        participantEmailError = false;
        checkErrors();
        participantEmail.classList.remove("is-invalid");
        participantEmail.classList.add("is-valid");
        participantEmailMsg.innerText = "";
      }
    }

    participantEmail.addEventListener("focusout", function () {
      validateparticipantEmail();
    });
    participantEmail.addEventListener("keyup", function () {
      validateparticipantEmail();
    });



    function validatePhone(mobilenumber) {
      var regmm = "^([6-9][0-9]{9})$";
      var regmob = new RegExp(regmm);
      if (regmob.test(mobilenumber)) {
        return true
      } else {
        return false
      }
    }

    function validateparticipantPhone() {
      let participantPhoneValue = participantPhone.value.trim()
      let participantPhoneMsg = document.querySelector("#participantPhoneMsg")
      if (participantPhone.value.trim() == "") {
        participantPhoneError = true;
        checkErrors()
        participantPhoneMsg.innerText = "Phone number can't be empty";
        participantPhone.classList.add("is-invalid")
      }
      else if (mobiles.includes(CryptoJS.MD5(participantPhone.value).toString())) {
        participantPhoneError = true
        checkErrors()
        participantPhoneMsg.innerText = "Phone number already in use"
        participantPhone.classList.add('is-invalid')
      }
      else if (!validatePhone(participantPhoneValue)) {
        participantPhoneError = true;
        checkErrors();
        participantPhoneMsg.innerText =
          "Phone number is invalid (10 digits only)";
        participantPhone.classList.add("is-invalid");
      } else {
        participantPhoneError = false;
        checkErrors();
        participantPhone.classList.remove("is-invalid");
        participantPhone.classList.add("is-valid")
        participantPhoneMsg.innerText = ""
      }
    }

    participantPhone.addEventListener("focusout", function () {
      validateparticipantPhone()
    })
    participantPhone.addEventListener("keyup", function () {
      validateparticipantPhone()
    })


    function validateparticipantSchool() {
      let participantSchoolValue = participantSchool.value;
      let participantSchoolMsg = document.querySelector("#participantSchoolMsg");
      if (participantSchool.value.trim() == "") {
        participantSchoolError = true;
        checkErrors();
        participantSchoolMsg.innerText = "School/College Name can't be empty";
        participantSchool.classList.add("is-invalid");
      } else if (participantSchool.value.trim().length < 6) {
        participantSchoolError = true;
        checkErrors();
        participantSchoolMsg.innerText = "School/College can't be less than 6 Characters";
        participantSchool.classList.add("is-invalid");
      } else {
        participantSchoolError = false;
        checkErrors();
        participantSchool.classList.remove("is-invalid");
        participantSchool.classList.add("is-valid");
        participantSchoolMsg.innerText = "";
      }
    }

    participantSchool.addEventListener("focusout", function () {
      validateparticipantSchool();
    });
    participantSchool.addEventListener("keyup", function () {
      validateparticipantSchool();
    });



    function validateparticipantHomeTown() {
      let participantHomeTownValue = participantHomeTown.value;
      let participantHomeTownMsg = document.querySelector("#participantHomeTownMsg")
      if (participantHomeTown.value.trim() == "") {
        participantHomeTownError = true;
        checkErrors();
        participantHomeTownMsg.innerText = "participant's Home Town can't be empty";
        participantHomeTown.classList.add("is-invalid");
      } else if (participantHomeTown.value.trim().length < 4) {
        participantHomeTownError = true;
        checkErrors();
        participantHomeTownMsg.innerText = "Home Town can't be less than 4 Characters";
        participantHomeTown.classList.add("is-invalid");
      } else {
        participantHomeTownError = false;
        checkErrors();
        participantHomeTown.classList.remove("is-invalid");
        participantHomeTown.classList.add("is-valid");
        participantHomeTownMsg.innerText = "";
      }
    }

    participantHomeTown.addEventListener("focusout", function () {
      validateparticipantHomeTown();
    });
    participantHomeTown.addEventListener("keyup", function () {
      validateparticipantHomeTown();
    });


    function validateparticipantClass() {
      let participantClassValue = participantClass.value;
      let participantClassMsg = document.querySelector("#participantClassMsg");
      if (participantClass.selectedIndex == 0) {
        participantClassError = true;
        checkErrors();
        participantClassMsg.innerText = "Please Select Class/Grade";
        participantClass.classList.add("is-invalid");
      } else {
        participantClassError = false;
        checkErrors();
        participantClass.classList.remove("is-invalid");
        participantClass.classList.add("is-valid");
        participantClassMsg.innerText = "";
      }
    }

    participantClass.addEventListener("focusout", function () {
      validateparticipantClass();
    });
    participantClass.addEventListener("change", function () {
      validateparticipantClass();
    });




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
        participantNameError +
        participantFatherError +
        participantEmailError +
        participantPhoneError +
        participantSchoolError +
        participantHomeTownError +
        participantClassError +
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
      validateparticipantName()

      validateparticipantFather()

      validateparticipantEmail();

      validateparticipantPhone()

      validateparticipantSchool();

      validateparticipantHomeTown();

      validateparticipantClass();

      validateparticipantDOBDate()

      validateparticipantDOBMonth()

      validateparticipantDOBYear()
    <?php } ?>
  </script>


</body>

</html>