<?php
include 'db-config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$teacher_id = $_POST['teacher_id'];
$full_name = $_POST['name'];
$email = $_POST['email'];

$sql = "INSERT INTO teacher(teacher_id, full_name, email) VALUES ('$teacher_id', '$full_name', '$email')";
if ($conn->query($sql) === TRUE) {
    echo "New teacher added successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();}
?><html>
<head>
    <title>Add Teacher</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #a26565ff;
        }
        h1{
           color: #333; 
        }
        form {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    max-width: 400px;
}
form input[type="text"],
form input[type="number"],
form input[type="email"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
}
form input[type="submit"] {
    background-color: #007BFF;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 4px;
    cursor: pointer;
}
form input[type="submit"]:hover {
    background-color: #0056b3;
}
        
    </style> 
</head>
<body>
    <form method="post" action="teacher.php">
        <h2>Teacher</h2>
        Teacher ID: <input type="text" name="teacher_id"><br>
        Name: <input type="text" name="name"><br>
        Email: <input type="text" name="email"><br>
        <input type="submit" value="Add Teacher">
    </form>
</body>
</html>