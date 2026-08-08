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

// Total Assignments
$total_result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM assignments WHERE user_id='$user_id'");
$total = mysqli_fetch_assoc($total_result)['total'];

// Pending Assignments
$pending_result = mysqli_query($conn,"SELECT COUNT(*) AS pending FROM assignments WHERE user_id='$user_id' AND status='Pending'");
$pending = mysqli_fetch_assoc($pending_result)['pending'];

// Completed Assignments
$completed_result = mysqli_query($conn,"SELECT COUNT(*) AS completed FROM assignments WHERE user_id='$user_id' AND status='Completed'");
$completed = mysqli_fetch_assoc($completed_result)['completed'];

// Overdue Assignments
$overdue_result = mysqli_query($conn,"SELECT COUNT(*) AS overdue FROM assignments WHERE user_id='$user_id' AND status='Pending' AND due_date<'$today'");
$overdue = mysqli_fetch_assoc($overdue_result)['overdue'];

// Upcoming Assignments
$recent_query = mysqli_query($conn,"SELECT * FROM assignments WHERE user_id='$user_id' ORDER BY due_date ASC LIMIT 5");
?>

<div class="container mt-5">

    <h2>Welcome, <?php echo $_SESSION['full_name']; ?> 👋</h2>

    <p class="text-muted">
        Manage all your assignments from one place.
    </p>

    <?php if($overdue > 0){ ?>

        <div class="alert alert-danger">
            ⚠️ You have <strong><?php echo $overdue; ?></strong> overdue assignment(s)!
        </div>

    <?php } ?>

    <div class="row mt-4">

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center border-primary">
                <div class="card-body">
                    <h5>Total</h5>
                    <h2><?php echo $total; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center border-warning">
                <div class="card-body">
                    <h5>Pending</h5>
                    <h2 class="text-warning"><?php echo $pending; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center border-success">
                <div class="card-body">
                    <h5>Completed</h5>
                    <h2 class="text-success"><?php echo $completed; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center border-danger">
                <div class="card-body">
                    <h5>Overdue</h5>
                    <h2 class="text-danger"><?php echo $overdue; ?></h2>
                </div>
            </div>
        </div>

    </div>

    <div class="mb-4">

        <a href="add_assignment.php" class="btn btn-primary">
            ➕ Add Assignment
        </a>

        <a href="view_assignments.php" class="btn btn-success">
            📚 View Assignments
        </a>

        <a href="logout.php" class="btn btn-danger">
            🚪 Logout
        </a>

    </div>

    <!-- Upcoming Assignments -->

    <div class="card shadow mb-4">

        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">📌 Upcoming Assignments</h4>
        </div>

        <div class="card-body">

            <table class="table table-hover">

                <thead class="table-light">

                    <tr>
                        <th>Title</th>
                        <th>Subject</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                    </tr>

                </thead>

                <tbody>

                <?php

                if(mysqli_num_rows($recent_query)>0){

                    while($row=mysqli_fetch_assoc($recent_query)){

                ?>

                    <tr>

                        <td><?php echo htmlspecialchars($row['title']); ?></td>

                        <td><?php echo htmlspecialchars($row['subject']); ?></td>

                        <td>

                        <?php

                        if($row['priority']=="High"){
                            echo "<span class='badge bg-danger'>High</span>";
                        }
                        elseif($row['priority']=="Medium"){
                            echo "<span class='badge bg-warning text-dark'>Medium</span>";
                        }
                        else{
                            echo "<span class='badge bg-success'>Low</span>";
                        }

                        ?>

                        </td>

                        <td><?php echo $row['due_date']; ?></td>

                    </tr>

                <?php

                    }

                }else{

                    echo "<tr><td colspan='4' class='text-center'>No assignments available.</td></tr>";

                }

                ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- Assignment Analytics -->

    <div class="card shadow mb-5">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📊 Assignment Analytics</h4>
        </div>

        <div class="card-body text-center">

            <div style="width:320px;height:320px;margin:auto;">

                <canvas id="assignmentChart"></canvas>

            </div>

        </div>

    </div>

</div>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById("assignmentChart");

    new Chart(ctx, {

        type: "doughnut",

        data: {

            labels: ["Completed", "Pending", "Overdue"],

            datasets: [{

                data: [
                    <?php echo (int)$completed; ?>,
                    <?php echo (int)$pending; ?>,
                    <?php echo (int)$overdue; ?>
                ],

                backgroundColor: [
                    "#198754",
                    "#ffc107",
                    "#dc3545"
                ],

                borderWidth: 2

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {

                    position: "bottom"

                }

            }

        }

    });

});

</script>

<?php include("includes/footer.php"); ?>