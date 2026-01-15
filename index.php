<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

  <?php

  $nilai = 80;

  if($nilai < 70 ){
    echo "Anda tidak lulus";
  }else if($nilai > 80) {
    echo "Anda Lulus";
  } else{
    echo "Anda lulus pas banget";
  }

  echo "</br>";

  $angka = 2;

  switch($angka) {
    case 1 :
      echo "satu";
      break;
    case 2 :
      echo "dua";
      break;
    default :
      echo "Lainnya";
      break;
  }

  echo "<br>";

  $gambar = ["img/p1.jpg", "img/p2.png"];

  $hewan = ["kucing", "anjing", "burung"]; //array index
  $arrMultiDimensi = [[1, 2, 3], [4, 5, 6], [7, 8, 9]];
  $arrAssosiatif = [[
   "nama" => "Doddy",
   "jabatan" => "Owner",
   "umur" => "20",
   ], [
    "nama" => "Doddy",
    "jabatan" => "Mentri",
    "umur" => "30",
   ]];

  //  echo $hewan;
  //  echo "<br>";
  //  echo $arrMultiDimensi[1][2];
  //  echo "<br>";
  //  echo $arrAssosiatif[1]["jabatan"];
  //  echo "<br>";

  //  for ($i = 0; $i < count($hewan); $i++) {
  //   echo "$hewan[$i] <br>";
  //  }

  //  foreach ($arrMultiDimensi as $arr){
  //   foreach ($arr as $isi){
  //     echo "$isi";
  //   }
  //  }

   foreach ($arrAssosiatif as $arr){
    foreach ($arr as $isi){
      echo "$isi";
    }
   }

   
  ?>

  <ul>
    <li> <img src= <?php echo "$gambar[0]"?> widh= 50 height = 50 ></li>
    <li>Nama: <?php echo $arrAssosiatif[0]["nama"] ?></li>
    <li>Jabatan: <?php echo $arrAssosiatif[0]["jabatan"] ?></li>
    <li>Umur: <?php echo $arrAssosiatif[0]["umur"] ?></li>
  </ul>

  <ul>`
    <li> <img src= <?php echo "$gambar[0]"?> widh= 50 height = 50 ></li>
    <li>Nama: <?php echo $arrAssosiatif[1]["nama"] ?></li>
    <li>Jabatan: <?php echo $arrAssosiatif[1]["jabatan"] ?></li>
    <li>Umur: <?php echo $arrAssosiatif[1]["umur"] ?></li>
  </ul>
  
</body>
</html>