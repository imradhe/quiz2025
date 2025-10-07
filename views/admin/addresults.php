<?php
errors(1);
locked(['admin','moderator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
$members = $participants;
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Add Results</h1>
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

    if (isset($_POST['btn-submit'])) {

        $teamId=$_REQUEST['teamId'];
        $round=$_REQUEST['round'];
        $position=$_REQUEST['rank'];

        $participantInstance = new Participant();

        foreach ($teamId as $key => $value) {

            $data=[
                'teamId'=>$value,
                'round'=>$round,
                'position'=>$position
            ];
            $output=$participantInstance->updateResults($data);
        }
                ?>
                <script>
                    window.location.href = "<?php echo route('admin/results'); ?>"
                </script>
                <?php
            



    }

    ?>

    <form  method="post">
        <div class="row">

            <div class="col-sm-4 mb-3" id="team">
            <label for="team" class="form-label">Select Team</label>
            <select name="teamId[]" id="team" class="form-select team-select" multiple="multiple" required>
                <?php foreach ($participants as $participant) { ?>
                    <option value="<?php echo $participant['teamID']; ?>">
                        <?php echo $participant['teamID'] . '(' . $participant['school'] . ')'; ?>
                    </option>
                <?php } ?>
            </select>
            <strong id="teamMsg" class="text-danger"></strong>
        </div>

        
            <div class="col-sm-4 mb-3">
                <label for="round" class="form-label">Round</label>
                <select name="round"  id="round" class="form-select" required>
                        <option value="preliminary">Preliminary</option> 
                        <option value="screeningTest">ScreeningTest</option>  
                        <option value="semiFinals">SemiFinals</option>  
                        <option value="finals">Finals</option>  
                </select>
                <strong id="roundMsg" class="text-danger"></strong>
            </div>

               <div class="col-sm-4 mb-3">
                <label for="rank" class="form-label">Rank</label>
                <select name="rank"  id="rank" class="form-select" required>
                         
                        <option value="disqualified">disqualified</option>
                         <option value="qualified">qualified</option>
                         <option value="3rd">3rd</option>     
                         <option value="2nd">2nd</option>   
                         <option value="1st">1st</option>
                       
                </select>
                <strong id="rankMsg" class="text-danger"></strong>
            </div>
        
        </div>
        <a href="<?php echo route('admin/results'); ?>" class="btn btn-secondary">Back</a>
        <button type="submit" name="btn-submit" class="btn btn-primary">Update</button>
    </form>

    <script>
        $(document).ready(function() {
            $('.team-select').select2();
        });
    </script>
</main>
</div>
</body>
</html>
