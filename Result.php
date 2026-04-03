<?php
session_start();    
    if (isset($_SESSION["First_Name"]) && isset($_SESSION["Last_Name"]) && isset($_SESSION["age"]) && isset($_SESSION["weight"]) && isset($_SESSION["height"])) {
        

    $firstName = $_SESSION["First_Name"];
    $lastName = $_SESSION["Last_Name"];
    $age = $_SESSION["age"];
    $bmi = $_SESSION["weight"] / (($_SESSION["height"]) * $_SESSION["height"]);
        
    if ($bmi < 18.5) {
        $status = "Underweight";
    } else if ($bmi <= 18.5 && $bmi < 24.9) {
        $status = "Healthy weight";
    } else if ($bmi <= 18.5 && $bmi < 24.9) {
        $status = "Overweight";
    } else if ($bmi <= 25.0 && $bmi < 29.9) { 
        $status = "Healthy weight";
    } else {
        $status = "Overweight";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="result.css">
    <title>Document</title>
</head>

<body class="result-container">
    <form action="Result.php" method="post">
        <h2>Results</h2>

        <div>
            <p>
                <b>First Name: </b> <?php
                    echo $firstName;        
                ?>
            </p>

            <p>
                <b>Last Name: </b>
                <?php
                    echo $lastName;        
                ?>
            </p>
            
            <p>
                <b>Age: </b>
                <?php
                    echo $age;        
                ?>
            </p>
            
            <p>
                <b>BMI:</b> 
                <?php
                    echo number_format($bmi, 2);        
                ?>
            </p>
            
            <p>
                <b>Status: </b>
                <?php
                    echo $status;        
                ?>
            </p>
        </div>
        
        <button type="submit" name="go_back" >Back</button>
    </form>
</body>
</html>

<?php 
    if (isset($_POST["go_back"])) {
        session_destroy();
        header("Location: index.php");
    }
?>