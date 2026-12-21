<?php

namespace App\Http\Controllers\Admin;

use App\User;
use App\Enquiry;
use App\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use ProtoneMedia\LaravelCrossEloquentSearch\Search;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $search = Search::add(User::class, [
                    'name', 'sur_name', 'father_name', 'email', 'personal_email', 'about',
                ])
                ->add(Enquiry::with('user:id,name'), [
                    'id', 'first_name', 'last_name', 'email', 'mobile_number', 'program','program_study','pathway','address',
                ])
                ->add(Application::with('enquiry:id,first_name,last_name'), [
                    'id', 'external_uni_id', 'enquiry_id', 'university_id', 'program',
                ])
                ->includeModelType('model_type')
                ->get($request->search_query);


        $grouped = $search->mapToGroups(function ($item, $key) {
            return [$item['model_type'] => $item];
        });

        return $grouped;
    }
}
