<?php

$output = null;

function resultCheck($gradeRange){
    switch ($gradeRange) {
        case "A+":
            return "You Got A+ (Outstanding)";
        case "A":
            return "You Got A (Very Good)";
        case "B":
            return "You Got B (Good)";
        case "C":
            return "You Got C (Poor)";
        case "Fail":
            return "You have (Failed)";
        default:
            return "Please select a valid option.";
    }
}

if(isset($_POST["submit"])){
    $selectedRange = $_POST["mark"];   // value from dropdown
    $output = resultCheck($selectedRange);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Result</title>
    
</head>
<body>
<div class="container">
    <h1>Check Your Result Now</h1>
    <form action="result.php" method="post">
        <label for="mark">Select Your Mark Range:</label>
        <select name="mark" id="mark" required>
            <option value="">-- Select --</option>
            <option value="A+">A+</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="Fail">Fail</option>
        </select>
        <input type="submit" value="Check Result" name="submit">
    </form>

    <?php if($output): ?>
        <h3 class="output"><?= $output ?></h3>
    <?php endif; ?>
</div>
</body>
</html>