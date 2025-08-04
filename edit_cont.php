<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $contact = $_POST['contact']; 
    $email = $_POST['email'];
    $address = $_POST['address'];

    if (empty($name) || empty($contact) || empty($email) || empty($address)) {
        echo "<script type='text/javascript'>
                alert('null field found!fill the fields!');
                window.location.href = 'view_cont.php';
              </script>";
        exit;
    } else {
    
    $sql = "UPDATE cont_rec SET contact='$contact', email='$email', address='$address' WHERE name='$name'";

    if ($conn->query($sql) === TRUE) {
        
        header("Location: view_cont.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
} else {
    if (!isset($_GET['name'])) {
        echo "Error: Name not set in URL.";
        exit;
    } else {
        $name = $_GET['name'];
        $sql = "SELECT * FROM cont_rec WHERE name='$name'";
        $result = $conn->query($sql);

        if ($result === FALSE) {
            echo "Error: " . $conn->error;
            exit;
        } else {
            $contact = $result->fetch_assoc();
            if (!$contact) {
                echo "No contact found!";
                exit;
            }
        }
    }
}
?>

<html>
<head>
<style>
        body {
            font-family: Arial, sans-serif;
            background-color: rgb(138, 218, 255);
            margin: 0;
            padding: 20px;
        }

        form {
            background-color:rgb(253, 144, 230);
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(255, 0, 0, 0.1);
            padding: 20px;
            max-width: 400px;
            margin: 0 auto;
        }

        label {
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }

        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: rgb(0, 255, 255);
            outline: 10px;
        }

        input[type="submit"] {
            background-color: rgb(238, 255, 89);
            color: black;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color:rgb(0, 225, 255);
            border: 2px solid  rgb(238, 255, 89);
        }
        
        button {
            background-color: rgb(238, 255, 89);
            color: black;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        button:hover {
            background-color:rgb(0, 225, 255);
            border: 2px solid  rgb(238, 255, 89);
        }
        

        .form-container {
            max-width: 100%;
            text-align: center;
        }

    </style>
</head>
<body>
<h2 style="text-align: center;">CONTACT MANAGEMENT SYSTEM</h2>
<form method="post" action="">
    Name:<input type="text" id="name" name="name" value="<?php echo isset($contact['name']) ? $contact['name'] : ''; ?>" ><br><br>
    Contact:<input type="text" id="contact" name="contact" value="<?php echo isset($contact['contact']) ? $contact['contact'] : ''; ?>"><br><br>
    Email:<input type="email" id="email" name="email" value="<?php echo isset($contact['email']) ? $contact['email'] : ''; ?>"><br><br>
    Address:<input type="text" id="address" name="address" value="<?php echo isset($contact['address']) ? $contact['address'] : ''; ?>"><br><br>
    <input type="submit" value="Update"><br><br>
    
</form>
</body>
</html>