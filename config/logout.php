<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>

<body>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Logged Out Successfully!',
            showConfirmButton: false,
            timer: 500
        }).then(function() {
            window.location.href = '../index.php';
        });
    </script>
</body>

</html>
