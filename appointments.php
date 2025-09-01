<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments</title>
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
        form select, form input, form button {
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

<h2>Appointments</h2>
<form method="post">
    <select name="patient_id" required>
        <option value="">Select Patient</option>
        <?php
        $patients = $conn->query("SELECT * FROM patients");
        while($p = $patients->fetch_assoc()){
            echo "<option value='{$p['id']}'>{$p['name']}</option>";
        }
        ?>
    </select>

    <select name="doctor_id" required>
        <option value="">Select Doctor</option>
        <?php
        $doctors = $conn->query("SELECT * FROM doctors");
        while($d = $doctors->fetch_assoc()){
            echo "<option value='{$d['id']}'>{$d['name']} ({$d['specialization']})</option>";
        }
        ?>
    </select>

    <input type="date" name="date" required>
    <button type="submit" name="add">Schedule Appointment</button>
</form>

<?php
// Insert
if(isset($_POST['add'])){
    $conn->query("INSERT INTO appointments (patient_id, doctor_id, date) 
                  VALUES ('{$_POST['patient_id']}', '{$_POST['doctor_id']}', '{$_POST['date']}')");
    header("Location: appointments.php");
    exit;
}

// Delete
if(isset($_GET['delete'])){
    $conn->query("DELETE FROM appointments WHERE id={$_GET['delete']}");
    header("Location: appointments.php");
    exit;
}

// List
$result = $conn->query("SELECT a.id, p.name AS patient, d.name AS doctor, a.date 
                        FROM appointments a
                        JOIN patients p ON a.patient_id=p.id
                        JOIN doctors d ON a.doctor_id=d.id");
echo "<h3>Appointments List</h3>
      <table>
      <tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Action</th></tr>";
while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['patient']}</td>
            <td>{$row['doctor']}</td>
            <td>{$row['date']}</td>
            <td><a href='appointments.php?delete={$row['id']}'>❌ Delete</a></td>
          </tr>";
}
echo "</table>";
?>

<a class="back-link" href="index.php">⬅ Back</a>

</body>
</html>
