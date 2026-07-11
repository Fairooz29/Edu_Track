<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("includes/db.php");
include("includes/header.php");
include("includes/navbar.php");

$user_id = $_SESSION['user_id'];
$today = date("Y-m-d");

$search = "";

if(isset($_GET['search']) && !empty($_GET['search'])){

    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $sql = "SELECT *
            FROM assignments
            WHERE user_id='$user_id'
            AND (
                title LIKE '%$search%'
                OR subject LIKE '%$search%'
            )
            ORDER BY due_date ASC";

}else{

    $sql = "SELECT *
            FROM assignments
            WHERE user_id='$user_id'
            ORDER BY due_date ASC";
}

$result = mysqli_query($conn,$sql);
?>

<div class="container mt-5">

<h2 class="mb-4">📚 My Assignments</h2>

<div class="row mb-4">

<div class="col-md-8">

<form method="GET">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by title or subject..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-primary" type="submit">
🔍 Search
</button>

</div>

</form>

</div>

<div class="col-md-4 text-end">

<a href="add_assignment.php" class="btn btn-success">
➕ Add Assignment
</a>

</div>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover shadow align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Title</th>
<th>Subject</th>
<th>Description</th>
<th>Priority</th>
<th>Due Date</th>
<th>Status</th>
<th>Attachment</th>
<th width="240">Actions</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars($row['subject']); ?></td>

<td>

<?php

if(!empty($row['description'])){

    if(strlen($row['description'])>50){

        echo htmlspecialchars(substr($row['description'],0,50))."...";

    }else{

        echo htmlspecialchars($row['description']);

    }

}else{

    echo "-";

}

?>

</td>

<td>

<?php

if($row['priority']=="High"){

    echo "<span class='badge bg-danger'>🔴 High</span>";

}elseif($row['priority']=="Medium"){

    echo "<span class='badge bg-warning text-dark'>🟡 Medium</span>";

}else{

    echo "<span class='badge bg-success'>🟢 Low</span>";

}

?>

</td>

<td><?php echo $row['due_date']; ?></td>

<td>

<?php

if($row['status']=="Completed"){

    echo "<span class='badge bg-success'>Completed</span>";

}elseif($row['status']=="Pending" && $row['due_date']<$today){

    echo "<span class='badge bg-danger'>Overdue</span>";

}else{

    echo "<span class='badge bg-warning text-dark'>Pending</span>";

}

?>

</td>

<td>

<?php

if(!empty($row['attachment'])){

    $file = "uploads/".$row['attachment'];

    if(file_exists($file)){

?>

<a
href="<?php echo $file; ?>"
target="_blank"
class="btn btn-info btn-sm">

📎 Open

</a>

<?php

    }else{

        echo "<span class='text-danger'>File Missing</span>";

    }

}else{

    echo "<span class='text-muted'>No File</span>";

}

?>

</td>

<td>

<a
href="view_assignment.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

👁 View

</a>

<a
href="edit_assignment.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

✏ Edit

</a>

<a
href="delete_assignment.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this assignment?');">

🗑 Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="9" class="text-center">

No assignments found.

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php include("includes/footer.php"); ?>