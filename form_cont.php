<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Name = $_POST['Name'];
    $Contact = $_POST['Contact'];
    $Email = $_POST['email'];
    $address = $_POST['address'];

  
    $image = $_FILES['image']['name'];
    $img_tmp = $_FILES['image']['tmp_name'];
    $img_folder = 'img/' . $image;  

    if (!is_numeric($Contact)) {
        echo "<script type='text/javascript'>
                alert('Enter contact in numeric value!');
                window.location.href = 'form_cont.php';
              </script>";
        exit;
    }
    
    
    if (move_uploaded_file($img_tmp, $img_folder)) {
    } else {
        echo "Error image not uploaded!";
    }
        $sql = "INSERT INTO cont_rec (name, contact, email, address, image) 
                VALUES ('$Name', '$Contact', '$Email', '$address', '$img_folder')";



        if ($conn->query($sql) === TRUE) {
            echo "New contact added successfully!";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
   
}
?>

<html>
<head>
    <title>Insert Contact</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: rgb(138, 218, 255);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .form {
            background-color: rgb(253, 144, 230);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(255, 0, 0, 0.1);
            width: 450px;
            text-align: center;
        }

        .cont {
            color: rgb(0, 0, 0);
            font-size: 26px;
            margin-bottom: 20px;
        }
        .tit {
            color: rgb(0, 105, 109);
            font-size: 22px;
            margin-bottom: 20px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 2px solid rgb(238, 255, 89);
        }

        input:focus, textarea:focus {
            border-color: rgb(0, 255, 255);
            outline: 10px;
        }

        .btn {
            background-color: rgb(238, 255, 89);
            color: black;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
            border: 2px solid rgb(0, 225, 255);
        }

        .btn:hover {
            background-color: rgb(0, 225, 255);
            border: 2px solid rgb(238, 255, 89);
        }

        .contact {
            background-color: rgb(238, 255, 89);
            color: black;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
            border: 2px solid rgb(0, 225, 255);
        }

        .contact:hover {
            background-color: rgb(0, 225, 255);
            border: 2px solid rgb(238, 255, 89);
        }

        textarea {
            resize: vertical;
            height: 120px;
        }
    </style>
</head>

<body>
<div class="form">
<h2 class="cont">CONTACT MANAGEMENT SYSTEM</h2>
<h2 class="tit">ADD NEW CONTACT</h2>
<form method="post" action="" enctype="multipart/form-data">
    <input type="text" name="Name" placeholder="Name" required><br>
    <input type="text" name="Contact" placeholder="Contact" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <textarea name="address" placeholder="Address" required></textarea><br>
    
   
    <input type="file" name="image" required><br>
    
    <button type="submit" class="btn">Contact Add</button>
    <button onclick="window.location.href='view_cont.php'" class="contact">View Contact</button>
</form>
</div>
</body>
</html>
