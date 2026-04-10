<?php

namespace App\Http\Controllers\Information;

use App\Http\Controllers\Controller;
//use App\Services\Information\InformationServices;
use Illuminate\Http\Request;

class InformationController extends Controller
{
//    private $informationServices;

    public function __construct()
    {
//        $this->informationServices = (new InformationServices());

        view()->share([
            'userConfig' => getConfig('user'),
            'main_key' => 'M7',
        ]);
    }

    public function venue(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('information.venue');
    }
    public function accom(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('information.accom');
    }
    public function seoul(Request $request)
    {
        view()->share([
            'sub_key' => 'S3',
        ]);
        return view('information.seoul');
    }
    public function useful(Request $request)
    {
        view()->share([
            'sub_key' => 'S4',
        ]);
        return view('information.useful');
    }
    public function visa(Request $request)
    {
        view()->share([
            'sub_key' => 'S5',
        ]);
        return view('information.visa');
    }
    

//    public function data(Request $request)
//    {
//        return $this->mypageServices->dataAction($request);
//    }
}
