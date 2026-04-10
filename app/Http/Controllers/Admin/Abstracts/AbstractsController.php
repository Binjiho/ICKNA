<?php

namespace App\Http\Controllers\Admin\Abstracts;

use App\Http\Controllers\Controller;
use App\Services\Admin\Abstracts\AbstractsServices;
use Illuminate\Http\Request;

class AbstractsController extends Controller
{
    private $abstractServices;

    public function __construct()
    {
        $this->abstractServices = (new AbstractsServices());

        view()->share([
            'userConfig' => config("site.user") ?? [],
            'abstractConfig' => config("site.abstracts") ?? [],
            'main_key' => 'M2',
        ]);
    }

    public function index(Request $request)
    {
        $view = "admin.abstract.index";
        return view($view, $this->abstractServices->indexService($request));
    }

    public function upsert(Request $request)
    {
        $view = "admin.abstract.upsert";
        return view($view, $this->abstractServices->upsertService($request));
    }

    public function preview(Request $request)
    {
        $view = "admin.abstract.preview";
        return view($view, $this->abstractServices->upsertService($request));
    }

    public function remail(Request $request)
    {
        $view = "admin.abstract.remail";
        return view($view, $this->abstractServices->remailService($request));
    }




    public function excel(Request $request)
    {
        $request->merge(['excel' => true]);
        return $this->abstractServices->indexService($request);
    }

    public function word(Request $request)
    {
        $request->merge(['word' => true]);
        return $this->abstractServices->indexService($request);
    }

    public function wordPreview(Request $request)
    {
        $view = "admin.abstract.word-preview";

        // 메소드 존재 여부 확인
        if (!method_exists($this->abstractServices, 'indexService') || !view()->exists($view)) {
            return view($this->errorPage);
        }

        $request->merge(['wordPreview' => true]);
        return view($view, $this->abstractServices->indexService($request));
    }

    public function data(Request $request)
    {
        return $this->abstractServices->dataAction($request);
    }
}
