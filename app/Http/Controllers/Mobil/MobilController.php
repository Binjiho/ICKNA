<?php

namespace App\Http\Controllers\Mobil;

use App\Http\Controllers\Controller;
use App\Services\Mobil\MobilServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MobilController extends Controller
{
    private $MobilServices;

    public function __construct(Request $request)
    {
        $this->MobilServices = (new MobilServices());
    }

    public function MobilInit(Request $request)
    {
        return $this->MobilServices->MobilInitService($request);
    }

    public function paySuccess(Request $request)
    {
        return $this->MobilServices->paySuccessService($request);
    }
    public function payFail(Request $request)
    {
        return $this->MobilServices->payFailService($request);
    }

}
