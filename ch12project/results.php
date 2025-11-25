<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Lookup Result</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['student_email']);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    // Replace these with your DB credentials
    $conn = mysqli_connect('localhost', 'root', '', 'taus_data');
    if (!$conn) {
        echo '<div class="message">Failed to connect to database.</div>';
    } else {
        $query = "SELECT full_name, email FROM tbl_student WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_bind_result($stmt, $full_name, $found_email);
            mysqli_stmt_fetch($stmt);
            echo '<div class="message">Student found: ' . htmlspecialchars($full_name) . ' (' . htmlspecialchars($found_email) . ')</div>';
        } else {
            echo '<div class="message">Email not found.</div>';
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
} else {
    echo '<div class="message">Invalid request.</div>';
}
?>
    <p><a href="index.php">Return to Lookup</a></p>
</body>
</html>