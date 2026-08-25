<?php

namespace App\Interface\Http\User\Details;



interface DetailInterface
{
    public function getDetailsByUserId($userId);
    public function createDetail($data);
}
