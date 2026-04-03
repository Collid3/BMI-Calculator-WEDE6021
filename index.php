<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="index.css">
        <title>Document</title>
    </head>
    <body>
        <form action="index.php" method="post">
            <h2>BMI Calculator</h2>

            <input type="text" placeholder="First Name" name="First_Name" >
            <input type="text" placeholder="Last Name" name="Last_Name" >
            
            <div>
                <input type="text" placeholder="Age" name="age">
                <input type="text" placeholder="Weight" name="weight">
                <input type="text" placeholder="Height" name="height">
            </div>
            
            <button type="submit" name="bmi_calc" >Calculate</button>
    </form>
</body>
</html>

<?php
    if (!empty($_POST["weight"]) && !empty($_POST["height"]) && !empty($_POST["First_Name"]) && !empty($_POST["Last_Name"]) && !empty($_POST["age"])) {

        $_SESSION["First_Name"] = $_POST["First_Name"];
        $_SESSION["Last_Name"] = $_POST["Last_Name"];
        $_SESSION["age"] = $_POST["age"];
        $_SESSION["weight"] = $_POST["weight"];
        $_SESSION["height"] = $_POST["height"];
    
        header("Location: Result.php");    
    }
?>

