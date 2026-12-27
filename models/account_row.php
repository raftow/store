<?php


$file_dir_name = dirname(__FILE__);

// require_once("$file_dir_name/../afw/afw.php");

class AccountRow extends StoreObject
{

    public static $MY_ATABLE_ID = 14042;

    public static $DATABASE        = "";
    public static $MODULE                = "store";
    public static $TABLE            = "account_row";
    /**
     * DB_STRUCTURE is the main source of configuration for the class 
     *    it is used in all the modules and methods to know how 
     *    to handle the class attributes
     * @var array|null
     */
    public static $DB_STRUCTURE = null;

    public function __construct()
    {
        parent::__construct("account_row", "id", "store");
        StoreAccountRowAfwStructure::initInstance($this);
    }
    /**
     * @param mixed $id
     * @return AccountRow
     */
    public static function loadById($id)
    {
        $obj = new AccountRow();
        $obj->select_visibilite_horizontale();
        if ($obj->load($id)) {
            return $obj;
        } else return null;
    }

    /**
     * @return AccountRow|null
     */
    public static function createOrUpdateAccountRow(
        int $account_wallet_id,
        int $thirdparty_wallet_id,
        string $operation_gdate,
        string $row_code,
        string $row_reference,
        bool $create_obj_if_not_found = false,
        string $row_title = '',
        string $payment_ref = '',
        float $credit = 0.0,
        float $debit = 0.0,
        int $thirdparty_row_id = 0
    ) {
        if (!$account_wallet_id) throw new AfwRuntimeException("loadByMainIndex : account_wallet_id is mandatory field");
        if (!$thirdparty_wallet_id) throw new AfwRuntimeException("loadByMainIndex : thirdparty_wallet_id is mandatory field");
        if (!$operation_gdate) throw new AfwRuntimeException("loadByMainIndex : operation_gdate is mandatory field");
        if (!$row_code) throw new AfwRuntimeException("loadByMainIndex : row_code is mandatory field");
        if (!$row_reference) throw new AfwRuntimeException("loadByMainIndex : row_reference is mandatory field");

        if ($thirdparty_wallet_id == $account_wallet_id) throw new AfwRuntimeException("loadByMainIndex : account_wallet_id should be different than thirdparty_wallet_id ($account_wallet_id vs $thirdparty_wallet_id)");


        $obj = new AccountRow();
        $obj->select("account_wallet_id", $account_wallet_id);
        $obj->select("thirdparty_wallet_id", $thirdparty_wallet_id);
        $obj->select("operation_gdate", $operation_gdate);
        $obj->select("row_code", $row_code);
        $obj->select("row_reference", $row_reference);

        if ($obj->load()) {
            if ($create_obj_if_not_found) {
                $old_credit = $obj->getVal("credit");
                $old_debit = $obj->getVal("debit");
                if (($obj->isActive()) and (($old_credit != $credit) or ($old_debit != $debit))) {
                    // المفروض أن هذا لا يحصل أبدا لأنه يفسد الحسابات ويلخبطها

                    throw new AfwRuntimeException("Financial action not allowed : You are updating existing active wallet row with different data 
                          (operation_gdate=$operation_gdate row_code=$row_code row_reference=$row_reference credit=$credit != $old_credit, debit=$debit != $old_debit) : id=" . $obj->id);
                }

                $obj->set("row_title", $row_title);
                $obj->set("payment_ref", $payment_ref);
                $obj->set("credit", $credit);
                $obj->set("debit", $debit);
                $obj->set("thirdparty_row_id", $thirdparty_row_id);
                $obj->activate();
            }
            return $obj;
        } elseif ($create_obj_if_not_found) {
            $obj->set("account_wallet_id", $account_wallet_id);
            $obj->set("thirdparty_wallet_id", $thirdparty_wallet_id);
            $obj->set("operation_gdate", $operation_gdate);
            $obj->set("row_code", $row_code);
            $obj->set("row_reference", $row_reference);
            $obj->set("row_title", $row_title);
            $obj->set("payment_ref", $payment_ref);
            $obj->set("credit", $credit);
            $obj->set("debit", $debit);
            $obj->set("thirdparty_row_id", $thirdparty_row_id);
            $obj->insertNew();
            if (!$obj->id) return null; // means beforeInsert rejected insert operation
            $obj->is_new = true;
            return $obj;
        } else return null;
    }


    private function createMyThirdpartyRow()
    {
        $account_wallet_id = $this->getVal("thirdparty_wallet_id");
        $thirdparty_wallet_id = $this->getVal("account_wallet_id");
        $operation_gdate = $this->getVal("operation_gdate");
        $row_code = $this->getVal("row_code");
        $row_reference = $this->getVal("row_reference") . "-THP";
        $row_title = $this->getVal("row_title");
        $payment_ref = $this->getVal("payment_ref");
        $credit = floatval($this->getVal("debit"));
        $debit = floatval($this->getVal("credit"));
        $thirdparty_row_id = $this->id;
        return self::createOrUpdateAccountRow(
            $account_wallet_id,
            $thirdparty_wallet_id,
            $operation_gdate,
            $row_code,
            $row_reference,
            $create_obj_if_not_found = true,
            $row_title,
            $payment_ref,
            $credit,
            $debit,
            $thirdparty_row_id
        );
    }


    public function afterInsert($id, $fields_updated, $disableAfterCommitDBEvent = false)
    {
        if ($this->sureIs("active") and ($this->getVal("thirdparty_row_id") == 0)) {
            $thirdpartyRowObj = $this->createMyThirdpartyRow();
            if (!$thirdpartyRowObj) throw new AfwRuntimeException("Financial action failed, creation of Thirdparty Row failed contact your admin with ref-code AR" . $this->id);
            $this->set("thirdparty_row_id", $thirdpartyRowObj->id);
            $this->commit();
        }
    }



    public function getScenarioItemId($currstep)
    {

        return 0;
    }


    public function getDisplay($lang = "ar") {}





    protected function getOtherLinksArray($mode, $genereLog = false, $step = "all")
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        // $objme = AfwSession::getUserConnected();
        // $me = ($objme) ? $objme->id : 0;

        $otherLinksArray = $this->getOtherLinksArrayStandard($mode, $genereLog, $step);
        $my_id = $this->getId();
        $displ = $this->getDisplay($lang);



        // check errors on all steps (by default no for optimization)
        // rafik don't know why this : \//  = false;

        return $otherLinksArray;
    }

