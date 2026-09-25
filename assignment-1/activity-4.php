<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 4</title>
</head>

<body>
    <?php
    echo "Numbers divisible by 2 and 5 from 60 to 4:<br>";
    for ($candidate = 60; $candidate >= 4; $candidate--) {
        if ($candidate % 2 == 0 && $candidate % 5 == 0) {
            echo "$candidate ";
        }
    }
    ?>
</body>

</html>