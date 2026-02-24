<?php
session_start();
if(isset($_SESSION['user'])){
    header('Location: '.$_SESSION['user']['role'].'/patients.php');
}
header('Location: auth/login.php');