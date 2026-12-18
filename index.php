<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $nama = "miftah ainur ridho";
    $alamat = "pakong pamekasan";
    $umur = 20;
    $menikah = false;
    $tinggi = 168.7;
     ?>
    <ul>
        <li>nama: <?= $nama; ?></li>
        <li>alamat: <?php echo $alamat; ?></li>
        <li>umur: <?php echo $umur; ?></li>
        <li>menikah: <?php echo $menikah; ?></li>
        <li>tinggi: <?php echo $tinggi; ?></li>
    </ul>

     ========================
     BIODATA MENGUNAKAN ARRAY
     ========================
    
    <?php
    $biodata = ["miftah ainur ridho", "pakong pamekasan", 20, false, 168.7];
    ?>
    <p>nama: <?php echo $biodata[0]; ?></p>
    <p>alamat: <?php echo $biodata[1]; ?></p>
    <p>umur: <?php echo $biodata[2]; ?></p>
    <p>menikah: <?php echo $biodata[3]; ?></p>
    <p>tinggi: <?php echo $biodata[4]; ?></p>

        ============================
    NAMA NAMA HERO ML MENGGUNAKAN ARRAY
        ============================

    <?php
    $ML = ["martis", "karry", "hanaby", "hirara"];
    ?>
    <h3>hero 1: <?= $ML[0]; ?></h3>
    <h3>hero 2: <?= $ML[1]; ?></h3>
    <h3>hero 3: <?= $ML[2]; ?></h3>
    <h3>hero 4: <?= $ML[3]; ?></h3>
    
   ===========================
   MENGGUNAKAN ARRAY ASOSIATIF
   ===========================
    <?php
    $data = [
        "nama" => "miftah ainur ridho",
        "alamat" => "pakong",
        "umur" => 20,
        "status" => true,
    ]
    ?>
    <ul>
        <li>nama: <?= $data ["nama"];?></li>
        <li>alamat: <?= $data ["alamat"];?></li>
        <li>umur: <?= $data ["umur"];?></li>
        <li>status: <?= $data ["status"];?></li>
    </ul>

</body>
</html>