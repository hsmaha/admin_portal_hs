<?php

namespace App\Providers;

use App\Country;
use App\Scholarship;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Resources\Json\JsonResource;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        JsonResource::withoutWrapping();

        // The one scholarship search form is included site-wide (via the
        // footer drawer), so it gets its dropdown data here, not per controller.
        View::composer('partials.scholarship-search-form', function ($view) {
            static $countries;
            $countries = $countries ?? Country::orderBy('name')->get(['id', 'name']);

            $view->with([
                'ssCountries' => $countries,
                'ssLevels' => Scholarship::PROGRAM_LEVELS,
                'ssFields' => Scholarship::FIELDS_OF_STUDY,
                'ssGradingTypes' => array_keys(Scholarship::SCORE_BANDS),
                'ssScoreBands' => Scholarship::scoreBandOptions(),
                // Flashed by ScholarshipSearchController@search, so the form is
                // prefilled with the criteria behind the results being shown.
                'ssCriteria' => session('scholarship_search', []),
            ]);
        });
    }
}
