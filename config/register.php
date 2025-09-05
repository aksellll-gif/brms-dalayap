<?php 
    require 'condb.php';
    session_start();

    /* this is for email authentication */
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    //Load Composer's autoloader
    require 'vendor/autoload.php';

    function email_verification($user_email, $verification_code){
        $mail = new PHPMailer(true);

        $mail -> isSMTP();
        $mail -> SMTPAuth = true;

        $mail->Host = "smtp.gmail.com";
        $mail->Username = "aikocastro025@gmail.com";
        $mail->Password = "vjdq gwqp wgpp clnj";
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;

        $mail->setFrom("aikocastro025@gmail.com", "BRMS Verification");
        $mail->addAddress($user_email);

        $mail->isHTML(true);
        $mail->Subject = "BRMS Email Verification";

        $email_template = "
            <h3>This is your verification link for BRMS</h3>
            <h5>Please Verify Your Account on the link below.</h5>
            <a href='http://localhost/dalayap/function/verification.php?verification_code=$verification_code'> Verify Here ! </a>
        ";

        $mail->Body = $email_template;
        $mail->send();
    }

    function generateVerificationCode() {
        $numbers = '0123456789';
        $randomString = '';
        for ($i = 0; $i < 6; $i++) {
            $randomString .= $numbers[rand(0, strlen($numbers) - 1)];
        }
        return $randomString;
    }

    if(isset($_POST['registerBtn'])){

        $user_firstname = mysqli_real_escape_string($conn, $_POST['user_firstname']);
        $user_lastname = mysqli_real_escape_string($conn, $_POST['user_lastname']);
        $user_email = mysqli_real_escape_string($conn, $_POST['user_email']);
        $user_password = mysqli_real_escape_string($conn, $_POST['user_password']);
        $verification_code = generateVerificationCode();

        $checkResident = "SELECT * FROM resident_data WHERE firstName = '$user_firstname' AND lastName = '$user_lastname' ";
        $checkResidentResult = mysqli_query($conn, $checkResident);

        if($checkResidentResult->num_rows>0){
            $resident = $checkResidentResult->fetch_assoc();

            $resident_id = $resident['resident_id'];

            $addResident = "INSERT INTO user_account (user_id, user_firstname, user_lastname, user_email, user_password, verification_code)
            VALUES ('$resident_id', '$user_firstname', '$user_lastname', '$user_email', '$user_password', '$verification_code')";
            $addResidentResult = mysqli_query($conn, $addResident);
            
            if($addResidentResult){
                email_verification($user_email, $verification_code);

                $_SESSION['message'] = "Account created! Check Email to verify your account.";
                $_SESSION['icon'] = "success";
                header('Location: ../index.php');
                exit();
            }else{
                $_SESSION['message'] = "There was an error creating your account. Try again later.";
                $_SESSION['icon'] = "error";
                header('Location: ../index.php');
                exit();
            }
        }else{
            $_SESSION['message'] = "Resident is not registered to the system!";
            $_SESSION['icon'] = "warning";
            header('Location: ../index.php');
            exit();
        }
    }
?>