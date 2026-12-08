<?php
class WalletAccount {
    public $holder;

    function __construct($holder) {
        $this->holder = $holder;
        echo "Wallet opened for $holder <br>";
    }

    function __destruct() {
        echo "Wallet closed for $this->holder";
    }
}

$acct = new WalletAccount("Sita");
?>