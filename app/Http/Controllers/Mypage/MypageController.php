<?php

namespace App\Http\Controllers\Mypage;

use App\Http\Controllers\Controller;
use App\Services\Mypage\MypageServices;
use Illuminate\Http\Request;

class MypageController extends Controller
{
    private $mypageServices;

    public function __construct()
    {
        $this->mypageServices = (new MypageServices());

        view()->share([
            'userConfig' => getConfig('user'),
            'registrationConfig' => getConfig('registration'),
            'main_key' => 'MYPAGE',
        ]);
    }

    public function index(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('mypage.index', $this->mypageServices->indexService($request));
    }

    public function personal(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('mypage.personal', $this->mypageServices->indexService($request));
    }

    public function modify(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('mypage.modify', $this->mypageServices->indexService($request));
    }

    public function registration(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('mypage.registration', $this->mypageServices->registrationService($request));
    }
    public function refund(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('mypage.refund', $this->mypageServices->receiptService($request));
    }
    public function receipt(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('mypage.receipt', $this->mypageServices->receiptService($request));
    }
    //

    public function abstract(Request $request)
    {
        view()->share([
            'sub_key' => 'S3',
        ]);
        return view('mypage.abstract', $this->mypageServices->abstractService($request));
    }


    public function data(Request $request)
    {
        return $this->mypageServices->dataAction($request);
    }
}
