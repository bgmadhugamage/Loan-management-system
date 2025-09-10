<?php

include 'components/connect.php';

session_unset();
session_destroy();
//go to login
header('Location: login.php');
exit;
