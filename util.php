<?php
//to add employees(Insertion)
function insertEmployee($conn, $name, $email, $department, $salary)
{
    $sql = "INSERT INTO employee(name,email,department,salary)
            VALUES('$name','$email','$department','$salary')";

    return mysqli_query($conn, $sql);
}

//to read data

function getEmployees($conn){
    $sql ="Select * from employee";

     return mysqli_query($conn, $sql);
}

//get emp by id

function getEmployeeById($conn, $id)
{
    $sql = "SELECT * FROM employee WHERE id='$id'";

    return mysqli_query($conn, $sql);
}

//update


function updateEmployee($conn, $id, $name, $email, $department, $salary)
{
    // SQL query to update an existing employee
    $sql = "UPDATE employee
            SET
                name = '$name',
                email = '$email',
                department = '$department',
                salary = '$salary'
            WHERE id = '$id'";

    // Execute the query
    return mysqli_query($conn, $sql);
}

//delete

function deleteEmployee($conn, $id)
{
    $sql = "DELETE FROM employee WHERE id='$id'";

    return mysqli_query($conn, $sql);
}

?>
