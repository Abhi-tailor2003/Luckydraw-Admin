<?php
/**
 * Gift Name Mapping Utility
 * Handles conversion between short gift names (database) and full gift names (display)
 */

class GiftNameMapper {
    private static $shortToFull = [
    "Cashreward_200000" => "Cashback Reward Rs 2,00,000/-",
    "Cashreward_150000" => "Cashback Reward Rs 1,50,000/-",
    "Cashreward_100000" => "Cashback Reward Rs 1,00,000/-",
    "Cashreward_51000"  => "Cashback Reward Rs 51,000/-",
    "Cashreward_31000"  => "Cashback Reward Rs 31,000/-",
    "Cashreward_21000"  => "Cashback Reward Rs 21,000/-",
    "Cashback_9999"      => "CashBack Rs 9999/-",
    "Cashback_5100"      => "CashBack Rs 5100/-",
    "Cashback_3100"      => "CashBack Rs 3100/-",
    "Cashback_2100"      => "CashBack Rs 2100/-",
    "Cashback_1100"      => "CashBack Rs 1100/-",
    "Cashback_500"       => "CashBack Rs 500/-",
    "Cashback_250"       => "CashBack Rs 250/-",
    "Cashback_100"       => "CashBack Rs 100/-",
    "International_Trip" => "International Trip",
    "Domestic_Trip"      => "Domestic Trip",
    "Macbook"            => "Macbook",
    "LED_TV"             => "43 inch LED TV",
    "Refrigerator"       => "Refrigerator",
    "Washing_Machine"    => "Washing Machine",
    "Microwave"          => "Microwave Oven",
    "Airfryer"           => "Airfryer",
    "Toster"             => "Toaster",
    "Steam_Iron"         => "Steam Iron",
    "TWS_FOC"            => "TWS 3e Free",
    "TWS_50"             => "TWS 3e @50% Discount",
    "X200FE_FOC"         => "X200 FE Free",
    "V60e_FOC"           => "V60e Free",
    "V50e_FOC"           => "V50e Free",
    "V60_FOC"            => "V60 Free",
    "Y400_FOC"           => "Y400(8+128) Free",
    "Y31_FOC"            => "Y31(4+128) Free",
    "Y31Pro_FOC"         => "Y31 Pro(8+128) Free",
    "Voucher_9999"       => "Amazon Voucher Rs 9999/-",
    "Voucher_5100"       => "Amazon Voucher Rs 5100/-",
    "Voucher_3100"       => "Amazon Voucher Rs 3100/-",
    "Voucher_2100"       => "Amazon Voucher Rs 2100/-",
    "Voucher_1100"       => "Amazon Voucher Rs 1100/-",
    "Voucher_500"        => "Amazon Voucher Rs 500/-",
    "Voucher_250"        => "Amazon Voucher Rs 250/-",
    "Voucher_100"        => "Amazon Voucher Rs 100/-",
    "Vshield_100"        => "V-Shield  CDP Free",
    "Vshield_50"         => "V-Shield  CDP @50% Discount",
    "Vshield_30"         => "V-Shield  CDP @30% Discount",
    "Tea_set"            => "Premium Tea Set",
    "Tableware"          => "Premium Tableware",
    "Neck_Pillow"        => "Neck Pillow",
    "Charger"            => "3 in 1 Charger Pin",
    "Speaker"            => "Bluetooth Small Speaker",
    "3in1_Lamp"          => "3 in 1 Table Lamp",
    "Coffee_Mug"         => "Coffee Mug",
    "LED_Speaker"        => "Bluetooth LED Speaker",
    "Lunch_Box"          => "Lunch Box",
    "Kettle"             => "Insulated kettle",
    "Back_Pack_vivo"     => "BackPack (Stylish Waterproof) Vivo Blue",
    "Opple_Lamp"         => "Opple Table Lamp",
    "Trolley_Bag"        => "Kamiliant Trourister Trolley Bag",
    "Kamiliant_Backpack" => "Kamiliant Backpack Grey",
    "x200FE_Cover"       => "X200 FE Back Cover"
];

    private static $fullToShort = [];

    /**
     * Initialize the reverse mapping (full to short)
     */
    private static function initReverseMapping() {
        if (empty(self::$fullToShort)) {
            self::$fullToShort = array_flip(self::$shortToFull);
        }
    }

    /**
     * Convert short gift name to full display name
     * @param string $shortName
     * @return string
     */
    public static function getFullName($shortName) {
        return isset(self::$shortToFull[$shortName]) ? self::$shortToFull[$shortName] : $shortName;
    }

    /**
     * Convert full gift name to short database name
     * @param string $fullName
     * @return string
     */
    public static function getShortName($fullName) {
        self::initReverseMapping();
        return isset(self::$fullToShort[$fullName]) ? self::$fullToShort[$fullName] : $fullName;
    }

    /**
     * Get all short names (database keys)
     * @return array
     */
    public static function getAllShortNames() {
        return array_keys(self::$shortToFull);
    }

    /**
     * Get all full names (display values)
     * @return array
     */
    public static function getAllFullNames() {
        return array_values(self::$shortToFull);
    }

    /**
     * Check if a gift name exists in the mapping
     * @param string $giftName
     * @return bool
     */
    public static function exists($giftName) {
        return isset(self::$shortToFull[$giftName]) || in_array($giftName, self::$shortToFull);
    }

    /**
     * Normalize gift name for database lookup
     * @param string $giftName
     * @return string
     */
    public static function normalizeForLookup($giftName) {
        // First try direct lookup
        if (isset(self::$shortToFull[$giftName])) {
            return $giftName;
        }

        // Try reverse lookup
        self::initReverseMapping();
        if (isset(self::$fullToShort[$giftName])) {
            return self::$fullToShort[$giftName];
        }

        // Return original if not found
        return $giftName;
    }
}
?>
