<?php

namespace App\Http;

use Alexusmai\LaravelFileManager\Services\ACLService\ACLRepository;
use App\User;

class UsersACLRepository implements ACLRepository
{
    /**
     * Get user ID.
     *
     * @return mixed
     */
    public function getUserID()
    {
        $user = User::where('api_token', request()->token)->first();

        return $user->id;
    }

    /**
     * Get ACL rules list for user.
     *
     * @return array
     */
    public function getRules(): array
    {
        if ( request()->path != null && str_contains(request()->path, '/')) {
            $paths = explode('/', request()->path);
            if (isset($paths[1])) {
                $path = $paths[0];
                $pathId = $paths[1];
                session()->put('path', $path);
                session()->put('path_id', $pathId);
            }
        }else{
            $pathId = session()->get('path_id');
            $path = session()->get('path');
        }

        return [
            ['disk' => request()->disk, 'path' => $path.'/'.$pathId, 'access' => 2],
        ];
    }
}
