<?php

class AccountEnTranslator{
    public static function initData()
    {
        $trad = [];

		$trad["account"]["account.single"] = "Bank account";
		$trad["account"]["account.new"] = "new";
		$trad["account"]["account"] = "Bank accounts";
		$trad["account"]["name_ar"] = "Arabic Account name";
		$trad["account"]["name_en"] = "English Account name";
		$trad["account"]["desc_ar"] = "Arabic Account description";
		$trad["account"]["desc_en"] = "English Account description";
        // steps
        return $trad;
    }

    public static function getInstance()
	{
        if(false) return new AccountArTranslator();
		return new Account();
	}
}