<?php

class AccountArTranslator
{
	public static function initData()
	{
		$trad = [];

		$trad["account"]["account.single"] = "حساب بنكي";
		$trad["account"]["account.new"] = "جديد";
		$trad["account"]["account"] = "الحسابات البنكية";
		$trad["account"]["bank_enum"] = "اسم البنك";
		$trad["account"]["account_number"] = "رقم الحساب";
		$trad["account"]["name_ar"] = "مسمى الحساب بالعربية";
		$trad["account"]["name_en"] = "مسمى  الحساب بالانجليزية";
		$trad["account"]["desc_ar"] = "وصف  بالعربية";
		$trad["account"]["desc_en"] = "وصف  بالانجليزية";
		// steps
		$trad["account"]["step1"] = "معلومات عامة";
		$trad["account"]["step2"] = "معلومات متقدمة";
		return $trad;
	}

	public static function getInstance()
	{
		if (false) return new AccountEnTranslator();
		return new Account();
	}
}
