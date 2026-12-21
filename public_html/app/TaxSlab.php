<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TaxSlab extends Model
{
    protected $fillable = ['min_income', 'max_income', 'fixed_tax', 'rate'];

    protected $casts = [
        'min_income' => 'float',
        'max_income' => 'float',
        'fixed_tax' => 'float',
        'rate' => 'float',
    ];

    /**
     * Annual tax and slab rate for an annual taxable income.
     *
     * @return array{tax: float, rate: float}
     */
    public static function calculate($annualIncome, $slabs = null)
    {
        $slabs = $slabs ?: static::orderBy('min_income')->get();
        $income = (float) $annualIncome;

        foreach ($slabs as $slab) {
            if ($income > $slab->min_income && ($slab->max_income === null || $income <= $slab->max_income)) {
                return [
                    'tax' => round($slab->fixed_tax + ($income - $slab->min_income) * $slab->rate / 100),
                    'rate' => $slab->rate,
                ];
            }
        }

        return ['tax' => 0.0, 'rate' => 0.0];
    }
}
