<?php

namespace App\Services;

use App\Asset;
use Illuminate\Support\Facades\DB;

class AssetCodeGenerator
{
    public function generate(): string
    {
        return DB::transaction(function () {
            DB::table('assets')->lockForUpdate()->count();

            $max = Asset::withTrashed()
                ->selectRaw("MAX(CAST(SUBSTRING_INDEX(asset_code, '-', -1) AS UNSIGNED)) as max_seq")
                ->value('max_seq');

            $next = ((int) $max) + 1;

            return 'AST-'.str_pad($next, 6, '0', STR_PAD_LEFT);
        });
    }
}
