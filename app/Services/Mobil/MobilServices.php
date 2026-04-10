<?php

namespace App\Services\Mobil;

use Illuminate\Http\Request;
use App\Services\AppServices;
use App\Services\Inicis\CreateIdModule;
use App\Services\Inicis\HttpClient;
use App\Services\Inicis\properties;
use Illuminate\Support\Facades\Http;

class MobilServices extends AppServices
{
    public function MobilInitService(Request $request)
    {
        if($request->price_unit == 'overseas'){
            $url = 'https://test.mobilians.co.kr/MUP/api/registration'; //테스트서버
//            $url = 'https://mup.mobilians.co.kr/MUP/api/registration'; //실서버
            $service_id = 'neuro1';
        }else{
            $url = 'https://mup.mobilians.co.kr/MUP/api/registration'; //실서버
            $service_id = 'neuro';
        }
        $data = array(
            'sid' => $service_id, //가맹정코드
            'cash_code' => 'CN', //대표 결제 수단
            'product_name' => $request->product_name, //상품명
            'amount' => array( 'total' => $request->price ), //총 결제금액
            'user_id' => $request->user_id,
            'user_name' => $request->user_name,
            'trade_id' => 'ICKNA2026_'.time(), //가맹점 거래번호
            'site_url' => 'https://ickna.or.kr', //가맹점 사이트 url
            'ok_url' => url('/api/mobil/paySuccess'), //결제(인증) 결과 처리url
            'fail_url' => url('/api/mobil/payFail'),
            'call_type' => 'P', //결제창 호출 방식 (P:popup, S:self, I:iframe),
            'prdtcd' =>'fee',
        );

        $response = Http::post($url, $data);

        $responseJson = json_decode($response,true);
        return $this->returnJsonData('result', [
            'code' => $responseJson['code'],
            'message' => $responseJson['message'],
            'tid' => $responseJson['tid'],
            'pay_url' => $responseJson['pay_url'],
        ]);
    }

    public function paySuccessService(Request $request)
    {
        if( $request->code == '0000' ){
//            session()->put([
//                'code' => $request->code,
//                'tid' => $request->tid,
//                'payToken' => $request->pay_token,
//                'tradeId' => $request->trade_id,
//            ]);
            return view('common.mobil.paySuccess', [
                'code' => $request->code,
                'tid' => $request->tid,
                'payToken' => $request->pay_token,
                'tradeId' => $request->trade_id,
            ]);
        }else{
            return view('common.mobil.payFail', [
                'message' => $request->message,
                'code' => $request->code,
            ]);
//            return view('common.mobil.payFail')->with(['message'=>$request->message, 'code'=>$request->code ]);
        }

    }

    public function payFailService(Request $request)
    {
        return view('common.mobil.payFail', [
            'message' => $request->message,
            'code' => $request->code,
        ]);
//        return view('common.mobil.payFail')->with(['message'=>$request->message, 'code'=>$request->code ]);
    }

//    private function returnData($resultMap)
//    {
//        return redirect()->route('inicis.close', $resultMap);
//    }
}
