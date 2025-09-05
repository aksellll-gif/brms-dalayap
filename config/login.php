<?php 
    require 'condb.php';
    session_start();

    if(isset($_POST['loginBtn'])){

        $user_email = mysqli_real_escape_string($conn, $_POST['user_email']);
        $user_password = mysqli_real_escape_string($conn, $_POST['user_password']);

        $loginQuery = "SELECT * FROM user_account WHERE user_email = '$user_email' AND user_password = '$user_password' ";
        $loginResult = mysqli_query($conn, $loginQuery);

        if($loginResult->num_rows>0){
            $user = $loginResult->fetch_assoc();
            if($user['verification_status'] == "1"){

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['message'] = "Log In Successfull!";
                $_SESSION['icon'] = "success";
                header('Location: ../index.php');
                exit();
            }else{
                $_SESSION['message'] = "Verify your account first. Check Email for Verification!";
                $_SESSION['icon'] = "warning";
                header('Location: ../index.php');
                exit();
            }
    }else{
        $_SESSION['message'] = "Invalid Credentials. Please Register an Account.";
        $_SESSION['icon'] = "warning";
        header('Location: ../index.php');
        exit();
    }
}
?>