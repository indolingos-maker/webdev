<H1>Re-create Soal 1</h1>
<h2>Soal 1</h2>
<?php
$kode_produk = "BRG001";
$nama_produk = "Kain Katun";
$harga       = "25000";
$qty         = "10";
$diskon      = "5";

function postDisc($harga,$qty,$diskon) {
        $totalHarga = $harga * $qty;
        $discount = $qty * ($harga*($diskon/100));
        $postDisc = $totalHarga - $discount;
        return $postDisc ;
}
echo "Nama produk : Rp".$nama_produk . "<br>";
echo "Harga : Rp".number_format($harga,0,".",",") . "<br>";
echo "Stok : Rp".$qty . "<br>";
echo "Diskon : Rp".$diskon . "%" . "<br>";
echo "Harga total : Rp".number_format(postDisc($harga,$qty,$diskon),0,".",",") . "<br>";

/*Errors :
- Fungsi variable menggunakan tanda kutip (")
- Lupa taruh semicolon
why does some even use function and some dont
*/?>
<h2>Soal 2</h2>
<form method="post" action="recreate.php">
<label>Masukkan stok: </label>
<input type="number" name="stok" id="stok" required>
<input type="submit" value="Submit" nama="submit"></form>
<?php
/*
Qty > 100      → Stok Banyak
Qty 20 - 100   → Stok Cukup
Qty 1 - 19     → Stok Menipis
Qty = 0        → Stok Habis

*/
$quantity = " ";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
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
?>
<h1>Soal 4</h1> 
<?php
$hargae  = 100000;
$qtye    = 5;
$diskon = 10;

function hargaTotal($hargae,$qtye,$diskon){
    $hargaRaw = $hargae * $qtye;
   $diskon = $hargae * $qtye * ($diskon/100);
    $hargaBayar = $hargaRaw - $diskon;
    return $hargaBayar;
}
echo hargaTotal($hargae,$qtye,$diskon);
?>