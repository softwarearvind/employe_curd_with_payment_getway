<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Auth;

class ChatController extends Controller
{
      public function index()
    {
        $messages = Message::with('user')->latest()->get();

        return view('chat', compact('messages'));
    }

    public function store(Request $request)
    {
        Message::create([
            'user_id' => Auth::id(),
            'message' => $request->message
        ]);

        return back();
    }
}
