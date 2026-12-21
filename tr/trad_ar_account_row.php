<?php

class AccountRowArTranslator
{
	public static function initData()
	{
		$trad = [];

		$trad["account_row"]["accountrow.single"] = "سطر محاسبي";
		$trad["account_row"]["accountrow.new"] = "جديد(ة)";
		$trad["account_row"]["account_row"] = "السطور المحاسبية";
		$trad["account_row"]["row_title"] = "عنوان العملية";
		$trad["account_row"]["parent_row_id"] = "السطر المحاسبي الأب";
		$trad["account_row"]["parent_row_id_tooltip"] = "السطر المحاسبي الأب هو السطر الذي يؤرشف به عدة سطور محاسبية قديمة ويصير هو أبا لها وهي لا يعتد بها حيث أجملت في السطر الأب";
		$trad["account_row"]["thirdparty_row_id"] = "السطر المحاسبي عند الطرف الآخر";
		$trad["account_row"]["thirdparty_row_id_tooltip"] = "السطر المحاسبي عند الطرف الآخر هو سطر عكسي فما لهذا هو على الآخر والعكس بالعكس";
		$trad["account_row"]["archived_gdate"] = "تاريخ الأرشفة";
		$trad["account_row"]["account_wallet_id"] = "المحفظة";
		$trad["account_row"]["thirdparty_wallet_id"] = "الطرف الآخر";
		$trad["account_row"]["payment_ref"] = "الرقم المرجعي للسداد";
		$trad["account_row"]["credit"] = "له";
		$trad["account_row"]["debit"] = "عليه";
		$trad["account_row"]["row_code"] = "الرمز";
		$trad["account_row"]["row_reference"] = "مرجع العملية";




		// steps
		return $trad;
	}

	public static function getInstance()
	{
		if (false) return new AccountRowEnTranslator();
		return new AccountRow();
	}
}
