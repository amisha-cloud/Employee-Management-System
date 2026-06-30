<?php

include "config.php";
include "util.php";

//Insertion
$message = "";

if(isset($_POST['save']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $salary = trim($_POST['salary']);

    $result = insertEmployee($conn, $name, $email, $department, $salary);

    if($result)
    {
        $message = "Employee Added Successfully";
         header("Location: index.php");
         exit();
    }
    else
    {
        $message = "Error : " . mysqli_error($conn);
    }
}
//Read
$employees = getEmployees($conn);

//fetching data first

$editData = null;

if(isset($_GET['edit']))
{
    $id = $_GET['edit'];

    $result = getEmployeeById($conn, $id);

    $editData = mysqli_fetch_assoc($result);
}

//updating
if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];

    updateEmployee($conn, $id, $name, $email, $department, $salary);

    header("Location: index.php");
    exit();
}

//delete
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    $result = deleteEmployee($conn, $id);

    if($result)
    {
        header("Location: index.php");
        exit();
    }
    else
    {
        echo mysqli_error($conn);
    }
}


include "views/form.php";

?>