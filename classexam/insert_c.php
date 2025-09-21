<?php
include_once "db_config.php";

if (isset($_POST['insert'])) {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    global $db;

    $add_c= $db->query("call add_customer('$name','$email','$phone')");

}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            display: flex;
            gap: 30px;
            padding: 50px;
        }
    </style>
</head>
<body>
    <div>

    <form action="" method="post">
        <label for="name">Enter Name:</label><br>
        <input type="text" name="name" id="name"><br>
        <label for="email">Enter email:</label><br>
        <input type="text" name="email" id="email"><br>
        <label for="phone">Enter phone:</label><br>
        <input type="text" name="phone" id="phone"><br><br>
        <button type="submit" name="insert">Add Customer</button>
    </form>
    </div>

    <div>
    <?php
  
 if (isset($_GET['delete'])) {
    $id=$_GET['delete'];
    global $db;

    $delete=$db->query("delete from customers where id=$id ");

 }


    global $db;
     
    $show = $db ->query("SELECT * FROM customers");
    $html = "<table border='1' cellpadding='5' cellspacing='0'>";
    $html .= "<tr><th>Name</th><th>Phone</th><th>Action</th></tr>";
    while ($row=$show->fetch_object()) {
        $html .= "<tr><th>{$row->name}</th><th>{$row->phone}</th><th><button><a href='insert_c.php?delete={$row->id}'>Delete</a></button></th></tr>";
    }
    $html .= "</table>";
    echo $html;
    ?>
    </div>

    <div>
        <?php
         global $db;
     
    $show = $db ->query("SELECT * FROM up_1000");
    $html = "<table border='1' cellpadding='5' cellspacing='0'>";
    $html .= "<tr><th>Name</th><th>Phone</th><th>customer_id</th><th>Amount</th></tr>";
    while ($row=$show->fetch_object()) {
        $html .= "<tr><th>{$row->name}</th><th>{$row->phone}</th><th>{$row->customer_id}</th><th>{$row->amount}</th></tr>";
    }
    $html .= "</table>";
    echo $html;
    ?>
    </div>


    
</body>
</html>