<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use Pbo\Marketplace\produk;
use Pbo\Marketplace\Payment;

class Jasa {
    use produk;
    
    public function payment(Payment $payment){
        
        return $payment->pay();
    }
}