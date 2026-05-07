<?php
// //deklarasi variabel
// $variabel_01 = "Jln Trans Kalimantan, Desa lingga";                             
// $variabel_02 = "X";     
// $variabel_03 = "musik";                                
// $variabel_04 = "Yohanes wawan"; 
// $variabel_05 = "Sistem Informasi";                 
// //output
// echo "Perkenalkan nama saya                 :$variabel_01 <br>";
// echo "Saya Siswa/i dari Kelas               :$variabel_02 <br>";
// echo "Saya Dari Jurusan                     :$variabel_05 <br>";
// echo "Alamat dan tempat tinggal saya adalah :$variabel_03 <br>";
// echo "Hobi saya adalah                      :$variabel_04 <br>";

echo"Fungsi var_dump() dalam PHP digunakan untuk menampilkan informasi terstruktur tentang satu atau lebih variabel,
termasuk tipe data dan nilainya .....<br>";
 $x = 2;
$y = 90.0;

var_dump($x);
echo "<br>";
var_dump($y);
echo "<br>";
echo "<br>";

echo "angka 1 bernilai 12<br>";
echo "angka 2   bernilai 8<br>";
$angka1 = 12;//ini adalah variabel
$angka2 = 8;//ini adalah variabel

$jumlah = $angka1 + $angka2;//hasil 20
variabel jumlah adalah penampungan dari kedua variabel diatas

echo "hasil penjumlahan dari angka1 dan angka1 adalah:  $jumlah";
echo adalah suatu fungsi dalam php yang digunakan untuk menampilkan sebuah hasil/cetak hasil
?>


<?php
//tipe data boolean
//Berikan penjelasan dari 4 tipe variabel berikut:
// $var1 = 12.6000;
// $var2 = "12.6000";
// $var3 = 0.00;
?>



 <?php
$umur = 10;

$apakah_dewasa = ($umur >= 17);

if ($apakah_dewasa) {
    echo "Anda sudah dewasa.";
} else {
    echo "Anda belum dewasa.<br><br><hr>";
}
?>



<!--<?php
$nilai_1 = '78';
$nilai_2 = "78";
$nilai_3 = 78;
$nilai_4 = 7.8;
$nilai_5 = '7';


echo "nilai_1 = 85<br>";
echo "nilai_2 = 90<br>";
echo "nilai_3 = 78<br>";
$jumlah_nilai = $nilai_1 + $nilai_2 + $nilai_3;
$jumlah_pelajaran = 3;

$rata_rata = $jumlah_nilai / $jumlah_pelajaran;

echo "Total nilai: " . $jumlah_nilai . "<br>";
echo "Rata-rata nilai: " . $rata_rata . "<br><br>";
?> -->




<!-- <?php

$panjang = 2; 
$lebar = 2;    

echo "panjang persegi : 2<br>";
echo "lebar persegi : 2<br>";
echo "luas : .......?<br>";

$subtotal = $panjang * $lebar;

echo "Rumus<br><hr>";
echo "Luas = panjang x lebar<br>";
echo "Hasil : $subtotal<br><hr>";

var_dump($subtotal)
?> -->