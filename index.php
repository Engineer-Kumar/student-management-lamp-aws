<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

/* ===== Database Config ===== */
$servername = getenv("DB_HOST");
$username   = getenv("DB_USER");
$password   = getenv("DB_PASS");
$dbname     = "student_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* ===== DELETE ===== */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: index.php");
    exit;
}

/* ===== INSERT ===== */
if (isset($_POST['add'])) {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $course = $_POST['course'];
    $marks  = $_POST['marks'];

    $conn->query("INSERT INTO students (name,email,course,marks)
                  VALUES ('$name','$email','$course','$marks')");
    header("Location: index.php");
    exit;
}

/* ===== UPDATE ===== */
if (isset($_POST['update'])) {
    $id     = (int)$_POST['id'];
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $course = $_POST['course'];
    $marks  = $_POST['marks'];

    $conn->query("UPDATE students
                  SET name='$name', email='$email', course='$course', marks='$marks'
                  WHERE id=$id");
    header("Location: index.php");
    exit;
}

/* ===== FETCH FOR EDIT ===== */
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editData = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
}

/* ===== FETCH ALL ===== */
$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Management Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
:root {
    --primary:#2563eb;
    --success:#16a34a;
    --danger:#dc2626;
    --bg:#f1f5f9;
}

body {
    margin:0;
    font-family: "Segoe UI", Arial, sans-serif;
    background:var(--bg);
}

header {
    background:var(--primary);
    color:white;
    padding:20px;
    text-align:center;
    font-size:22px;
    font-weight:600;
}

.container {
    width:90%;
    max-width:1100px;
    margin:30px auto;
}

/* ----- Card ----- */
.card {
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

/* ----- Form ----- */
.form-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:15px;
}

.form-grid input {
    padding:12px;
    border-radius:6px;
    border:1px solid #cbd5e1;
    font-size:14px;
}

button {
    padding:12px 18px;
    border:none;
    border-radius:6px;
    font-size:14px;
    cursor:pointer;
    color:white;
}

.btn-primary { background:var(--primary); }
.btn-success { background:var(--success); }
.btn-danger  { background:var(--danger); }

/* ----- Table ----- */
table {
    width:100%;
    border-collapse:collapse;
    margin-top:25px;
}

th {
    background:#1e293b;
    color:white;
    padding:12px;
    text-align:center;
}

td {
    padding:12px;
    border-bottom:1px solid #e5e7eb;
    text-align:center;
}

tr:hover { background:#f8fafc; }

.action-btn {
    text-decoration:none;
    padding:6px 12px;
    border-radius:5px;
    color:white;
    font-size:13px;
}

.edit { background:var(--success); }
.delete { background:var(--danger); }

footer {
    text-align:center;
    padding:15px;
    color:#64748b;
    font-size:13px;
}
</style>
</head>

<body>

<header>
    Student Management Dashboard
</header>

<div class="container">

<div class="card">
<form method="post">
<input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

<div class="form-grid">
<input type="text" name="name" placeholder="Student Name" required value="<?= $editData['name'] ?? '' ?>">
<input type="email" name="email" placeholder="Email Address" required value="<?= $editData['email'] ?? '' ?>">
<input type="text" name="course" placeholder="Course" required value="<?= $editData['course'] ?? '' ?>">
<input type="number" name="marks" placeholder="Marks" required value="<?= $editData['marks'] ?? '' ?>">
</div>

<br>

<?php if ($editData): ?>
<button class="btn-success" type="submit" name="update">Update Student</button>
<?php else: ?>
<button class="btn-primary" type="submit" name="add">Add Student</button>
<?php endif; ?>

</form>
</div>

<div class="card">
<table>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Marks</th><th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['course']) ?></td>
<td><?= $row['marks'] ?></td>
<td>
<a class="action-btn edit" href="?edit=<?= $row['id'] ?>">Edit</a>
<a class="action-btn delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this record?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

</div>

<footer>
© Student Dashboard • LAMP on AWS
</footer>

</body>
</html>

