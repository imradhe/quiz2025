<?php
//errors();
controller('School');
$id = $_REQUEST['id'];

$school = new School();

$school = $school->deleteSchool($id);
if(!$school['error']){
    ?>
    <script>
        window.location.href = "<?php echo route('admin/schools');?>"
    </script>
    <?php }
else echo json_encode($school);
?>
