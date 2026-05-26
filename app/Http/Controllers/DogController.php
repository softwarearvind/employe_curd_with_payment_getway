<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class DogController extends Controller
{
     public function index()
    {
        // API Call
        $response = Http::get('https://dog.ceo/api/breeds/image/random');

        // JSON Convert
        $data = $response->json();

        // View Send
        return view('data', compact('data'));
    }
}
