<?php


$file_dir_name = dirname(__FILE__);

// require_once("$file_dir_name/../afw/afw.php");

class Account extends StoreObject
{

    public static $MY_ATABLE_ID = 14045;

    public static $DATABASE        = "";
    public static $MODULE                = "store";
    public static $TABLE            = "account";
    /**
     * DB_STRUCTURE is the main source of configuration for the class 
     *    it is used in all the modules and methods to know how 
     *    to handle the class attributes
     * @var array|null
     */
    public static $DB_STRUCTURE = null;

    public function __construct()
    {
        parent::__construct("account", "id", "store");
        StoreAccountAfwStructure::initInstance($this);
    }
    /**
     * @param mixed $id
     * @return Account
     */
    public static function loadById($id)
    {
        $obj = new Account();
        $obj->select_visibilite_horizontale();
        if ($obj->load($id)) {
            return $obj;
        } else return null;
    }



    public function getScenarioItemId($currstep)
    {

        return 0;
    }

    public static function loadByMainIndex(int $bank_enum, string $account_number, $create_obj_if_not_found = false)
    {
        if (!$bank_enum) throw new AfwRuntimeException("loadByMainIndex : bank_enum is mandatory field");
        if (!$account_number) throw new AfwRuntimeException("loadByMainIndex : account_number is mandatory field");


        $obj = new Account();
        $obj->select("bank_enum", $bank_enum);
        $obj->select("account_number", $account_number);

        if ($obj->load()) {
            if ($create_obj_if_not_found) $obj->activate();
            return $obj;
        } elseif ($create_obj_if_not_found) {
            $obj->set("bank_enum", $bank_enum);
            $obj->set("account_number", $account_number);

            $obj->insertNew();
            if (!$obj->id) return null; // means beforeInsert rejected insert operation
            $obj->is_new = true;
            return $obj;
        } else return null;
    }

    public static function loadByOrgunitId(int $orgunit_id)
    {
        if (!$orgunit_id) throw new AfwRuntimeException("loadByMainIndex : orgunit_id is mandatory field");


        $obj = new Mstore();
        $obj->select("orgunit_id", $orgunit_id);

        if ($obj->load()) {
            return $obj;
        } else return null;
    }


    public function updateOrgunit($lang = "ar", $commit = true)
    {
        $hrm_code = 'B' . $this->getVal("bank_enum") . '-' . $this->getVal("account_number");
        if (!$hrm_code) return ["please define sale point code before and if the organization is already in HRM system use the same hrm-code to avoid create a duplicated orgunit"];

        $parent_orgunit_id = 0;
        // $UnitManager = self::loadUnitManager();
        $id_sh_org = 1;
        $id_sh_type = OrgunitType::$ORGUNIT_TYPE_BANK_ACCOUNT;

        $id_domain = Domain::$DOMAIN_CRM;

        $titre_short_ar = $titre_ar = $this->getVal("name_ar") . " " . $this->decode("bank_enum", '', false, 'ar');
        $titre_short_en = $titre_en = $this->getVal("name_en") . " " . $this->decode("bank_enum", '', false, 'en');
        $orgunitObj = Orgunit::findOrgunit(
            $id_sh_type,
            $id_sh_org,
            $hrm_code,
            $titre_short_ar,
            $titre_ar,
            $titre_short_en,
            $titre_en,
            $id_domain,
            $hrm_crm = "crm",
            $create_obj_if_not_found = false
        );
        if (!$orgunitObj) {
            $orgunitObj = Orgunit::findOrgunit(
                $id_sh_type,
                $id_sh_org,
                $hrm_code,
                $titre_short_ar,
                $titre_ar,
                $titre_short_en,
                $titre_en,
                $id_domain,
                $hrm_crm = "hrm",
                $create_obj_if_not_found = true
            );
        }

        $orgunitObj->set("gender_id", 1);
        $orgunitObj->set("id_sh_parent", $parent_orgunit_id);
        // $orgunitObj->set("addresse", $this->getVal("adress")); 
        // $city_id = $this->getVal("city_id");
        // if ($city_id > 0) $city_name = $this->get("city_id")->getDisplay($lang);
        // else $city_name = "";
        // $orgunitObj->set("city_name", $city_name);
        // $orgunitObj->set("cp", $this->getVal("postal_code"));
        // $orgunitObj->set("quarter", $this->getVal("quarter"));
        $orgunitObj->commit();
        $this->set("orgunit_id", $orgunitObj->getId());
        if ($commit) $this->commit();
    }


    public function getDisplay($lang = "ar")
    {
        return $this->id . "-" . $this->getVal("name_$lang") . " - " . $this->decode("bank_enum", '', false, $lang);
    }



    /*        public static function list_of_bank_enum() { 
            $list_of_items = array(); 
            $list_of_items[1] = "";  //     code : ... not defined ... 
           return  $list_of_items;
        } 


*/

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
        $title_ar = "احداث/تحديث عنصر الموارد البشرية";
        $methodName = "updateOrgunit";
        $pbms[AfwStringHelper::hzmEncode($methodName)] = array("METHOD" => $methodName, "COLOR" => $color, "LABEL_AR" => $title_ar, "PUBLIC" => true, "BF-ID" => "", 'STEP' => 1);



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
        $this->updateOrgunit('ar', false);
        return true;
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


                // FK part of me - deletable 


                // FK not part of me - replaceable 



                // MFK

            } else {
                // FK on me 


                // MFK


            }
            return true;
        }
    }
}



// errors 
