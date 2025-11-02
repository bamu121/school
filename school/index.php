<?php
session_start();
if (!isset($_SESSION["username"])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>School Management System</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f8;
      color: #333;
      padding: 20px;
    }
    header {
      background-color: #2c3e50;
      color: white;
      padding: 20px;
      text-align: center;
    }
    nav {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      background-color: #ecf0f1;
      padding: 10px;
      margin-bottom: 30px;
    }
    nav a {
      text-decoration: none;
      color: #007BFF;
      margin: 10px;
      font-weight: bold;
      padding: 8px 16px;
      border-radius: 4px;
      transition: background-color 0.3s;
    }
    nav a:hover {
      background-color: #dfe6e9;
    }
    main {
      max-width: 800px;
      margin: auto;
      background-color: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    footer {
      text-align: center;
      margin-top: 40px;
      font-size: 0.9em;
      color: #777;
    }
    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>Welcome to School Management System</h1>
  </header>
  <nav>
    <a href="login.php">login</a>
    <a href="index.php">Home</a>
    <a href="student.php">Student</a>
    <a href="teacher.php">Teacher</a>
    <a href="course.php">Course</a>
    <a href="contact.php">Contact</a>
    <a href="Services.html">Service</a>
  </nav>

  <main>
    <h2>Dashboard Overview</h2>
    <p>Hello, <strong><?php echo $_SESSION["username"]; ?></strong>! Use the navigation above to manage students, teachers, courses, and more.</p>
    <ul>
      <li><strong>Student Section:</strong> Add, update, or view student records.</li>
      <li><strong>Teacher Section:</strong> Manage teacher profiles and assignments.</li>
      <li><strong>Course Section:</strong> Organize course details and schedules.</li>
      <li><strong>Contact:</strong> Reach out for support or inquiries.</li>
      <li><strong>Services:</strong> Explore additional features and tools.</li>
    </ul>
  </main>

  <footer>
    &copy; 2025 School Management System. All rights reserved.
  </footer>
</body>
</html>
