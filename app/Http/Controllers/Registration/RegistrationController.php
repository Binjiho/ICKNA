<?php

namespace App\Http\Controllers\Registration;

use App\Http\Controllers\Controller;
use App\Services\Registration\RegistrationServices;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    private $registrationServices;

    public function __construct()
    {
        $this->registrationServices = (new RegistrationServices());

        view()->share([
            'userConfig' => getConfig('user'),
            'registrationConfig' => getConfig('registration'),
            'main_key' => 'M4',
        ]);
    }

    public function guideline(Request $request)
    {
        view()->share([
            'sub_key' => 'S1',
        ]);
        return view('registration.guideline');
    }
    public function online(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('registration.online');
    }
    public function korean(Request $request)
    {
        view()->share([
            'sub_key' => 'S3',
        ]);
        return view('registration.korean');
    }

    public function apply(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('registration.apply', $this->registrationServices->applyService($request));
    }
    public function preview(Request $request)
    {
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('registration.preview', $this->registrationServices->previewService($request));
    }
    

    public function data(Request $request)
    {
        return $this->registrationServices->dataAction($request);
    }
}
