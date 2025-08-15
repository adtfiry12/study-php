<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>swichcase</title>
</head>
<body>
    <?php
    echo "<hr>";
    echo "<h3> contoh swich case </h3> <br>";
    echo "<hr>";

    // contoh swich case
    $level=3;

    switch ($level) {
        case 1:
            echo "pelajari HTML";
            break;
        case 2:
            echo " pelajari CSS";
            break;
        case 3:
            echo " pelajari java script";
            break;
        case 4:
            echo " pelajari PHP";
            break;
        default:
            echo "kamu bukan progamer";
    }
    
    ?>
</body>
</html>