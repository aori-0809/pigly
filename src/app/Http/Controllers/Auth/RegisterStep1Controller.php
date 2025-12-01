<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterStep1Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RegisterStep1Controller extends Controller
{
    public function create()
    {
        return view('auth.register1');
    }

    public function store(RegisterStep1Request $request)
    {
        session()->put('register_step1',$request->validated());
        return redirect()->route('register.step2');
    }
}
