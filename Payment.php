<?php

    namespace Pbo\Marketplace;

    interface Paymentinterface {

    public function pay();

    }

    class Payment implements Paymentinterface {

    public function pay() {
        return "metode pembayaran";
    }
    }