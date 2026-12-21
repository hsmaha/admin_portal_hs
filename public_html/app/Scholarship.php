<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    const PROGRAM_LEVELS = ['Foundation', 'Bachelors', 'Masters', 'PhD'];

    const FIELDS_OF_STUDY = ['Engineering', 'Medical', 'Business', 'Computer Science/IT'];

    // Stored by imported rows in field_of_study to mean "open to every field"
    // (the admin form stores '' for the same thing).
    const ALL_FIELDS = 'All fields';

    // Score options on the public search, per academic criteria type.
    // Scholarships store their requirement as min_cgpa (4.0 scale), so every
    // option carries 'cgpa': the HIGHEST CGPA equivalent a student choosing it
    // can have. A scholarship matches when min_cgpa <= that value, i.e. every
    // scholarship some student in the range qualifies for is shown.
    // Percentage, ATAR and WAM (all out of 100) convert as score x 4 / 100
    // (80% = 3.2 CGPA), so 80-84% covers 3.20-3.39 and 85-89% covers 3.40-3.59.
    // Edit labels/ranges/equivalents here.
    const SCORE_BANDS = [
        'CGPA' => [
            '4.0' => ['label' => '4.00', 'cgpa' => 4.0],
            '3.9' => ['label' => '3.90 – 3.99', 'cgpa' => 3.99],
            '3.8' => ['label' => '3.80 – 3.89', 'cgpa' => 3.89],
            '3.7' => ['label' => '3.70 – 3.79', 'cgpa' => 3.79],
            '3.6' => ['label' => '3.60 – 3.69', 'cgpa' => 3.69],
            '3.5' => ['label' => '3.50 – 3.59', 'cgpa' => 3.59],
            '3.4' => ['label' => '3.40 – 3.49', 'cgpa' => 3.49],
            '3.3' => ['label' => '3.30 – 3.39', 'cgpa' => 3.39],
            '3.2' => ['label' => '3.20 – 3.29', 'cgpa' => 3.29],
            '3.1' => ['label' => '3.10 – 3.19', 'cgpa' => 3.19],
            '3.0' => ['label' => '3.00 – 3.09', 'cgpa' => 3.09],
            '2.9' => ['label' => '2.90 – 2.99', 'cgpa' => 2.99],
            '2.8' => ['label' => '2.80 – 2.89', 'cgpa' => 2.89],
            '2.7' => ['label' => '2.70 – 2.79', 'cgpa' => 2.79],
            '2.6' => ['label' => '2.60 – 2.69', 'cgpa' => 2.69],
            '2.5' => ['label' => '2.50 – 2.59', 'cgpa' => 2.59],
            '2.4' => ['label' => '2.40 – 2.49', 'cgpa' => 2.49],
            '2.3' => ['label' => '2.30 – 2.39', 'cgpa' => 2.39],
            '2.2' => ['label' => '2.20 – 2.29', 'cgpa' => 2.29],
            '2.1' => ['label' => '2.10 – 2.19', 'cgpa' => 2.19],
            '2.0' => ['label' => '2.00 – 2.09', 'cgpa' => 2.09],
            'below-2.0' => ['label' => 'Below 2.00', 'cgpa' => 1.99],
        ],
        'Percentage' => [
            '95-100' => ['label' => '95% – 100%', 'cgpa' => 4.0],
            '90-94'  => ['label' => '90% – 94%', 'cgpa' => 3.79],
            '85-89'  => ['label' => '85% – 89%', 'cgpa' => 3.59],
            '80-84'  => ['label' => '80% – 84%', 'cgpa' => 3.39],
            '75-79'  => ['label' => '75% – 79%', 'cgpa' => 3.19],
            '70-74'  => ['label' => '70% – 74%', 'cgpa' => 2.99],
            '65-69'  => ['label' => '65% – 69%', 'cgpa' => 2.79],
            '60-64'  => ['label' => '60% – 64%', 'cgpa' => 2.59],
            '50-59'  => ['label' => '50% – 59%', 'cgpa' => 2.39],
            '0-49'   => ['label' => 'Below 50%', 'cgpa' => 1.99],
        ],
        'ATAR' => [
            '95-99.95' => ['label' => '95.00 – 99.95', 'cgpa' => 4.0],
            '90-94.95' => ['label' => '90.00 – 94.95', 'cgpa' => 3.79],
            '85-89.95' => ['label' => '85.00 – 89.95', 'cgpa' => 3.59],
            '80-84.95' => ['label' => '80.00 – 84.95', 'cgpa' => 3.39],
            '75-79.95' => ['label' => '75.00 – 79.95', 'cgpa' => 3.19],
            '70-74.95' => ['label' => '70.00 – 74.95', 'cgpa' => 2.99],
            '60-69.95' => ['label' => '60.00 – 69.95', 'cgpa' => 2.79],
            '0-59.95'  => ['label' => 'Below 60.00', 'cgpa' => 2.39],
        ],
        'WAM' => [
            '95-100' => ['label' => '95 – 100', 'cgpa' => 4.0],
            '90-94'  => ['label' => '90 – 94', 'cgpa' => 3.79],
            '85-89'  => ['label' => '85 – 89', 'cgpa' => 3.59],
            '80-84'  => ['label' => '80 – 84', 'cgpa' => 3.39],
            '75-79'  => ['label' => '75 – 79', 'cgpa' => 3.19],
            '70-74'  => ['label' => '70 – 74', 'cgpa' => 2.99],
            '65-69'  => ['label' => '65 – 69', 'cgpa' => 2.79],
            '60-64'  => ['label' => '60 – 64', 'cgpa' => 2.59],
            '50-59'  => ['label' => '50 – 59', 'cgpa' => 2.39],
            '0-49'   => ['label' => 'Below 50', 'cgpa' => 1.99],
        ],
    ];

    // Eligibility types an admin can choose, with the top of each scale (used
    // by validation). A scholarship's min_cgpa holds the threshold exactly as
    // entered on its own scale: 3.25 (CGPA), 70 or 75.5 (WAM), 80 (ATAR).
    const ELIGIBILITY_MAX = ['CGPA' => 4, 'Percentage' => 100, 'ATAR' => 99.95, 'WAM' => 100];

    // The live table's key is sch_id, not id.
    protected $primaryKey = 'sch_id';

    protected $fillable = ['country_id', 'university_id', 'image', 'program_level', 'field_of_study', 'min_cgpa', 'eligibility_type',
        'scholarship_title', 'scholarship_amount', 'academic_criteria_2', 'other_criteria', 'website_link', 'scholarship_link', 'is_active'];

    protected $appends = ['eligibility'];

    // "3.25+ CGPA", "75.5+ WAM": the stored value and type, never rounded.
    public function getEligibilityAttribute()
    {
        $value = trim((string) $this->min_cgpa);

        return $value === '' ? null : $value . '+ ' . ($this->eligibility_type ?: 'CGPA');
    }

    // SQL for a scholarship's threshold as a CGPA equivalent. Used ONLY to
    // match a student's score across types in the public search; stored and
    // displayed values are never converted. Percentage/ATAR/WAM use the same
    // score x 4 / 100 rule as SCORE_BANDS (80 => 3.2).
    public static function cgpaEquivalentSql()
    {
        return "(CASE WHEN eligibility_type = 'CGPA' THEN CAST(min_cgpa AS DECIMAL(6,2))"
            . ' ELSE CAST(min_cgpa AS DECIMAL(6,2)) * 4 / 100 END)';
    }

    public static function scoreBandsFor($gradingType)
    {
        return is_string($gradingType) ? (self::SCORE_BANDS[$gradingType] ?? []) : [];
    }

    // [gradingType => [['value' => ..., 'label' => ...], ...]] for the search
    // form's score dropdown. Lists, not keyed objects, so JS keeps the order.
    public static function scoreBandOptions()
    {
        return collect(self::SCORE_BANDS)->map(function ($bands) {
            return collect($bands)->map(function ($band, $value) {
                return ['value' => $value, 'label' => $band['label']];
            })->values();
        });
    }

    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }

    public function university()
    {
        return $this->belongsTo(\App\University::class);
    }
}
