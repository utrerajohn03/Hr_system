<?php
include "connectionweb.php";

$result = $conn->query("SELECT * FROM employees ORDER BY full_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard - G3-Company</title>
<link rel="stylesheet" href="employees.css">
    <link rel="icon" href="g3con.png">

</head>
<body>

<div class="wrapper">

<div class="sidebar">
    <h2>Admin</h2>
    <a href="admindash.php">Home</a>
    <a href="employees.php">Employees</a>
    <a href="#">Reports</a>
    <a href="logout.php">Logout</a>
</div>


    <div class="main">
        <div class="header">Employee List</div>

        <div class="card">
            <table>
                <tr>
                    <th>Employee ID</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Address</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th>Date Hired</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['employee_id']) ?></td>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                    <td><?= htmlspecialchars($row['dob']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>
                    <td><?= htmlspecialchars($row['contact']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['department']) ?></td>
                    <td><?= htmlspecialchars($row['position']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td><?= htmlspecialchars($row['date_hired']) ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>
