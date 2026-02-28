<?php
include "connectionweb.php";

$departments = [
    "Human Resources",
    "Finance",
    "IT Department",
    "Registrar",
    "Accounting",
    "Administration",
    "Maintenance"
];

function generateEmployeeID($conn) {
    $result = $conn->query("SELECT employee_id FROM employees ORDER BY id DESC LIMIT 1");
    if ($result->num_rows > 0) {
        $lastID = $result->fetch_assoc()['employee_id'];
        $num = (int) str_replace("EMP-", "", $lastID);
        $num++;
        return "EMP-" . str_pad($num, 4, "0", STR_PAD_LEFT);
    } else {
        return "EMP-0001";
    }
}


if (isset($_POST['add'])) {
    $employee_id = generateEmployeeID($conn);

    $conn->query("
        INSERT INTO employees (
            employee_id,
            full_name,
            gender,
            dob,
            address,
            contact,
            email,
            department,
            position,
            status,
            date_hired
        ) VALUES (
            '$employee_id',
            '{$_POST['full_name']}',
            '{$_POST['gender']}',
            '{$_POST['dob']}',
            '{$_POST['address']}',
            '{$_POST['contact']}',
            '{$_POST['email']}',
            '{$_POST['department']}',
            '{$_POST['position']}',
            'Active',
            '{$_POST['date_hired']}'
        )
    ");

    header("Location: employees.php");
    exit();
}


if (isset($_POST['update'])) {
    $conn->query("
        UPDATE employees SET
            full_name = '{$_POST['full_name']}',
            department = '{$_POST['department']}',
            position = '{$_POST['position']}',
            status = '{$_POST['status']}'
        WHERE id = {$_POST['id']}
    ");
}


if (isset($_GET['delete'])) {
    $conn->query("UPDATE employees SET status='Inactive' WHERE id=".(int)$_GET['delete']);
}


$edit = null;
if (isset($_GET['edit']) || isset($_GET['view'])) {
    $id = (int)($_GET['edit'] ?? $_GET['view']);
    $edit = $conn->query("SELECT * FROM employees WHERE id=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Employee Management - G3-Company</title>
<link rel="stylesheet" href="admin.css">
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
<div class="header">Employee Management</div>

<div class="card">
<h3><?= isset($_GET['edit']) ? "Edit Employee" : "Add Employee" ?></h3>

<form method="POST">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<div class="form-grid">

<input value="<?= $edit['employee_id'] ?? generateEmployeeID($conn) ?>" readonly>

<input name="full_name" placeholder="Full Name"
value="<?= $edit['full_name'] ?? '' ?>" required>

<select name="department" required>
    <option value="">-- Select Department --</option>
    <?php foreach ($departments as $dept): ?>
        <option value="<?= $dept ?>"
        <?= (isset($edit['department']) && $edit['department'] == $dept) ? 'selected' : '' ?>>
        <?= $dept ?>
        </option>
    <?php endforeach; ?>
</select>

<input name="position" placeholder="Position"
value="<?= $edit['position'] ?? '' ?>" required>

<?php if (isset($_GET['edit'])): ?>
<select name="status">
    <option <?= $edit['status']=="Active"?"selected":"" ?>>Active</option>
    <option <?= $edit['status']=="Inactive"?"selected":"" ?>>Inactive</option>
</select>
<?php else: ?>
<input name="gender" placeholder="Gender" required>
<input type="date" name="dob" required>
<input name="address" placeholder="Address" required>
<input name="contact" placeholder="Contact" required>
<input name="email" placeholder="Email" required>
<input type="date" name="date_hired" required>
<?php endif; ?>

</div>

<br>
<button name="<?= isset($_GET['edit']) ? 'update' : 'add' ?>">
<?= isset($_GET['edit']) ? 'Update Employee' : 'Add Employee' ?>
</button>
</form>
</div>

<div class="card">
<table>
<tr>
<th>Employee ID</th>
<th>Name</th>
<th>Department</th>
<th>Position</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM employees ORDER BY id DESC");
while ($row = $result->fetch_assoc()):
?>
<tr>
<td><?= $row['employee_id'] ?></td>
<td><?= $row['full_name'] ?></td>
<td><?= $row['department'] ?></td>
<td><?= $row['position'] ?></td>
<td><?= $row['status'] ?></td>
<td>
<a href="?view=<?= $row['id'] ?>">View</a>
<a href="?edit=<?= $row['id'] ?>">Edit</a>

<?php if ($row['status'] == 'Active'): ?>
<a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Deactivate this employee?')">Deactivate</a>
<?php else: ?>
<span>Inactive</span>
<?php endif; ?>

</td>
</tr>
<?php endwhile; ?>
</table>
</div>

<?php if (isset($_GET['view'])): ?>
<div class="card">
<h3>Employee Details</h3>
<p><b>Employee ID:</b> <?= $edit['employee_id'] ?></p>
<p><b>Name:</b> <?= $edit['full_name'] ?></p>
<p><b>Email:</b> <?= $edit['email'] ?></p>
<p><b>Department:</b> <?= $edit['department'] ?></p>
<p><b>Position:</b> <?= $edit['position'] ?></p>
<p><b>Status:</b> <?= $edit['status'] ?></p>
</div>
<?php endif; ?>

</div>
</div>

</body>
</html>