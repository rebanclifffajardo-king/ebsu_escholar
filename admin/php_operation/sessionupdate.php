<?php

session_start();
require_once("../../db/databaseConnection.php"); 
require_once("classes.php");
require_once("functions.php"); 

$user = getUserDataStud($_SESSION['id']);
$_SESSION['user'] = serialize($user);
header('location: ../../account.php');