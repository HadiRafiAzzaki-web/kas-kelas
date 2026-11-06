<?php
session_start();
session_destroy();
header("Location: ../../auth/sign_in.php");
exit();
?>
 