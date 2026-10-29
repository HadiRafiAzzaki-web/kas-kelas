<?php
session_start();
session_destroy();

header("Location: /kas-kelas/frontend/pages/auth/sign_in.php");
exit();