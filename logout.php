<?php

//START SESSION
session_start();

//CLEAR SESSION
session_unset();
session_destroy();

//BACK TO LOGIN
header("Location: login.php");
exit;
