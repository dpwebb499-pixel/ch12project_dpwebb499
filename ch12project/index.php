<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Lookup Project</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Student Lookup Project</h1>
    <p>Your Name Here</p>
    <p><?php echo date('F j, Y'); ?></p>

    <form action="results.php" method="POST">
        <label for="student_email">Student Email:</label>
        <input type="email" id="student_email" name="student_email" required>
        <input type="submit" value="Lookup">
    </form>
</body>
</html>