<?php
include('db.php'); 

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM cont_rec WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script type='text/javascript'>
                alert('contact deleted succesfully!');
                window.location.href = 'view_cont.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
