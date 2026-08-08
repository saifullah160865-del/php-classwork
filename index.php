<?php
include("./config/config.php");
$success = false;

if (isset($_POST['submit'])) {

    $name = $_POST['nameValue'];
    $message = $_POST['messageValue'];

    $insert_query = "INSERT INTO queries (query_name, query_message)
                     VALUES ('$name','$message')";

    $execute = mysqli_query($connection, $insert_query);

    if ($execute) {
        $success = true;
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Handling</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <form method="POST" action="">
        <input type="text" name="nameValue" placeholder="Enter Name" required>

        <br><br>

        <textarea name="messageValue" placeholder="Enter Message" required></textarea>

        <br><br>

        <button type="submit" name="submit">Submit</button>
    </form>

    <?php
    if ($success) {
    ?>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Your Data Has Been Submitted Successfully',
                icon: 'success'
            });
        </script>
    <?php
    }
    ?>

</body>

</html>