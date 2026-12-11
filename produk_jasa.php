<?php

require_once('./Jasa.php');
require_once('/VirtualAccount.php');
require_once('/qriss.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\qriss;


// object
$produk = new Jasa ();

$produk -> setKode('P0001')
        -> setNama('Laptop')
        -> setHarga(10000000)
        -> setStok(5);

//hasil
echo "Produk: ".$produk->getNama();
echo "<br/>";

echo "Harga: ".$produk->getHarga();
echo "<br/>";

echo "Stok: ".$produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak()."%";
echo "<br/>";

echo "Total harga setelah pajak: Rp.".$produk->total();
echo "<br/>";

echo "metode Pembayaran: ".$produk->payment(new qriss());
echo "<br>/>";
echo "Metode pembayaran: ".$produk->payment(new VirtualAccount());