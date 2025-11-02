<?php
include 'db-config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$student_id = $_POST['id'];
$full_name = $_POST['name'];
$email = $_POST['email'];

$sql = "INSERT INTO student(student_id, full_name, email) VALUES ('$student_id', '$full_name', '$email')";
if ($conn->query($sql) === TRUE) {
    echo "New student added successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();}
?><html>
<head>
    <title>Add Student</title> 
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
    background-color: #617a94ff;
}
    </style> 
</head>
<body>      
    <form method="post" action="student.php">
        <h2>student</h2>
        Student ID: <input type="text" name="id"><br>
        Name: <input type="text" name="name"><br>
        Email: <input type="text" name="email"><br>
        <input type="submit" value="Add Student">
    </form> 
</body>
</html>
