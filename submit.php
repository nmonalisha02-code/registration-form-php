<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Collect and sanitize input data
        $name = htmlspecialchars($_POST['fullname']);
        $email = htmlspecialchars($_POST['email']);
        $course = htmlspecialchars($_POST['course']);

        // Display the formatted output
        echo "<div class='success-card'>";
        echo "<h3>✅ Registration Successful!</h3>";
        echo "<hr>";
        echo "<div class='info-row'><strong>Name:</strong> " . $name . "</div>";
        echo "<div class='info-row'><strong>Email:</strong> " . $email . "</div>";
        echo "<div class='info-row'><strong>Selected Course:</strong> " . $course . "</div>";
        echo "<br><a href='index.html'><button>Go Back</button></a>";
        echo "</div>";
    } else {
        echo "<p style='color:red; text-align:center;'>No data submitted.</p>";
    }
    ?>
</div>

</body>
</html>