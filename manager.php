<?php 
    session_start();
    require_once('settings.php');

    $fullname1 = trim($_POST['name']);
    $password1 = trim($_POST['password']);
    $sql = "SELECT * FROM manager WHERE full_name = '$fullname1' AND password = '$password1'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
        

            if ($row){
                $_SESSION['fullname'] = $fullname1;
                header('Location: welcome2.php');
            }else{
                echo"Login failed. <a href='user_login.php'>Try again</a>";
               
            }
?>