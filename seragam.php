<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>seragam</title>
</head>
<body>
    <?php 

    echo "<h3><center>menentukan seragam wikrama</center></h3><hr>";

    $seragam="minggu";

    switch ($seragam) {
        case "senin":
            echo " $seragam seragam almamater";
            break;
        case "selasa":
            echo " $seragam seragam putih hitam";
            break;
        case "rabu":
            echo " $seragam seragam pramuka";
            break;
        case "kamis":
            echo " $seragam seragam putih hijau";
            break;
        case "jumat":
            echo " $seragam seragam muslim";
        default :
            echo "$seragam adalah hari libur";
    }
    
    ?>
</body>
</html>