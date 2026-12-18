<?php
$nama = ["kukuh", "misbahol", "irfan"];
$mahasiswa = [
    [
        "nama" => "kukuh",
        "nim" => "20251230012",
        "prodi" => "sistem informasi",
    ],[
        "nama" => "misbahol",
        "nim" => "20251230013",
        "prodi" => "sistem informasi",
    ],[
        "nama" => "irfan",
        "nim" => "20251230014",
        "prodi" => "sistem informasi",
    ],




]
 foreach($mahasiswa as $mhs) {
    echo $mhs ["nim"]
}