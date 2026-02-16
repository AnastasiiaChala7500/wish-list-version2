<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class WishWebController extends Controller
{
    public function index(Request $request)
    {
        $user = User::where('telegram_id', $request->query('tg_id'))->firstOrFail();
        $wishes = $user->wishes()->latest()->get();

        return view('telegram.wishes', compact('wishes'));
    }
}
