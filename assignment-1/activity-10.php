<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 10</title>
</head>

<body>
    <?php
    echo "Prime numbers from 20 to 60:<br>";

    for ($candidate = 20; $candidate <= 60; $candidate++) {
        $prime = true;

        if ($candidate < 2) {
            $prime = false;
        }

        for ($factor = 2; $factor * $factor <= $candidate; $factor++) {
            if ($candidate % $factor == 0) {
                $prime = false;
                break;
            }
        }

        if ($prime) {
            echo "$candidate ";
        }
    }
    ?>
</body>

</html>