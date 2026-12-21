<?php

class AccountRowEnTranslator{
    public static function initData()
    {
        $trad = [];

		$trad["account_row"]["accountrow.single"] = "account row";
		$trad["account_row"]["accountrow.new"] = "new";
		$trad["account_row"]["account_row"] = "account rows";
		$trad["account_row"]["row_title"] = "operation title";
		$trad["account_row"]["parent_row_id"] = "parent account row";
		$trad["account_row"]["archived_gdate"] = "archived date";
		$trad["account_row"]["mstore_id"] = "Point of Sale";
		$trad["account_row"]["crm_customer_id"] = "Account customer";
		$trad["account_row"]["payment_ref"] = "Reference number";
		$trad["account_row"]["amount"] = "Amount";
        // steps
        return $trad;
    }

    public static function getInstance()
	{
        if(false) return new AccountRowArTranslator();
		return new AccountRow();
	}
}