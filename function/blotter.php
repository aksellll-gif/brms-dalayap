<?php 
    include '../config/login.php';


    if(isset($_POST['submitBlotter'])){

        $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
        $bSender = mysqli_real_escape_string($conn, $_POST['user_fullname']);
        $user_email = mysqli_real_escape_string($conn, $_POST['user_email']);
        $bReport = mysqli_real_escape_string($conn, $_POST['user_blotter']);

       /* if(isset($_FILES['user_image']) && $_FILES['user_image']['error'] === UPLOAD_ERR_OK) {
        $image_name = $_FILES['user_image']['name'];
        $image_tmp_name = $_FILES['user_image']['tmp_name'];
        $image_path = "../assets/images/" . $image_name; 

        if(move_uploaded_file($image_tmp_name, $image_path)) {*/

            $sendBlotter = "INSERT INTO blotter_report (user_id, bSender, user_email, bReport)
            VALUES ('$user_id', '$bSender', '$user_email', '$bReport')";
      /*  } else {

            $_SESSION['message'] = "Error Uploading Image.";
            $_SESSION['icon'] = "error";
            header('Location: ../index.php');
            exit();
        }
    } else {

        $_SESSION['message'] = "Image not uploaded.";
        $_SESSION['icon'] = "error";
        header('Location: ../index.php');
        exit();
    } */


    $sendBlotterResult = mysqli_query($conn, $sendBlotter);

        if($sendBlotterResult){
            $_SESSION['message'] = "Blotter Sent Successfully. Wait for an Email from the Barangay.";
            $_SESSION['icon'] = "success";
            header('Location: ../index.php');
            exit();
        }else{
            $_SESSION['message'] = "Error Sending Blotter Report.";
            $_SESSION['icon'] = "error";
            header('Location: ../index.php');
            exit();
        }
    }
?>