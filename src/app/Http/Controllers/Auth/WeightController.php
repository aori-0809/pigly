<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\WeightLog;
use App\Models\WeightTarget;
use Illuminate\Http\Request;

class WeightController extends Controller
{
    public function index()
    {
        $weight_logs = WeightLog::all();
        $weight_targets = WeightTarget::all();
        return view('auth.admin',compact('weight_logs', 'weight_targets'));
    }

}