    protected function getPublicMethods()
    {

        $pbms = array();

        $color = "green";
        $title_ar = "xxxxxxxxxxxxxxxxxxxx";
        $title_en = "xxxxxxxxxxxxxxxxxxxx";
        $methodName = "mmmmmmmmmmmmmmmmmmmmmmm";
        //$pbms[AfwStringHelper::hzmEncode($methodName)] = 
        array(
            "METHOD" => $methodName,
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "LABEL_EN" => $title_en,
            "ADMIN-ONLY" => true,
            "BF-ID" => "",
            'STEP' => $this->stepOfAttribute("xxyy")
        );



        return $pbms;
    }

    public function fld_CREATION_USER_ID()
    {
        return "created_by";
    }

    public function fld_CREATION_DATE()
    {
        return "created_at";
    }

    public function fld_UPDATE_USER_ID()
    {
        return "updated_by";
    }

    public function fld_UPDATE_DATE()
    {
        return "updated_at";
    }

    public function fld_VALIDATION_USER_ID()
    {
        return "validated_by";
    }

    public function fld_VALIDATION_DATE()
    {
        return "validated_at";
    }

    public function fld_VERSION()
    {
        return "version";
    }

    public function fld_ACTIVE()
    {
        return  "active";
    }



    public function beforeMaj($id, $fields_updated)
    {
        return true;
    }

    public function afterDelete($id, $id_replace)
    {
        $thirdparty_row_id = $this->getVal("thirdparty_row_id");
        self::deleteWhere("id = $thirdparty_row_id");
    }


    public function beforeDelete($id, $id_replace)
    {
        $server_db_prefix = AfwSession::config("db_prefix", "bisat_");

        if (!$id) {
            $id = $this->getId();
            $simul = true;
        } else {
            $simul = false;
        }

        if ($id) {
            if ($id_replace == 0) {
                // FK part of me - not deletable 
                // store.account_row-السطر المحاسبي الأب	parent_row_id  غير معروفة (required field)
                // require_once "../store/account_row.php";
                $obj = new AccountRow();
                $obj->where("parent_row_id = '$id' and active='Y' ");
                $nbRecords = $obj->count();
                // check if there's no record that block the delete operation
                if ($nbRecords > 0) {
                    $this->deleteNotAllowedReason = "Used in some account rows(s) as parent account row";
                    return false;
                }
                // if there's no record that block the delete operation perform the delete of the other records linked with me and deletable
                if (!$simul) $obj->deleteWhere("parent_row_id = '$id' and active='N'");



                // FK part of me - deletable 


                // FK not part of me - replaceable 



                // MFK

            } else {
                // FK on me 


                // store.account_row-السطر المحاسبي الأب	parent_row_id  غير معروفة (required field)
                if (!$simul) {
                    // require_once "../store/account_row.php";
                    AccountRow::updateWhere(array('parent_row_id' => $id_replace), "parent_row_id='$id'");
                    // $this->execQuery("update ${server_db_prefix}store.account_row set parent_row_id='$id_replace' where parent_row_id='$id' ");

                }




                // MFK


            }
            return true;
        }
    }
}



// errors 
