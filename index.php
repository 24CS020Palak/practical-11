<?php
include 'db_connect.php';

$search = '';
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM students WHERE name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM students";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head><title>Student List</title></head>
<body>
<h2>Student List</h2>

<form method="GET" action="">
    Search by Name: <input type="text" name="search" value="<?php echo $search; ?>">
    <button type="submit">Search</button>
</form>
<br>

<a href="add_student.php">Add New Student</a>
<br><br>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>
<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['course']}</td>
            <td><a href='delete_student.php?id={$row['id']}'>Delete</a></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No students found</td></tr>";
}
?>
</table>
</body>
</html>
