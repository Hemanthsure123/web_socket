<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Events\MessageSent;

class MessageController extends Controller
{
    public function send(Request $request)
{
    $message = Message::create([
        'text' => $request->text,
        'user_id' => 1,  // For testing
    ]);

    event(new MessageSent($message));

    return redirect('/')->with('success', 'Message sent!');
}


public function index()
{
    $messages = Message::all();
    return view('welcome', ['messages' => $messages]);
}
}