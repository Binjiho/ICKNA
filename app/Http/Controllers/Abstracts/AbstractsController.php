<?php

namespace App\Http\Controllers\Abstracts;

use App\Http\Controllers\Controller;
use App\Services\Abstracts\AbstractsServices;
use Illuminate\Http\Request;

class AbstractsController extends Controller
{
    private $abstractsServices;

    public function __construct()
    {
        $this->abstractsServices = new AbstractsServices();

        view()->share([
            'userConfig' => getConfig('user'),
            'abstractConfig' => getConfig('abstracts'),
            'main_key' => 'M3',
        ]);
    }

    public function guideline(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('abstract.guideline');
    }
    public function submission(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('abstract.submission');
    }
    public function presentation(Request $request)
    {
        view()->share([
            'sub_key' => 'S3',
        ]);
        return view('abstract.presentation');
    }
    public function awards(Request $request)
    {
        view()->share([
            'sub_key' => 'S4',
        ]);
        return view('abstract.awards');
    }

    public function regist(Request $request)
    {
        view()->share([
            'sub_menu' => 'S1',
        ]);
        return view('abstract.regist' ,$this->abstractsServices->registService($request) );
    }
    public function modify(Request $request)
    {
        view()->share([
            'sub_menu' => 'S1',
        ]);
        return view('abstract.modify' ,$this->abstractsServices->registService($request) );
    }
    public function preview(Request $request)
    {
        view()->share([
            'sub_menu' => 'S1',
        ]);
        return view('abstract.preview' ,$this->abstractsServices->previewService($request) );
    }
    public function preview_pop(Request $request)
    {
        view()->share([
            'sub_menu' => 'S1',
        ]);
        return view('abstract.preview_pop' ,$this->abstractsServices->previewService($request) );
    }


    public function data(Request $request)
    {
        return $this->abstractsServices->dataAction($request);
    }
}
