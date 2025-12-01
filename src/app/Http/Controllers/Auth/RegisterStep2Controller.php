<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterStep2Request;
use App\Models\User;
use App\Models\WeightLog;
use App\Models\WeightTarget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Contracts\RegisterResponse;

class RegisterStep2Controller extends Controller
{
    public function create()
    {
        if (!session()->has('register_step1')) {
            return redirect()->route('register.step1');
        }

        return view('auth.register2');
    }

    public function store(RegisterStep2Request $request)
    {
        $step1 = session('register_step1');

        $user = DB::transaction(function () use ($step1, $request) {
            $user = User::create([
                'name'     => $step1['name'],
                'email'    => $step1['email'],
                'password' => Hash::make($step1['password']),
            ]);

            WeightLog::create([
                'user_id' => $user->id,
                'weight'  => $request->weight,
                'date'    => today(),
            ]);

            WeightTarget::create([
                'user_id'       => $user->id,
                'target_weight' => $request->target_weight,
            ]);

            return $user;
        });

        session()->forget('register_step1');
        auth()->login($user);

        return app(RegisterResponse::class)->toResponse($request);
    }
}
