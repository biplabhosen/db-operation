<?php

class Student
{
    private $id, $name, $batch;

    public function __construct($id, $name, $batch)
    {
        $this->id = $id;
        $this->name = $name;
        $this->batch = $batch;
    }

    // return string instead of echo
    public function result() {
        $students = file("students.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($students as $oneStudent) {
            list($studentId, $studentResult) = explode(",", $oneStudent);
            if ($studentId == $this->id) {
                return "{$this->name} got {$studentResult}";
            }
        }
        return "Result not found for ID $this->id.";
    }
}

$output = "";

// Handle form submission
if(isset($_POST["submit"])){
    $name = $_POST["name"];
    $id = $_POST["id"];
    $batch = $_POST["batch"];

    $student = new Student($id, $name, $batch);
    $output = $student->result();
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Result | Basic Logical Problems Series</title>
    
</head>
<body>
<div class="container">
    <h1>Check Your Result Now</h1>
    <form method="post">
        <label>Enter Your Name:</label><br>
        <input type="text" name="name"><br>
        <label>Enter Your ID:</label><br>
        <input type="text" name="id"><br>
        <label>Enter Your Batch:</label><br>
        <input type="text" name="batch" ><br>
        <input type="submit" value="Check Result" name="submit">
    </form>

    <?php if($output): ?>
        <h3 class="output"><?= $output ?></h3>
    <?php endif; ?>
</div>
</body>
</html>