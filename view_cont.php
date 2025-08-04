<html>
<head>
<style>

            body{
                background-color: rgb(217, 161, 255);
            }
            table {
                background-color: rgb(255, 254, 173);
                width: 60%;
                margin: 20px auto;
                border-collapse: collapse;
                font-family: Arial, sans-serif;
                border: 1px solid rgba(73, 73, 73, 0.29);
                box-shadow: 0 2px 8px rgba(29, 29, 29, 0.56);
            }
            th, td {
                padding: 10px;
                text-align: left;
                border: 1px solid #ddd;
            }
            th {
                background-color: rgb(255, 254, 173);
            }
            tr:nth-child(even) {
                background-color:rgb(255, 142, 230);
            }
            tr:nth-child(odd) {
                background-color:rgb(129, 215, 255);
            }
            tr:hover {
                background-color:rgb(59, 193, 255);
            }
            a {
                color:rgb(0, 17, 255);
                font-weight: bold;
            }
            a:hover {
                color:rgb(255, 251, 0);
            }
            h2{
            align: center;
            }
          </style>
   
</head>
<body>
<h2 style="text-align: center;">CONTACT MANAGEMENT SYSTEM</h2>
<?php
include('db.php');

$sql = "SELECT * FROM cont_rec";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Email</th>
                <th>address</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>";

    while($row = $result->fetch_assoc()) {
       $image_path = $row["image"] ? $row["image"] : 'default.jpg'; 
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["name"] . "</td>
                <td>" . $row["contact"] . "</td>
                <td>" . $row["email"] . "</td>
                <td>" . $row["address"] . "</td>
                <td><img src='" . $image_path . "' alt='Image' style='width: 100px; height: 100px;'></td>
                <td>
                    <a href='edit_cont.php?name=" . $row["name"] . "'>Edit</a> |
                    <a href='delete_cont.php?id=" . $row["id"] . "'>Delete</a>
                </td>
            </tr>";
    }

    echo "</table>";
} else {
    echo "No contacts found";
}
?>
<center>
<button onclick="window.print()" style="padding: 1vw 5vw; background-color: rgb(104, 104, 250); font-size: 20px; margin-bottom: 20px; border-radius: 10px; border: none; color: #fff;">Print Contact</button>
</center>
</body>
</html>