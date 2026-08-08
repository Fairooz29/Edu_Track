<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("includes/db.php");
include("includes/header.php");
include("includes/navbar.php");

if(!isset($_GET['id'])){
    header("Location: view_assignments.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM assignments
        WHERE id='$id'
        AND user_id='$user_id'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0){
    header("Location: view_assignments.php");
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>📄 Assignment Details</h3>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="220">Assignment Title</th>

<td><?php echo htmlspecialchars($row['title']); ?></td>

</tr>

<tr>

<th>Subject</th>

<td><?php echo htmlspecialchars($row['subject']); ?></td>

</tr>

<tr>

<th>Description</th>

<td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>

</tr>

<tr>

<th>Priority</th>

<td>

<?php

if($row['priority']=="High"){
echo "<span class='badge bg-danger'>🔴 High</span>";
}
elseif($row['priority']=="Medium"){
echo "<span class='badge bg-warning text-dark'>🟡 Medium</span>";
}
else{
echo "<span class='badge bg-success'>🟢 Low</span>";
}

?>

</td>

</tr>

<tr>

<th>Status</th>

<td>

<?php

if($row['status']=="Completed"){
echo "<span class='badge bg-success'>Completed</span>";
}else{
echo "<span class='badge bg-warning text-dark'>Pending</span>";
}

?>

</td>

</tr>

<tr>

<th>Due Date</th>

<td><?php echo $row['due_date']; ?></td>

</tr>

</table>

<a href="view_assignments.php" class="btn btn-secondary">

⬅ Back

</a>

<a href="edit_assignment.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">

✏ Edit

</a>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>