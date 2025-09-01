<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        body {
            background: #f4f7fa;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h2, h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        form {
            text-align: center;
            margin-bottom: 30px;
        }
        form input, form button {
            padding: 8px 12px;
            margin: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        form button {
            background: #4CAF50;
            color: white;
            border: none;
            transition: 0.3s;
        }
        form button:hover {
            background: #45a049;
        }
        table {
            width: 80%;
            margin: 0 auto;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background: #4CAF50;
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

<h2>Doctors</h2>
<form method="post">
    <input type="text" name="name" placeholder="Doctor Name" required>
    <input type="text" name="specialization" placeholder="Specialization" required>
    <input type="text" name="contact" placeholder="Contact" required>
    <button type="submit" name="add">Add Doctor</button>
</form>

<?php
// Insert
if(isset($_POST['add'])){
    $conn->query("INSERT INTO doctors (name, specialization, contact) 
                  VALUES ('{$_POST['name']}', '{$_POST['specialization']}', '{$_POST['contact']}')");
    header("Location: doctors.php");
    exit;
}

// Delete
if(isset($_GET['delete'])){
    $conn->query("DELETE FROM doctors WHERE id={$_GET['delete']}");
    header("Location: doctors.php");
    exit;
}

// List
$result = $conn->query("SELECT * FROM doctors");
echo "<h3>Doctors List</h3>
      <table>
      <tr><th>ID</th><th>Name</th><th>Specialization</th><th>Contact</th><th>Action</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['specialization']}</td>
            <td>{$row['contact']}</td>
            <td><a href='doctors.php?delete={$row['id']}'>❌ Delete</a></td>
          </tr>";
}
echo "</table>";
?>

<a class="back-link" href="index.php">⬅ Back</a>

</body>
</html>
