<?php

namespace App\Http\Controllers\Admin\Registration;

use App\Http\Controllers\Controller;
use App\Services\Admin\Registration\RegistrationServices;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    private $registrationServices;

    public function __construct()
    {
        $this->registrationServices = (new RegistrationServices());

        view()->share([
            'userConfig' => config("site.user") ?? [],
            'registrationConfig' => config("site.registration") ?? [],
            'main_key' => 'M3',
        ]);
    }

    public function index(Request $request)
    {
        $view = "admin.registration.index";
        return view($view, $this->registrationServices->indexService($request));
    }

    public function upsert(Request $request)
    {
        $view = "admin.registration.upsert";
        return view($view, $this->registrationServices->upsertService($request));
    }

    public function preview(Request $request)
    {
        $view = "admin.registration.preview";
        return view($view, $this->registrationServices->upsertService($request));
    }

    public function refund(Request $request)
    {
        $view = "admin.registration.refund";
        return view($view, $this->registrationServices->upsertService($request));
    }
    public function remail(Request $request)
    {
        $view = "admin.registration.remail";
        return view($view, $this->registrationServices->remailService($request));
    }


    public function excel(Request $request)
    {
        $request->merge(['excel' => true]);
        return $this->registrationServices->indexService($request);
    }

    public function data(Request $request)
    {
        return $this->registrationServices->dataAction($request);
    }
}
