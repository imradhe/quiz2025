<?php
//errors();
controller('Participant');
$teamId = $_REQUEST['teamId'];
$round = $_REQUEST['round'];

$participant = new Participant();

$participant = $participant->deleteResults($teamId,$round);
if(!$participant['error']){
    ?>
    <script>
        window.location.href = "<?php echo route('admin/results');?>"
    </script>
    <?php }
else echo json_encode($participant);
?>
