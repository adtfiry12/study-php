<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bilangan positif, negatif, dan nol</title>
</head>
<body>
  <?php 
  echo "<h3><center>menentukan bilangan positif,negatif,dan nol</center></h3><hr>";
  $angka=0;
  if($angka > 0){
    echo "$angka ini bilangan positif";
  }elseif($angka < 0){
    echo "$angka ini bilangan negatif";
  }else{
        echo "$angka ini bilangan nol";
    }
  
  ?>  
</body>
</html>