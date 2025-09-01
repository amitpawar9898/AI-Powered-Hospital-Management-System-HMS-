<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patients</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fa;
            margin: 0;
            padding: 20px;
        }
        h2, h3 {
            text-align: center;
            color: #333;
        }
        form {
            text-align: center;
            margin-bottom: 20px;
        }
        input, button {
            padding: 8px 12px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
            border: none;
        }
        button:hover {
            background-color: #45a049;
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        a {
            text-decoration: none;
            color: red;
            font-weight: bold;
        }
        a:hover {
            color: darkred;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>Patients</h2>
<form method="post">
    <input type="text" name="name" placeholder="Patient Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <input type="text" name="gender" placeholder="Gender" required>
    <input type="text" name="contact" placeholder="Contact" required>
    <button type="submit" name="add">Add Patient</button>
</form>

<?php
// Insert
if(isset($_POST['add'])){
    $conn->query("INSERT INTO patients (name, age, gender, contact) 
                  VALUES ('{$_POST['name']}', '{$_POST['age']}', '{$_POST['gender']}', '{$_POST['contact']}')");
    header("Location: patients.php");
    exit;
}

// Delete
if(isset($_GET['delete'])){
    $conn->query("DELETE FROM patients WHERE id={$_GET['delete']}");
    header("Location: patients.php");
    exit;
}

// List
$result = $conn->query("SELECT * FROM patients");
echo "<h3>Patients List</h3>
      <table>
      <tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Contact</th><th>Action</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['age']}</td>
            <td>{$row['gender']}</td>
            <td>{$row['contact']}</td>
            <td><a href='patients.php?delete={$row['id']}'>❌ Delete</a></td>
          </tr>";
}
echo "</table>";
?>
<br>
<a class="back-link" href="index.php">⬅ Back</a>

</body>
</html>
