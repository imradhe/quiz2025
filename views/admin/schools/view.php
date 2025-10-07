<?php
locked(['admin', 'moderator', 'coordinator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
controller('School');
$school = School::getSchool($_REQUEST['id'])['name'];
$city = School::getSchool($_REQUEST['id'])['city'];
DB::connect();
$members = DB::select('participants', '*', "school = '$school' AND homeTown = '$city' AND type = 'school' AND status <> 'deleted'")->fetchAll();

$seniors = DB::select('participants', '*', "school = '$school' AND homeTown = '$city' AND type = 'school' AND status <> 'deleted' AND id LIKE \"KES%\"")->fetchAll();
$juniors = DB::select('participants', '*', "school = '$school' AND homeTown = '$city' AND type = 'school' AND status <> 'deleted' AND id LIKE \"KEJ%\"")->fetchAll();
$masters = DB::select('participants', '*', "school = '$school' AND homeTown = '$city' AND type = 'school' AND status <> 'deleted' AND id LIKE \"KEM%\"")->fetchAll();
DB::close();

?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2">
      <?php echo "$school, $city"; ?>
    </h1>
  </div>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
  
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
  <div class="mb-2" style="text-align:right;"><a class="btn action-btn btn-secondary text-white"
      href="<?php echo route('admin/participant/register'); ?>?school=<?php echo School::getSchool($_REQUEST['id'])['name']; ?>&homeTown=<?php echo School::getSchool($_REQUEST['id'])['city']; ?>&back=schools/<?php echo $_REQUEST['id']; ?>">
      Register Participants <i class="bi bi-plus-circle"></i></a></div>

<!--   <div style="text-align:right;"><a class="btn action-btn btn-secondary text-white"
      href="<?php //echo route('admin/participant/team'); ?>?school=<?php //echo School::getSchool($_REQUEST['id'])['name']; ?>&homeTown=<?php //echo School::getSchool($_REQUEST['id'])['city']; ?>&back=schools/<?php //echo $_REQUEST['id']; ?>">
      Create Team <i class="bi bi-plus-circle"></i></a></div> -->

  <div class="table-responsive mb-5">
    <button class="btn action-btn btn-secondary text-white" onclick="printTable()"><i
        class="bi bi-printer"></i> Print</button>
    <button class="btn action-btn btn-secondary text-white" onclick="downloadTableAsPDF()"><i
        class="bi bi-filetype-pdf"></i> Download</button>
        
        <center>
            <h4 class="mt-3"><b>Seniors:</b> <?php echo count($seniors) ?>   <br> <b>Juniors:</b> <?php echo count($juniors) ?>  <br> <b>Masters:</b> <?php echo count($masters) ?></h4>
        </center>
    <table id="myTable" class="table table-striped table-sm">
      <thead>
        <tr>
          <th class="text-nowrap">Team ID</th>
          <th class="text-nowrap">Participant ID</th>
          <th>Name</th>
          <th>Father's Name</th>
          <th>Class</th>
          <th>DOB</th>
          <th class="text-center">Action</th>
        </tr>
      </thead>
      <tbody>

        <?php foreach ($members as $member) {
          ?>
          <tr>
            <td class="text-wrap">
              <?php echo $member['teamID']; ?>
            </td>
            <td class="text-nowrap">
              <?php
              echo $pid = (($member['status'] == "verified")) ? $member['id'] . ' <i class="bi bi-patch-check-fill text-success"></i>' : $member['id']; ?>
            </td>
            <td class="text-wrap">
              <?php echo $member['name']; ?>
            </td>
            <td class="text-wrap">
              <?php echo $member['fatherName']; ?>
            </td>
            <td class="text-wrap">
              <?php echo $member['class']; ?>
            </td>
            <td class="text-wrap">
              <?php echo date('d-m-Y',strtotime($member['dob'])); ?>
            </td>
            <td class="Action text-center text-nowrap">



              <a class="btn action-btn btn-sm btn-secondary text-white"
                href="<?php echo route('admin/participants/') . $member['id'] . "?back=schools/" . $_REQUEST['id']; ?>?"
                title="Edit Participant"> <i class="bi bi-pencil-square"></i></a>
              <?php
              DB::connect();
              $teams = DB::select('participants', 'teamID', "teamID='" . $member['teamID'] . "' AND status <> 'deleted'")->fetchAll();
              DB::close();
              if (count($teams) == 1):
                ?>
                <a class="btn action-btn btn-sm btn-success text-white"
                  href="<?php echo route('admin/participant/add') . "?teamID=" . $member['teamID'] . "&school=" . $school . "&homeTown=" . $city . "&back=schools/" . $_REQUEST['id']; ?>"
                  title="Add Participant"> <i class="bi bi-plus-square"></i></a>

                <?php
              endif;
              ?>

            </td>
          </tr>
        <?php } ?>

      </tbody>
    </table>
  </div>
  <div class="d-none printable">

    <table>
      <thead>
        <tr>
          <th>S.No</th>
          <th class="text-nowrap">Team ID</th>
          <th class="text-nowrap">Participant ID</th>
          <th>Name</th>
          <th>Father's Name</th>
          <th>Class</th>
          <th>DOB</th>
          <th class="comments">Comments</th>
        </tr>
      </thead>
      <tbody>

        <?php
            $i = 1; foreach ($members as $member) {
          ?>
          <tr>
            <td><?php echo $i;?></td>
            <td class="text-wrap">
              <?php echo $member['teamID']; ?>
            </td>
            <td class="text-nowrap">
              <?php
              echo $pid = (($member['status'] == "verified")) ? $member['id'] . ' <i class="bi bi-patch-check-fill text-success"></i>' : $member['id']; ?>
            </td>
            <td class="text-wrap">
              <?php echo $member['name']; ?>
            </td>
            <td class="text-wrap">
              <?php echo $member['fatherName']; ?>
            </td>
            <td class="text-wrap">
              <?php echo $member['class']; ?>
            </td>
            <td class="text-wrap">
              <?php echo date('d-m-Y',strtotime($member['dob'])); ?>
            </td>
            <td class="text-center text-nowrap">
            </td>
          </tr>
          <tr>
            
            <td>Q.Paper ID</td>
            <td></td>
            <td>Changes</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
          </tr>
        <?php $i++; } ?>

      </tbody>
    </table>
  </div>

  <?php foreach ($members as $member) {
    ?>
    <div class="modal fade" id="message<?php echo $member['id']; ?>" tabindex="-1"
      aria-labelledby="message<?php echo $member['id']; ?>Label" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Send message</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">

            <a target="_blank"
              href="https://api.whatsapp.com/send/?phone=+91<?php echo $member['phone']; ?>&text=Hello *<?php echo $member['name']; ?>!*%0A%0APlease check your mail to verify your email ID for *QUIZ 2025* %0A%0AYou won't be considered for the event if you don't verify your mail ID.%0A%0AThanks for participating in *QUIZ 2025* %0ALet's meet soon! 😉 "
              class="btn btn-secondary mx-1 my-2">Verification</a>



          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>


  <?php
  } ?>


  <script>
    $(document).ready(function () {
      $('#myTable').DataTable({
        language: {
          search: ""
        }
      })
      let search = document.querySelector("#myTable_filter input")
      search.placeholder = "Search"
      search.classList.remove("form-control-sm")
      search.style.width = "350px"
    })


    function printTable() {
      // Open a new window with the print-friendly version
      var printWindow = window.open('', '_blank');
      printWindow.document.write(`<html><head><title>Print</title>
        <style>
        @page{
          size: landscape;
        }
            thead th {
                background-color: #a51f03;
                border-color: #a51f03;
                color: white;
            }
            .comments{
              width: 200px !important;
            }
                    table {
                        border-collapse: collapse;
                        width: 100%;
                    }
                    th, td {
                        border: 1px solid #000;
                        padding: 8px;
                        text-align: left;
                    }
                    th {
                        background-color: #000;
                        color: white;
                    }
                    h1{
                        color: #a51f03;
                    }
                    td{
                        font-size: 12px !important;
                      }
        </style>`);
      printWindow.document.write('</head><body> ');
      // Copy the content of the table to the new window
      printWindow.document.write(document.querySelector('.printable table').outerHTML);
      printWindow.document.write('</body></html>');
      // Close the new window after printing
      printWindow.document.close();
      printWindow.print();
      printWindow.close();
    }

    function downloadTableAsPDF() {
            // Get the table contents
            source = `<html><head><title>Print</title>
        <style>
        @page{
          size: landscape;
        }
            thead th {
                background-color: #a51f03;
                border-color: #a51f03;
                color: white;
            }
            .comments{
              width: 200px !important;
            }
                    table {
                        border-collapse: collapse;
                        width: 100%;
                    }
                    th, td {
                        border: 1px solid #000;
                        padding: 8px;
                        text-align: left;
                    }
                    th {
                        background-color: #000;
                        color: white;
                    }
                    td{
                        font-size: 12px !important;
                      }
        </style></head><body>`
        source += document.querySelector('.printable table').outerHTML;
    source += `</body></html>`;
            // Use the html2pdf function to convert the table into a PDF
            html2pdf(source, {
                margin:       1,
                filename:     '<?php echo $school;?>.pdf',
                html2canvas:  { scale: 1 },
                jsPDF:        { unit: 'in', format: 'a4', orientation: 'landscape' }
            });
        }

  </script>
</main>
</div>
</body>

</html>