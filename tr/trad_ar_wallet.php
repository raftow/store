<?php

class WalletArTranslator
{
	public static function initData()
	{
		$trad = [];

		$trad["wallet"]["wallet.single"] = "محفظة";
		$trad["wallet"]["wallet.new"] = "جديد(ة)";
		$trad["wallet"]["wallet"] = "محفظات";
		$trad["wallet"]["name_ar"] = "مسمى المحفظة بالعربية";
		$trad["wallet"]["name_en"] = "مسمى المحفظة بالانجليزية";
		$trad["wallet"]["owner_type_enum"] = "نوع مالك المحفظة";
		$trad["wallet"]["orgunit_id"] = "المؤسسة مالك المحفظة";
		$trad["wallet"]["customer_id"] = "العميل مالك المحفظة";
		$trad["wallet"]["wallet_code"] = "رمز المحفظة";
		$trad["wallet"]["total_credit"] = "له";
		$trad["wallet"]["total_debit"] = "عليه";

		// steps
		return $trad;
	}

	public static function getInstance()
	{
		if (false) return new WalletEnTranslator();
		return new Wallet();
	}
}
