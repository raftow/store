<?php


$file_dir_name = dirname(__FILE__);

// require_once("$file_dir_name/../afw/afw.php");

class Wallet extends StoreObject
{

    public static $MY_ATABLE_ID = 14044;

    public static $COMPANY_WALLET = 1;
    public static $CUSTOMER_WALLET = 2;

    public static $DATABASE        = "";
    public static $MODULE                = "store";
    public static $TABLE            = "wallet";
    /**
     * DB_STRUCTURE is the main source of configuration for the class 
     *    it is used in all the modules and methods to know how 
     *    to handle the class attributes
     * @var array|null
     */
    public static $DB_STRUCTURE = null;

    public function __construct()
    {
        parent::__construct("wallet", "id", "store");
        StoreWalletAfwStructure::initInstance($this);
    }
    /**
     * @param mixed $id
     * @return Wallet
     */
    public static function loadById($id)
    {
        $obj = new Wallet();
        $obj->select_visibilite_horizontale();
        if ($obj->load($id)) {
            return $obj;
        } else return null;
    }



    public function getScenarioItemId($currstep)
    {

        return 0;
    }


    public static function loadByMainIndex(
        int $owner_type_enum,
        int $orgunit_id,
        int $customer_id,
        string $wallet_code,
        $create_obj_if_not_found = false
    ) {
        if (!$owner_type_enum) throw new AfwRuntimeException("loadByMainIndex : owner_type_enum is mandatory field");
        if (($owner_type_enum == 1) and !$orgunit_id) throw new AfwRuntimeException("loadByMainIndex : orgunit_id is mandatory field");
        if (($owner_type_enum == 2) and !$customer_id) throw new AfwRuntimeException("loadByMainIndex : customer_id is mandatory field");
        if (!$wallet_code) throw new AfwRuntimeException("loadByMainIndex : wallet_code is mandatory field");


        $obj = new Wallet();
        $obj->select("owner_type_enum", $owner_type_enum);
        $obj->select("orgunit_id", $orgunit_id);
        $obj->select("customer_id", $customer_id);
        $obj->select("wallet_code", $wallet_code);

        if ($obj->load()) {
            if ($create_obj_if_not_found) $obj->activate();
            return $obj;
        } elseif ($create_obj_if_not_found) {
            $obj->set("owner_type_enum", $owner_type_enum);
            $obj->set("orgunit_id", $orgunit_id);
            $obj->set("customer_id", $customer_id);
            $obj->set("wallet_code", $wallet_code);

            $obj->insertNew();
            if (!$obj->id) return null; // means beforeInsert rejected insert operation
            $obj->is_new = true;
            return $obj;
        } else return null;
    }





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
