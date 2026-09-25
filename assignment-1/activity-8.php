<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1 Activity 8</title>
    <style>
        table {
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #777;
            padding: 0.35rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <th>x</th>
            <?php
            for ($header = 1; $header <= 10; $header++) {
                echo "<th>$header</th>";
            }
            ?>
        </tr>
        <?php
        for ($rowNumber = 1; $rowNumber <= 10; $rowNumber++) {
            echo "<tr><th>$rowNumber</th>";
            for ($columnNumber = 1; $columnNumber <= 10; $columnNumber++) {
                $product = $rowNumber * $columnNumber;
                echo "<td>$product</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>

</html>