<?php
//errors();
controller('Auth');
$email = $_REQUEST['email'];

$user = new Auth();

$user = $user->delete($email);
if(!$user['error']){
    ?>
    <script>
        window.location.href = "<?php echo route('admin/users');?>"
    </script>
    <?php }
else echo json_encode($user);
?>
