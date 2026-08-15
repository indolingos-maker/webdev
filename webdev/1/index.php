    <!DOCTYPE html>
    <html>
        <body>
        <h1>Soal 1</h1>
    <?php
$kode_produk = "BRG001";
$nama_produk = "Kain Katun";
$harga       = 25000;
$qty         = 25;
$diskon_persen = 5; 

$total_kotor = $harga * $qty;
$nilai_diskon = $total_kotor * ($diskon_persen / 100);
$total_bersih = $total_kotor - $nilai_diskon;

echo "Nama Produk: " , $nama_produk , "<br>";
echo "Harga: Rp" , number_format($harga, 0, ',', '.') , "<br>";
echo "Qty: " , $qty , "<br>";
echo "Diskon: " , $diskon_persen , "%<br>";
echo "Total: Rp" , number_format($total_bersih, 0, ',', '.');
?>
<h1>Soal 2</h1>

<form method="post" action="index.php">
<label for="number">Masukkan stok: </label>
<input type="number" name="number" id="number" required>
<input type="submit" name="soal2" value="Submit"></form>
<?php 
$Stok = " ";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['soal2'])) {
        $quantity = $_POST['number'];

        if ($quantity > 100 ) {
                $Stok = "Stok Banyak";}
        else if($quantity <= 100 && $quantity >= 20) {
                $Stok = "Stok Cukup";}
        else if($quantity < 20 && $quantity >= 1) {
                $Stok = "Stok Menipis";}
        else if($quantity == 0) {
                $Stok = "Stok Habis";}
    }   
      echo $Stok;
     ?><br>
    <h1>Soal 3</h1>

<?php
$produk = [
    'Kain Katun',
    'Kain Rayon',
    'Benang',
    'Kancing',
    'Resleting'
];
foreach ($produk as $index => $item) :
    $nomor = $index + 1;
    echo $nomor , ".", $item, "<br>";
endforeach;
//ohh produknya dijadiin index ok//

?>

<h1>Soal 4</h1> 
<?php
$hargae  = 100000;
$qtye    = 15;
$diskon = 10;

function hargaTotal($hargae,$qtye,$diskon){
    $hargaRaw = $hargae * $qtye;
   $diskon = $hargae * $qtye * ($diskon/100);
    $hargaBayar = $hargaRaw - $diskon;
    return $hargaBayar;
}
echo hargaTotal($hargae,$qtye,$diskon);
?>