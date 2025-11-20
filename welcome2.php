<?php 
    session_start();
    if(!$_SESSION['fullname']){
        header('Location: manager_login.php');
        exit();
    }else{echo"Welcome", $_SESSION['fullname'],"to 2025.";}
?>