<?php
locked(['admin','moderator','coordinator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');

$members = $participants;
?>


<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">School Wise Registration</h1>
    </div>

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

    <?php
    controller('Participant');
    $participant=new Participant();

    $final = [];
    $data=array();

    if (isset($_REQUEST['btn-upload'])) {
        if (isset($_FILES['file']['tmp_name']) && !empty($_FILES['file']['tmp_name'])) {
            $uploadedFilePath = $_FILES['file']['tmp_name'];

            // Example usage:
            $data = readCSV($uploadedFilePath);
            
            if ($data['error']) {
                echo '<div class="alert alert-danger" role="alert">';
                foreach ($data['errorMsgs'] as $error) {
                    if (!empty($error)) {
                        echo $error . '<br>';
                    }
                }
                echo '</div>';
             } 
   
        }
    }
    
    ?>

    <!-- Form for uploading CSV -->
    <form method="post" autocomplete="off" enctype="multipart/form-data">
        <div class="row">
            <div class="mb-3 col-6">
                <label for="school" class="form-label">CSV File</label>
                <input type="file" name="file" id="file" accept=".csv" class="form-control">
            </div>
        </div>

        <a href="<?php echo route('admin/all') ?>" class="btn btn-secondary">Back</a>
        <button type="submit" name="btn-upload" class="btn btn-primary">Upload</button>
    </form>
    <?php if(!empty($data)){ ?>
        <div class="my-3 d-flex justify-content-end" onclick="insertData();"> <button class="btn btn-primary">Import</button> </div>

    <div class="mt-3">
        <div class="row">
            <div class="col-sm-7">
                <h6>Your File Validation Result</h6>
                <p class="text-secondary small">Note: The redundant records will get overwritten with the new values (if any)</p>
            </div>
            <div class="col-sm-5 row">
                <div class="col-sm-6 row align-items-center">
                    <div class="col-sm-3 text-success"><i class="bi bi-card-checklist"></i></div>
                    <div class="col-sm-9"><span class="text-success" id="validRec">0</span><br><span class="text-secondary small">Valid Teams</span></div>
                </div>
                <div class="col-sm-6 row align-items-center">
                    <div class="col-sm-3 text-danger"><i class="bi bi-exclamation-circle-fill"></i></div>
                    <div class="col-sm-9"><span class="text-danger" id="invalidRec">0</span><br><span class="text-secondary small">Invalid Teams</span></div>
                </div>
                
            </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-sm small">
            <thead>
              <tr>
                <th class="text-center">Select All <input type="checkbox" name="selectRows" id="selectAllRows"></th>
                <th>Name</th>
                <th>Father's Name</th>
                <!-- <th>Email</th> -->
                <th>Class</th>
                <th>DOB</th>
                <!-- <th>Phone</th> -->
                <th>School</th>
                <th>Home Town</th>
              </tr>
            </thead>
            <tbody>

              <!-- Table rows will be populated dynamically -->
              <?php for ($i = 0; $i < count($data); $i += 2) { ?>
             <tr class="csvRows">
                <td  class="align-middle text-center" rowspan="2"><input id="check_<?php echo $i; ?>" type="checkbox" name="selected_rows[]" value="<?php echo $i; ?>" id="check_<?php echo $i; ?>">
                </td>
                <td id="name_<?php echo $i; ?>"><?php echo $data[$i]['name']; ?></td>
                <td id="fatherName_<?php echo $i; ?>"><?php echo $data[$i]['fatherName']; ?></td>
                <td id="class_<?php echo $i; ?>"><?php echo $data[$i]['class']; ?></td>
                <td id="dob_<?php echo $i; ?>"><?php echo $data[$i]['dob']; ?></td>
                <td id="school_<?php echo $i; ?>"><?php echo $data[$i]['school']; ?></td>
                <td id="homeTown_<?php echo $i; ?>"><?php echo $data[$i]['homeTown']; ?></td>
                
              </tr>

                <tr class="csvRows">
              
                <td id="name_<?php echo $i+1; ?>"><?php echo $data[$i+1]['name']; ?></td>
                <td id="fatherName_<?php echo $i+1; ?>"><?php echo $data[$i+1]['fatherName']; ?></td>
                <td id="class_<?php echo $i+1; ?>"><?php echo $data[$i+1]['class']; ?></td>
                <td id="dob_<?php echo $i+1; ?>"><?php echo $data[$i]['dob']; ?></td>
                <td id="school_<?php echo $i+1; ?>"><?php echo $data[$i+1]['school']; ?></td>
                <td id="homeTown_<?php echo $i+1; ?>"><?php echo $data[$i+1]['homeTown']; ?></td>
                
              </tr>

            <?php  } 



             ?>
            </tbody>
          </table>
           
        </div>
    </div>

    <?php }  ?>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.0.0/core.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/md5.js"></script>

    <script>
            

    if(document.getElementById("selectAllRows")!=null){
        // JavaScript code to select all rows based on the checkbox in the header
        document.getElementById("selectAllRows").addEventListener("change", function() {
            var checkboxes = document.getElementsByName("selected_rows[]");
            for (var i = 0; i < checkboxes.length; i++) {
                if (!checkboxes[i].disabled) {
                    checkboxes[i].checked = this.checked;
                }
            }
        });
    }

    function insertData(){
        
        var dataToInsert=[];
        var checkboxes = document.getElementsByName("selected_rows[]");

        for (var i = 0; i < checkboxes.length; i++) {

            if (checkboxes[i].checked && !checkboxes[i].disabled) {
                let j=parseInt(checkboxes[i].id[checkboxes[i].id.length-1]);
            
                let temp={};
                temp['name']=document.querySelector("#name_"+j).innerText;
                temp['fatherName']=document.querySelector("#fatherName_"+j).innerText;
                // temp['email']=document.querySelector("#email_"+j).innerText;
                temp['class']=document.querySelector("#class_"+j).innerText;
                temp['dob']=document.querySelector("#dob_"+j).innerText;
                // temp['phone']=document.querySelector("#phone_"+j).innerText;
                temp['school']=document.querySelector("#school_"+j).innerText;
                temp['homeTown']=document.querySelector("#homeTown_"+j).innerText;
                dataToInsert.push(temp);

                j=j+1;

                let temp2={};
                temp2['name']=document.querySelector("#name_"+j).innerText;
                temp2['fatherName']=document.querySelector("#fatherName_"+j).innerText;
                // temp2['email']=document.querySelector("#email_"+j).innerText;
                temp2['class']=document.querySelector("#class_"+j).innerText;
                temp2['dob']=document.querySelector("#dob_"+j).innerText;
                // temp2['phone']=document.querySelector("#phone_"+j).innerText;
                temp2['school']=document.querySelector("#school_"+j).innerText;
                temp2['homeTown']=document.querySelector("#homeTown_"+j).innerText;
                dataToInsert.push(temp2);

            }
        }

        if (dataToInsert.length == 0) {
            alert("0 Records selected!");
        } else {

           var sendData = JSON.stringify(dataToInsert); // Convert dataToInsert to a JSON string
            var xhr = new XMLHttpRequest();
            var url = "bulkInsert";
            var requestData = { jsArrayData: sendData }; // Wrap sendData in another object

            xhr.open("POST", url, true);
            xhr.setRequestHeader("Content-Type", "application/json");

            xhr.onreadystatechange = function () {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        var response = xhr.responseText;
                        var msg = JSON.parse(response);
                        if (!msg.error) {
                            alert(msg.msg);
                            window.location.href = "<?php echo route('admin/all'); ?>";
                        } else {
                            alert("Failed to insert data!");
                        }
                    } else {
                        console.error('Request failed:', xhr.statusText);
                    }
                }
            };

            xhr.send(JSON.stringify(requestData)); // Send the wrapped data
        }

    }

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


    emails = <?php echo json_encode($emails); ?>;

    mobiles = <?php echo json_encode($phones); ?>;



    function validateRows(){

            let csvRows=document.getElementsByClassName('csvRows');
         
            for(let i=0;i<csvRows.length;i++){
                let participantName = document.querySelector("#name_"+i);
                let participantFather = document.querySelector("#fatherName_"+i);
                // let participantEmail = document.querySelector("#email_"+i);
                let participantClass = document.querySelector("#class_"+i);
                let dob=document.querySelector("#dob_"+i);
                // let participantPhone = document.querySelector("#phone_"+i);
                let participantSchool = document.querySelector("#school_"+i);
                let participantHomeTown = document.querySelector("#homeTown_"+i);

                  validateparticipantName(participantName,i)
                  validateparticipantFather(participantFather,i)
                  // validateparticipantEmail(participantEmail,i);
                  // validateparticipantPhone(participantPhone,i)
                  validateparticipantSchool(participantSchool,i);
                  validateparticipantHomeTown(participantHomeTown,i);
                  validateparticipantClass(participantClass,i);
                  validateparticipantDOB(dob,i);
            }

            var checkboxes = document.getElementsByName("selected_rows[]");
            let valid=0;
            let invalid=0;

            for (var i = 0; i < checkboxes.length; i++) {

                if (!checkboxes[i].disabled) {
                    valid=valid+1;
                    checkboxes[i].checked=true;
                }

            }

            document.getElementById('validRec').innerText=""+valid;
            document.getElementById('invalidRec').innerText=(checkboxes.length-valid)+"";

    }

    function validateparticipantName(tag,rowNum) {
      let participantNameValue = tag.innerText;

      if (participantNameValue.trim() == "" || participantNameValue.length < 6) {
        tag.classList.add("text-danger");
        tag.innerHTML=tag.innerHTML+ "<p>Invalid! Name should be at least 6 Characters</p>";

        if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        }
        else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
        
      }

    }


    function validateparticipantFather(tag,rowNum) {
      let participantFatherValue = tag.innerText;

      if (participantFatherValue.trim() == "" || participantFatherValue.length < 6) {
        tag.classList.add("text-danger");
         tag.innerHTML=tag.innerHTML+ "<p>Invalid! Name should be at least 6 Characters</p>";
         if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        }
         else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
      }

    }


    function validateEmail(email) {
      const re =
        /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      return re.test(email);
    }

    function validateparticipantEmail(tag,rowNum) {
      let participantEmailValue = tag.innerText;


      if (participantEmailValue == "" || !validateEmail(participantEmailValue)) {
        tag.classList.add("text-danger");
        tag.innerHTML=tag.innerHTML+ "<p>Invalid Email</p>";
        if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        }
         else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
      } 
      else if (
        emails.includes(CryptoJS.MD5(participantEmailValue).toString())) {

        tag.innerHTML=tag.innerHTML+ "<p>Email already in use</p>"
        tag.classList.add("text-danger");
        if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        } else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
      }
    }


    function validatePhone(mobilenumber) {
      var regmm = "^([6-9][0-9]{9})$";
      var regmob = new RegExp(regmm);
      if (regmob.test(mobilenumber)) {
        return true
      } else {
        return false
      }
    }

    function validateparticipantPhone(tag,rowNum) {
      let participantPhoneValue = tag.innerText;

      if (participantPhoneValue.trim() == "" || !validatePhone(participantPhoneValue)) {
        tag.innerHTML=tag.innerHTML+ "<p>Invalid Phone</p>"
        tag.classList.add("text-danger");

        if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        } else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
      }
      else if (mobiles.includes(CryptoJS.MD5(participantPhoneValue).toString())) {
        tag.innerHTML=tag.innerHTML+ "<p>Phone number already in use</p>"
        tag.classList.add("text-danger");
        if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        } else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
      }

    }


    function validateparticipantSchool(tag,rowNum) {
      let participantSchoolValue = tag.innerText;

      if (participantSchoolValue == "" || participantSchoolValue.trim().length < 6) {
        tag.innerHTML=tag.innerHTML+ "<p>School/College can't be less than 6 Characters</p>"
        tag.classList.add("text-danger");
        if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        } else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
      }

    }


    function validateparticipantHomeTown(tag,rowNum) {
      let participantHomeTownValue = tag.innerText;

      if (participantHomeTownValue.trim() == "" || participantHomeTownValue.trim().length < 3){
        tag.innerHTML=tag.innerHTML+ "<p>Home Town can't be less than 3 Characters</p>"
        tag.classList.add("text-danger");
       if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        } else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
      }

    }


    function validateparticipantClass(tag,rowNum) {
      let participantClassValue = tag.innerText;
      
      if ( parseInt(participantClassValue)<= <?php echo Participant::MAX_CLASS; ?> && parseInt(participantClassValue)>= <?php echo Participant::MIN_CLASS; ?>) {

            if(rowNum%2==0){
                let nextClass=parseInt(document.querySelector("#class_"+(rowNum+1)).innerText);
                let classvalid=false;
                if(parseInt(participantClassValue)>=5 && parseInt(participantClassValue)<=6){
                    
                    if(nextClass>=5 && nextClass<=6){
                        classvalid=true;
                    }
                }
                else if(parseInt(participantClassValue)>=7 && parseInt(participantClassValue)<=8){

                    if(nextClass>=7 && nextClass<=8){
                        classvalid=true;
                    }
                }
                else if(parseInt(participantClassValue)>=9 && parseInt(participantClassValue)<=10){

                    if(nextClass>=9 && nextClass<=10){
                        classvalid=true;
                    }
                    
                }

                if(!classvalid){

                    tag.innerHTML=tag.innerHTML+ "<p>Invalid class range</p>";
                    tag.classList.add("text-danger");
                     if(document.getElementById("check_"+rowNum)!=null){
                        document.getElementById("check_"+rowNum).disabled = true;
                    } else{
                        document.getElementById("check_"+(rowNum-1)).disabled = true;
                    }
                }
         }
      } else {
        tag.innerHTML=tag.innerHTML+ "<p>Invalid class (5th to 10th accepted)</p>"
        tag.classList.add("text-danger");
        if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        } else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
      }

    }

