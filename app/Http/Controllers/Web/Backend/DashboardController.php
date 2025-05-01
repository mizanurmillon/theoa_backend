<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\CelebrityVoice;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index() {

        $total_users = User::where('role', '!=', 'admin')->count();
        $free_voices = CelebrityVoice::where('type', 'free')->count();
        $premium_voices = CelebrityVoice::where('type', 'premium')->count();
        
        return view('backend.layouts.index', compact('total_users', 'free_voices', 'premium_voices'));
    }
}
