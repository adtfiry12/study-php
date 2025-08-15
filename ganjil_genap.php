<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>variabel ganjil genap</title>
</head>
<body>
    <?php 
    echo "<h3><center>menentukan bilangan ganjil atau genap</center></h3>", "<hr>"; 
    $nilai=49;
    if($nilai % 2 == 0){
        echo "$nilai adalah bilangan genap";
    }else{
        echo "$nilai adalah bilangan ganjil";
    }
    
    ?>
</body>
</html>