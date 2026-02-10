<?php
include "init.php";


    $register = $_POST['register']; // either "0" or "1"
    $register = "0";

    // Check if the value is valid
    if ($register !== "0" && $register !== "1") {
        echo "Invalid value!";
        exit;
    }

    // Update the `Register` value in the database (assuming `ProcessStatus` table has `ID` and `Register` columns)
    $sql = "UPDATE ProcessStatus SET Register = ? WHERE ID = 1"; // Adjust the ID condition if necessary

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $register); // Bind the parameter to prevent SQL injection

    if ($stmt->execute()) 
    {
        echo "Register value updated successfully!";
    }
    else
    {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
?>
