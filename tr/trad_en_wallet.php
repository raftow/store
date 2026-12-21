<?php

class WalletEnTranslator{
    public static function initData()
    {
        $trad = [];

		$trad["wallet"]["wallet.single"] = "wallet";
		$trad["wallet"]["wallet.new"] = "new";
		$trad["wallet"]["wallet"] = "wallets";
		$trad["wallet"]["name_ar"] = "Arabic Wallet name";
		$trad["wallet"]["name_en"] = "English Wallet name";
		$trad["wallet"]["desc_ar"] = "Arabic Wallet description";
		$trad["wallet"]["desc_en"] = "English Wallet description";
        // steps
        return $trad;
    }

    public static function getInstance()
	{
        if(false) return new WalletArTranslator();
		return new Wallet();
	}
}