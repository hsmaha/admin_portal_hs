<?php

namespace App\Helpers;

class BranchMapper
{
    const KARACHI_PROVINCE_ID = 3;
    const KARACHI_DEFAULT_BRANCH_ID = 3; // DHA - used when no branch was collected (locked Karachi forms)
    const HYDERABAD_PROVINCE_ID = 10;

    protected static $branchByProvinceId = [
        1 => 1,  // Islamabad / Rawalpindi
        2 => 2,  // Lahore
        6 => 2,  // Faisalabad
        7 => 2,  // Gujranwala
        9 => 2,  // Sialkot
    ];

    protected static $branchByCityName = [
        'islamabad' => 1,
        'rawalpindi' => 1,
        'lahore' => 2,
        'faisalabad' => 2,
        'gujranwala' => 2,
        'sialkot' => 2,
    ];

    public static function resolve($province, $branchId = null)
    {
        if (is_numeric($province)) {
            $provinceId = (int) $province;

            if ($provinceId === self::KARACHI_PROVINCE_ID) {
                return in_array((int) $branchId, [3, 4], true) ? (int) $branchId : self::KARACHI_DEFAULT_BRANCH_ID;
            }

            if ($provinceId === self::HYDERABAD_PROVINCE_ID) {
                return self::nextHyderabadBranchId();
            }

            return self::$branchByProvinceId[$provinceId] ?? null;
        }

        $city = strtolower(trim((string) $province));

        if ($city === 'karachi') {
            return in_array((int) $branchId, [3, 4], true) ? (int) $branchId : self::KARACHI_DEFAULT_BRANCH_ID;
        }

        if ($city === 'hyderabad') {
            return self::nextHyderabadBranchId();
        }

        return self::$branchByCityName[$city] ?? null;
    }

    // Hyderabad has no dedicated branch, so leads are alternated between the
    // Karachi DHA(3) and Gulshan(4) branches based on the last Hyderabad enquiry.
    protected static function nextHyderabadBranchId()
    {
        $lastBranchId = \App\Enquiry::where('province_id', self::HYDERABAD_PROVINCE_ID)
            ->latest('id')
            ->value('branch_id');

        return ((int) $lastBranchId === 3) ? 4 : 3;
    }
}
