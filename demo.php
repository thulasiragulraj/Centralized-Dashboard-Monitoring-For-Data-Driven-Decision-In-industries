<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Tasks</title>
    <style>
        /* Global styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Title styles */
        h2 {
            text-align: center;
            margin-top: 50px;
            font-size: 28px;
            color: #333;
        }

        /* Table container styles */
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Table headers style */
        th {
            background-color: #040b8c;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }

        /* Table data style */
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        /* Table row hover effect */
        tr:hover {
            background-color: #f1f1f1;
        }

        /* Table row alternate background color */
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Make sure table is responsive */
        @media (max-width: 768px) {
            table {
                width: 100%;
                margin: 10px 0;
            }
            th, td {
                padding: 8px;
            }
        }

        /* Button styling */
        .update-status {
            background-color: #ff9800;
            color: white;
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .update-status:hover {
            background-color: #e68900;
        }
    </style>
</head>
<body>

<h2>Assigned Tasks</h2>

<table border="1" width="80%" align="center">
    <tr>
        <th>Task ID</th>
        <th>Task Title</th>
        <th>Task Description</th>
        <th>Assigned To</th>
        <th>Deadline</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Action</th> <!-- For updating status -->
    </tr>

    <?php while($task = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $task['id']; ?></td>
            <td><?php echo $task['task_title']; ?></td>
            <td><?php echo $task['task_description']; ?></td>
            <td><?php echo $task['teamleader_name']; ?></td>
            <td><?php echo $task['deadline']; ?></td>
            <td><?php echo $task['priority']; ?></td>
            <td><?php echo $task['status']; ?></td>
            <td><?php echo $task['created_at']; ?></td>
            <td>
                <!-- Update status button -->
                <form method="post" action="update_status.php">
                    <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                    <select name="status" required>
                        <option value="Pending" <?php if($task['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="In Progress" <?php if($task['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                        <option value="Completed" <?php if($task['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                    </select>
                    <button type="submit" name="update_status" class="update-status">Update</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<?php
include("dbconnect.php");

if (isset($_POST['update_status'])) {
    $task_id = mysqli_real_escape_string($conn, $_POST['task_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $query = "UPDATE tasks SET status='$status' WHERE id='$task_id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Task status updated successfully!'); window.location.href='assigned_tasks.php';</script>";
    } else {
        echo "<script>alert('Error updating task status.'); window.location.href='assigned_tasks.php';</script>";
    }
}
?>
