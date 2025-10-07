<?php
locked(['admin','moderator']);
require('views/admin/partials/head.php');
require('views/admin/partials/sidebar.php');
$members = $participants;
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Bulk Update</h1>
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

        $data = ['status' => $_REQUEST['status']];
        $conditions = [];

        foreach ($_REQUEST['school'] as $school) {            
            if(!empty($school)) $conditions[] = "school = '$school'";
        }

        foreach ($_REQUEST['class'] as $class) {            
            if(!empty($class)) $conditions[] = "class = '$class'";
        }

        foreach ($_REQUEST['id'] as $id) {            
            if(!empty($id)) $conditions[] = "id = '$id'";
        }

        $query = implode(' OR ', $conditions) . " AND status <> 'deleted'";
        DB::connect();
        $update = DB::update('participants',$data, $query);
        $count = DB::count('participants', $query);
        DB::close();
        // Redirect to the school list page on success
        ?>
        <script>
            window.location.href = "<?php echo route('admin/bulk/update'); ?>?count=<?php echo $count;?>";
        </script>
        <?php
    }
    if(!empty($_REQUEST['count'])) echo "Updated ".$_REQUEST['count']." participants"
    ?>

    <form  method="post">
        <div class="row">
            <div class="col-sm-4 mb-3" id="school">
                <label for="school" class="form-label">Select School</label>
                <select name="school[]"  id="school" class="form-select school-select" multiple="multiple">
                <?php foreach ($schools as $school) {?>
                <option value="<?php echo $school['name'];?>"><?php echo $school['name'].", ".$school['city'];?></option>  
                <?php } ?>  
                </select>
                <strong id="schoolMsg" class="text-danger"></strong>
            </div>
        
            <div class="col-sm-4 mb-3" id="class">
                <label for="class" class="form-label">Select class</label>
                <select name="class[]"  id="class" class="form-select class-select" multiple="multiple">
                    <?php for ($i=5; $i <=10; $i++) { 
                        ?>
                        <option value="<?php echo $i;?>"><?php echo $i."th";?></option>  
                        <?php
                    }?>
                </select>
                <strong id="classMsg" class="text-danger"></strong>
            </div>
        
            <div class="col-sm-4 mb-3" id="participantIdField">
                <label for="id" class="form-label">Select Participants</label>
                <select name="id[]"  id="id" class="form-select id-select" multiple="multiple">
                <?php foreach ($participants as $participant) {?>
                <option value="<?php echo $participant['id'];?>"><?php echo $participant['id']." (".$participant['name'].")";?></option>  
                <?php } ?>  
                </select>
                <strong id="idMsg" class="text-danger"></strong>
            </div> 

            <div class="mb-3 col-4">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="verified" <?php echo ($participant['status'] == 'verified') ? 'selected' : ''; ?>>Verified</option>
                    <option value="pending" <?php echo ($participant['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                </select>
            </div> 
        </div>
        <a href="<?php echo route('admin/' . $_REQUEST['back']) ?>" class="btn btn-secondary">Back</a>
        <button type="submit" name="btn-submit" class="btn btn-primary">Update</button>
    </form>

    <script>
        $(document).ready(function() {
            $('.id-select').select2();
            $('.class-select').select2();
            $('.school-select').select2();
        });
    </script>
</main>
</div>
</body>
</html>
