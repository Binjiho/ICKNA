<?php

namespace App\Http\Controllers\Program;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function __construct()
    {
        view()->share([
            'userConfig' => getConfig('user'),
            'main_key' => 'M2',
        ]);
    }

    public function glance(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('program.glance');
    }
    public function scientific(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('program.scientific');
    }
    public function speaker(Request $request)
    {
        view()->share([
            'sub_key' => 'S3',
        ]);
        return view('program.speaker');
    }
    public function social(Request $request)
    {
        view()->share([
            'sub_key' => 'S4',
        ]);
        return view('program.social');
    }

}
