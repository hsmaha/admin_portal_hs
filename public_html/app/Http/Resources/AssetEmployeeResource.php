<?php

namespace App\Http\Resources;

use App\Branch;
use Illuminate\Http\Resources\Json\JsonResource;

class AssetEmployeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $user = $this->user;
        $branch = $user && $user->branch_id ? Branch::find($user->branch_id) : null;

        return [
            'id' => $this->emp_id,
            'emp_id' => $this->emp_id,
            'name' => trim($this->first_name.' '.$this->last_name),
            'email' => $this->email,
            'designation' => $this->designation,
            'department' => optional($user)->department,
            'branch' => optional($branch)->title,
        ];
    }
}
