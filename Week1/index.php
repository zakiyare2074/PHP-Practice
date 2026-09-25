<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practice Week 1</title>
</head>

<body>
    <?php
    echo "Hello from my PHP practice.<br>";
    print "This line uses print.<br>";

    $visitor = "Ayaan";
    $years = 21;
    define("COURSE_NAME", "PHP Basics");

    echo "Student: $visitor<br>";
    echo "Age: $years<br>";
    echo "Course: " . COURSE_NAME . "<br><br>";

    echo "If statement:<br>";
    if ($years >= 18) {
        echo "The student is an adult.<br>";
    } elseif ($years >= 13) {
        echo "The student is a teenager.<br>";
    } else {
        echo "The student is a child.<br>";
    }

    echo "<br>Switch statement:<br>";
    switch ($years) {
        case 18:
            echo "The student is exactly 18.";
            break;
        case 21:
            echo "The student is 21 years old.";
            break;
        default:
            echo "The student has another age.";
    }
    ?>
</body>

</html>