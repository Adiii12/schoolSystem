<?php
   session_start();
   include '../../conn/conn.php';
    $username = $_POST['u_name'];
    $password = $_POST['password'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM admin where username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $querySearch = mysqli_stmt_get_result($stmt);
    $userCount = mysqli_num_rows($querySearch);

    if($userCount){
        $userPass = mysqli_fetch_assoc($querySearch);
        $db_pass = $userPass['password'];
        if($password == $db_pass){
         $_SESSION['username'] = $userPass['username'];
         $_SESSION['image'] = $userPass['image'];
            header("location:../../../index.php");
        }else{
            echo 'password is Incorrect';
        }
    }

    
?>