function isDateBetween(dateToCheck, startDate, endDate) {
    
    var parts = dateToCheck.split("-");

    var year = parseInt(parts[0], 10);
    var month = parseInt(parts[1], 10);
    var day = parseInt(parts[2], 10);

    var dateToCheckObj = new Date(dateToCheck);
    var startDateObj = new Date(startDate);
    var endDateObj = new Date(endDate);

    if(dateToCheckObj >= startDateObj && dateToCheckObj <= endDateObj && dateToCheckObj instanceof Date && !isNaN(dateToCheckObj)){

         if(month==2){
            let leapYear = false;
            if ((!(year % 4) && year % 100) || !(year % 400)) leapYear = true;
            if ((leapYear == false) && (day >= 29)) {
                return false;
            }
            else{
                if ((leapYear == true) && (day > 29)) {
                    return false;
                }
            }
         }
        return true;
    }       

    return false;
}

function validateparticipantDOB(tag,rowNum) {
    let dobString = tag.innerText;
    let startDate=<?php echo Participant::MIN_YEAR; ?>+"-01-01";
    let endDate=<?php echo Participant::MAX_YEAR; ?>+"-12-31";

      if(!isDateBetween(dobString, startDate, endDate)) {
        tag.innerHTML=tag.innerHTML+ "<p>Invalid Date</p>"
        tag.classList.add("text-danger");
        if(document.getElementById("check_"+rowNum)!=null){
            document.getElementById("check_"+rowNum).disabled = true;
        } else{
            document.getElementById("check_"+(rowNum-1)).disabled = true;
        }
        
      }

}

</script>

    <?php 
        if(!empty($data)){ 
          echo "<script>validateRows();</script>";
        }
    ?>




</main>

</div>


</body>
</html>
