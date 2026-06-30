
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee CRUD</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Employee Management System</h2>

    <?php
    if(!empty($message))
    {
        echo "<h3>$message</h3>";
    }
    ?>

    <form method="POST">

     <input
    type="hidden"
    name="id"
    value="<?php echo $editData['id'] ?? ''; ?>"
>

        <label>Name</label>
       <input
        type="text"
        name="name"
        value="<?php echo $editData['name'] ?? ''; ?>"
        required>

        <label>Email</label>
        <input type="email"
        name="email" 
        value="<?php echo $editData['email'] ?? ''; ?>"
        required>

        <label>Department</label>
        <input type="text" 
        name="department"
        value="<?php echo $editData['department'] ?? ''; ?>"
         required>

        <label>Salary</label>
        <input type="number" name="salary"
        value="<?php echo $editData['salary'] ?? ''; ?>"
        required>

        <?php
if($editData)
{
?>

<button type="submit" name="update">
    Update Employee
</button>

<?php
}
else
{
?>

<button type="submit" name="save">
    Save Employee
</button>

<?php
}
?>

    </form>

    <br><br>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Salary</th>
            <th>Action</th>
        </tr>

        <?php

        while($row = mysqli_fetch_assoc($employees))
        {
        ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['name']; ?></td>

            <td><?php echo $row['email']; ?></td>

            <td><?php echo $row['department']; ?></td>

            <td><?php echo $row['salary']; ?></td>

            <td>
                <a href="index.php?edit=<?php echo $row['id']; ?>">Edit</a>
               <a href="index.php?delete=<?php echo $row['id']; ?>"
   onclick="return confirm('Are you sure you want to delete this employee?')">
    Delete
</a>
            </td>

        </tr>

        <?php
        }
        ?>

    </table>

</div>

</body>
</html>