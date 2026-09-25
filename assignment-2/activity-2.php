<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 2 Activity 2</title>
    <style>
        table {
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 0.5rem;
        }
    </style>
</head>

<body>
    <?php
    $shades = [
        "Light" => ["Light Red", "Light Green", "Light Blue"],
        "Normal" => ["Normal Red", "Normal Green", "Normal Blue"],
        "Dark" => ["Dark Red", "Dark Green", "Dark Blue"]
    ];
    ?>

    <h1>Shade Array</h1>
    <table>
        <tr>
            <th></th>
            <th>Red</th>
            <th>Green</th>
            <th>Blue</th>
        </tr>
        <?php
        foreach ($shades as $shadeName => $colors) {
            echo "<tr>";
            echo "<th>$shadeName</th>";
            foreach ($colors as $color) {
                echo "<td>$color</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>

</html>