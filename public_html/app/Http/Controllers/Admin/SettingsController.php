<?php

namespace App\Http\Controllers\Admin;

use App\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function fetch(Request $request)
    {
         return array_pluck(Setting::get()->toArray(), 'value', 'key');
    }

    public function update(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            Setting::firstWhere('key', $key)->update([
                'value' => $value,
            ]);
        }
        return response()->json(['status' => true, 'message' => 'Settings sucessfuly updated']);
    }

    public function fetchKeysSettings(Request $request){

        return Setting::whereIn('key', $request->all()['keys'])->pluck('value', 'key')->toArray();
    }
}
