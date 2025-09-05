<?php 
    include '../config/login.php';

    function transaction_id() {
        $numbers = '0123456789';
        $randomString = '';
        for ($i = 0; $i < 6; $i++) {
            $randomString .= $numbers[rand(0, strlen($numbers) - 1)];
        }
        return $randomString;
    }

    if(isset($_POST['requestBtn'])){

        $transaction_id = transaction_id();
        $user_fullname = mysqli_real_escape_string($conn, $_POST['user_fullname']);
        $user_email = mysqli_real_escape_string($conn, $_POST['user_email']);
        $document_type = mysqli_real_escape_string($conn, $_POST['document_type']);
        $user_purpose = mysqli_real_escape_string($conn, $_POST['user_purpose']);

        $requestQuery = "INSERT INTO transaction_data (transaction_id, user_fullname, user_email, document_type, user_purpose)
        VALUES ('$transaction_id', '$user_fullname', '$user_email', '$document_type', '$user_purpose')";
        $requestResult = mysqli_query($conn, $requestQuery);

        if($requestResult){
            $_SESSION['message'] = "Request Submitted! Wait for Email to claim your Document.";
            $_SESSION['icon'] = "success";
            header('Location: ../index.php');
            exit();
        }else{
            $_SESSION['message'] = "Error Requesting Document";
            $_SESSION['icon'] = "error";
            header('Location: ../index.php');
            exit();
        }
    }
?>