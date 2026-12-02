<?php
session_start();
session_unset();
session_destroy();
header("Location: /tecnostock/auth/login.php");
exit();