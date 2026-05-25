<?php

namespace App\Traits;
use App\Models\Post;
trait CommonTrait
{
    public function message()
    {
        return "Laravel Trait Working";
    }

    public function paymentst()
    {
        return "Payment done with laravel";
    }

    public function viewpage()
    {
       $data = Post::all();
       return view('posts', compact('data'));
    }

}