<?php
include 'db-config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$course_id=$_POST['course_id'];
$course_title=$_POST['title'];
$course_room=$_POST['room'];
$student_id=$_POST['student_id'];
$teacher_id=$_POST['teacher_id'];

$sql="INSERT INTO course(course_id,course_title,course_room,student_id,teacher_id)VALUES('$course_id','$course_title','$course_room','$student_id','$teacher_id')";
if ($conn->query($sql) === TRUE) {
    echo "New course added successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();}
?><html>
    <head>
        <title>Add course</title>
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
        <form action="course.php" method="post">
            <h1>course</h1>
            course_id:<input type="text" name="course_id"><br>
            course_title:<input type="text" name="title"><br>
            course_room:<input type="number" name="room"><br>
            student_id:<input type="text" name="student_id"><br>
            teacher_id:<input type="text" name="teacher_id"><br>
            <input type="submit" value="Add course"><br>
        </form>
    </body>
</html>