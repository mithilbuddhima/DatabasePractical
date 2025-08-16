<?php
// Database Connection
$srv = "localhost";
$db = "mydb";  // Make sure your database name is correct
$uid = "root";  // Default for XAMPP
$pwd = "";  // Default for XAMPP
$conn = mysqli_connect($srv, $uid, $pwd, $db);

// Check the connection
if (!$conn) {
    die("Connection Failed : " . mysqli_connect_error());
}

// Initialize variables
$StID = $StName = $StAdd = $DOB = $Gen = $TelNo = "";

// Search Record
if (isset($_POST["btnFind"])) {
    $sql = "SELECT * FROM Stud WHERE StID='$_POST[numStID]'";
    $res = $conn->query($sql);
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $StID = $row['StID'];
            $StName = $row['StName'];
            $StAdd = $row['StAdd'];
            $DOB = $row['DOB'];
            $Gen = $row['Sex'];
            $TelNo = $row['TelNo'];
        }
    } else {
        echo "No results found.";
    }
}

// Insert Record
if (isset($_POST["btnNew"])) {
    $sql = "INSERT INTO Stud (StID, StName, StAdd, DOB, Sex, TelNo) 
            VALUES ('$_POST[numStID]', '$_POST[txtStName]', '$_POST[txtStAdd]', '$_POST[datDOB]', '$_POST[txtGen]', '$_POST[numTelNo]')";
    if (mysqli_query($conn, $sql)) {
        echo "New record added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

// Update Record
if (isset($_POST["btnSave"])) {
    $sql = "UPDATE Stud 
            SET StName='$_POST[txtStName]', StAdd='$_POST[txtStAdd]', DOB='$_POST[datDOB]', Sex='$_POST[txtGen]', TelNo='$_POST[numTelNo]' 
            WHERE StID='$_POST[numStID]'";
    if (mysqli_query($conn, $sql)) {
        echo "Record updated successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

// Delete Record
if (isset($_POST["btnDelete"])) {
    $sql = "DELETE FROM Stud WHERE StID='$_POST[numStID]'";
    if (mysqli_query($conn, $sql)) {
        echo "Record deleted successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Form</title>
    <style type="text/css">
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
        }
        .ft {
            width: 400px;
            background-color: #C9F;
            border: 2px solid #00F;
            border-radius: 0px 15px 0px 15px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            align-items: center;
        }
        .ld {
            width: 45%;
            font-weight: bold;
        }
        .rd {
            width: 50%;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
            padding: 5px;
        }
        input[type="submit"],
        input[type="button"] {
            width: 100%;
            padding: 6px;
            margin-top: 4px;
            cursor: pointer;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <form class="ft" name="frmStud" action="" method="post">
        <div class="row">
            <div class="ld">Student ID</div>
            <div class="rd"><input type="number" name="numStID" placeholder="Student ID" value="<?php echo $StID ?>" /></div>
        </div>
        <div class="row">
            <div class="ld">Student Name</div>
            <div class="rd"><input type="text" name="txtStName" placeholder="Student Name" value="<?php echo $StName ?>" /></div>
        </div>
        <div class="row">
            <div class="ld">Student Address</div>
            <div class="rd"><input type="text" name="txtStAdd" placeholder="Address" value="<?php echo $StAdd ?>" /></div>
        </div>
        <div class="row">
            <div class="ld">Date of Birth</div>
            <div class="rd"><input type="date" name="datDOB" placeholder="Date of Birth" value="<?php echo $DOB ?>" /></div>
        </div>
        <div class="row">
            <div class="ld">Gender</div>
            <div class="rd"><input type="text" name="txtGen" placeholder="Gender" value="<?php echo $Gen ?>" /></div>
        </div>
        <div class="row">
            <div class="ld">Telephone No</div>
            <div class="rd"><input type="number" name="numTelNo" placeholder="Telephone No" value="<?php echo $TelNo ?>" /></div>
        </div>
        <div class="row">
            <div class="ld"><input type="submit" name="btnFind" value="Search Record" /></div>
            <div class="rd"><input type="submit" name="btnNew" value="Insert Record" /></div>
        </div>
        <div class="row">
            <div class="ld"><input type="submit" name="btnSave" value="Update Record" /></div>
            <div class="rd"><input type="submit" name="btnDelete" value="Delete Record" /></div>
        </div>
        <div class="row">
            <div class="ld"><input type="button" name="btnClear" value="Clear Record" onClick="cle()" /></div>
        </div>
    </form>
</body>
</html>