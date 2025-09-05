<?php 
    require '../config/condb.php';
    session_start();
    
    if(isset($_POST['updatePasswordBtn'])){

        $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
        $user_password = mysqli_real_escape_string($conn, $_POST['password2']);

        $updatePassword = "UPDATE user_account SET `user_password` = '$user_password' WHERE user_id = '$user_id' ";
        $updatePasswordResult = mysqli_query($conn, $updatePassword);

        if($updatePasswordResult){
            $_SESSION['message'] = "Password Updated Successfully!";
            $_SESSION['icon'] = "success";
            header('Location: ../index.php');
            exit();
        }else{
            $_SESSION['message'] = "Error Updating Password";
            $_SESSION['icon'] = "error";
            header('Location: ../index.php');
            exit();
        }

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/all.min.css">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    
    <title>PASSWORD RESET BRMS</title>
</head>
<body>
    <div class="container container-fluid p-5">
        <div class="row">
            <div class="col-3">
                
            </div>
            <div class="col">
                <h3 class="text-center text-danger">Reset Your Password Here</h3>
                <div class="border-bottom fw-bold text-success"></div>
                <?php 
                    if(isset($_GET['verification_code'])) {
                        $verification_code = $_GET['verification_code'];
                    } elseif(isset($_POST['verification_code'])) {
                        $verification_code = $_POST['verification_code'];
                    } 
                    $selectUserQuery = "SELECT * FROM user_account WHERE verification_code = '$verification_code' ";
                    $selectUserResult = mysqli_query($conn, $selectUserQuery);

                    if($selectUserResult->num_rows>0){
                        $user = $selectUserResult->fetch_assoc();
                ?>
                    <form action="" method="post" class="text-center mt-3 px-5">
                        <label for="" class="form-label fw-bold text-primary">EMAIL</label>
                        <input type="text" class="form-control mb-3 text-center fw-bold" value="<?= $user['user_email'] ?>" readonly>
                        <label for="" class="form-label fw-bold text-primary">USERNAME</label>
                        <input type="text" class="form-control mb-3 text-center fw-bold" value="<?= $user['user_firstname'] ?>" readonly>
                        <input type="text" name="user_id" value="<?= $user['user_id'] ?>" hidden>
                        <label for="password1" class="form-label fw-bold text-primary">NEW PASSWORD</label>
                        <input type="password" id="password1" name="password1" class="form-control mb-3 text-center" onkeyup="comparePasswords()" required>
                        <label for="password2" class="form-label fw-bold text-primary">CONFIRM NEW PASSWORD</label>
                        <input type="password" id="password2" name="password2" class="form-control mb-3 text-center" onkeyup="comparePasswords()" required>

                        
                        <p id="passwordError" style="color: red; display: none;">Passwords do not match!</p>
                        <button class="btn btn-outline-danger float-end" name="updatePasswordBtn">Reset Password</button>
                    </form>
                <?php 
                    }
                ?>
            </div>
            <div class="col-3">
                
            </div>
        </div>
    </div>
  
    <script>
    function comparePasswords() {
        var password1 = document.getElementById("password1").value;
        var password2 = document.getElementById("password2").value;
        
        var error = document.getElementById("passwordError");
        
        if (password1 === password2) {
            error.style.display = "none";
        } else {
            error.style.display = "block";
        }
    }
</script>
<script src="../assets/js/bootstrap.min.js"></script>
<script src="../assets/js/sweetalert.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 

?>