<?php
namespace App\Http\Controllers;
use App\Models\LoginActivity;
use Illuminate\Http\Request;

class LoginActivityController extends Controller {
    public function index() {
        $activities = LoginActivity::with('user')->latest('login_at')->paginate(50);
        return view('login-activities.index', compact('activities'));
    }
}
