<?php

include_once("../comman/dbConnect.php");
include_once("../comman/config.php");

session_start();


session_destroy();

redirect("login.php");


?>