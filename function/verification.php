<?php 
    require '../config/condb.php';
    session_start();

    if(isset($_GET['verification_code'])){
        
        $verification_code = $_GET['verification_code'];
        $verifyEmailQuery = "SELECT * FROM user_account WHERE verification_code = '$verification_code' ";
        $verifyEmailResult = mysqli_query($conn, $verifyEmailQuery);
        
        
        if(mysqli_num_rows($verifyEmailResult)>0){

            $user = mysqli_fetch_array($verifyEmailResult);
            if($user['verification_status'] == "0"){
                $user_id = $user['user_id'];
        $verifyUser = "UPDATE user_account SET `verification_status` = '1' WHERE verification_code = '$verification_code' ";
        $verifyUserResult = mysqli_query($conn, $verifyUser);

        if($verifyUserResult){
            $_SESSION['message'] = "Account Verified! You can now proceed to Log In.";
            $_SESSION['icon'] = "success";
            header('Location: ../index.php');
            exit();
        }else{
            $_SESSION['message'] = "Error verifying account. Try again later.";
            $_SESSION['icon'] = "error";
            header('Location: ../index.php');
            exit();
        }
      }
    }
  }
?>