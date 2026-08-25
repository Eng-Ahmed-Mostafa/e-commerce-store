<?php

namespace App\Interface\Http\User\Details;

use App\Models\Detail;

class DetailRepository implements DetailInterface
{
    public function getDetailsByUserId($userId)
    {
        return Detail::where('user_id', $userId)->get();
    }

    public function createDetail($data)
    {
        return Detail::create($data);
    }
}
