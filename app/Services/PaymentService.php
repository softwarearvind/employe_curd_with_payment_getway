<?php

namespace App\Services;
use App\Models\Post;

class PaymentService
{
   public function pay()
{
    $data = Post::all();
    return $data;
}

    public function oder()
    {
        

    }
}