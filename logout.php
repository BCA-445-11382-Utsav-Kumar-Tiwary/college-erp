<?php
session_start();
session_unset();
session_destroy();

header("Location: /college_erp/login.php");
exit;
