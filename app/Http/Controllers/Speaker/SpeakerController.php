<?php

namespace App\Http\Controllers\Speaker;

use App\Http\Controllers\Controller;
//use App\Services\Speaker\SpeakerServices;
use Illuminate\Http\Request;

class SpeakerController extends Controller
{
//    private $informationServices;

    public function __construct()
    {
//        $this->informationServices = (new InformationServices());

        view()->share([
            'userConfig' => getConfig('user'),
            'main_key' => 'M5',
        ]);
    }

    public function speaker(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('speaker.speaker');
    }
    

//    public function data(Request $request)
//    {
//        return $this->mypageServices->dataAction($request);
//    }
}
