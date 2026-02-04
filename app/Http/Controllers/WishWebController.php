<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class WishWebController extends Controller
{
    public function index(Request $request)
    {
        // Для тесту передамо telegram_id в запиті
        $user = User::where('telegram_id', $request->query('tg_id'))->firstOrFail();
        $wishes = $user->wishes()->latest()->get();

        return view('telegram.wishes', compact('wishes'));
    }
}
