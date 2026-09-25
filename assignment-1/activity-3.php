<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 3</title>
</head>

<body>
    <?php
    echo "Odd values from 4 to 22:<br>";
    for ($current = 4; $current <= 22; $current++) {
        if ($current % 2 != 0) {
            echo "$current ";
        }
    }

    echo "<br><br>Even values from 42 to 10:<br>";
    for ($current = 42; $current >= 10; $current--) {
        if ($current % 2 == 0) {
            echo "$current ";
        }
    }
    ?>
</body>

</html>