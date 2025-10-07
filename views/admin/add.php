<?php
// errors(1);
locked(['admin','moderator','coordinator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');



controller('School');
$school = $_REQUEST['school'];
$city = $_REQUEST['homeTown'];
DB::connect();
$members = DB::select('participants', '*', "school = '$school' AND homeTown = '$city' AND type = 'school' AND status <> 'deleted'")->fetchAll();
DB::close();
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

    if (isset($_POST['btn-add'])) {
        
        $team=$_REQUEST['id'];
        $participant1Id=$team[0];
        $participant2Id=$team[1];

        $thirdChar1 = substr($participant1Id, 2, 1);
        $thirdChar2 = substr($participant2Id, 2, 1);

        // Compare the third characters
        if ($thirdChar1 === $thirdChar2) {
            $register = new Participant();
            $register = $register->schoolWiseTeam($participant1Id,$participant2Id,$school); 
        
            // Check for errors and display messages
            if ($register['error']) {

                if($register['teamFail']){
                    echo '<div class="alert alert-danger" role="alert">'.$register['teamFail'].'</div>';
                }
                else{

                    echo '<div class="alert alert-danger" role="alert">';
                    foreach ($register['errorMsgs'] as $error) {

                        foreach ($error as $value) {
                            if (!empty($value)) {
                                echo $value . '<br>';
                            }
                        }
                    }
                    echo '</div>';

                }
                
            } else {
                // Redirect to the school list page on success
                ?>
                <script>
                    window.location.href = "<?php echo route('admin/'.$_REQUEST['back']); ?>"
                </script>
                <?php
            }
        }
        else{
            echo '<div class="alert alert-danger" role="alert"> Invalid age group of team members </div>';
        }

    }
    
    
    ?>
    <form method="post" autocomplete="off">
            <h4>Create Team</h4>
        <div class="row">
          
            <div class="col-sm-4 mb-3" id="participantIdField">
                <label for="id" class="form-label">Select Participants</label>
                <select name="id[]"  id="id" class="form-select id-select" multiple="multiple">
                <?php foreach ($members as $participant) {?>
                <option value="<?php echo $participant['id'];?>"><?php echo $participant['id']." (".$participant['name'].")";?></option>  
                <?php } ?>  
                </select>
                <strong id="idMsg" class="text-danger"></strong>
            </div> 
            

        </div>
        <a href="<?php echo route('admin/' . $_REQUEST['back']); ?>" class="btn btn-secondary">Back</a>
        <button type="submit" name="btn-add" class="btn btn-primary" id="createTeamBtn">Create Team</button>
    </form>

</main>
</div>

<script type="text/javascript">
    
    document.addEventListener('DOMContentLoaded', (event) => {
    const selectElement = document.getElementById('id');
    const createTeamBtn = document.getElementById('createTeamBtn');
    const maxSelections = 2;

    selectElement.addEventListener('change', () => {
        const selectedOptions = Array.from(selectElement.selectedOptions);
        
        if (selectedOptions.length > maxSelections) {
            selectedOptions.forEach(option => option.selected = false); // Deselect all options
            alert(`You can only select up to ${maxSelections} participants.`);
        }

        // Enable the create team button only if exactly 2 options are selected
        createTeamBtn.disabled = (selectedOptions.length !== maxSelections);
    });
});


</script>

</body>

</html>