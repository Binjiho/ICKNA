<?php

namespace App\Services\Registration;

use App\Models\User;
use App\Models\UserNeuro;

use App\Models\ExceptionDate;
use App\Models\RegistrationApply;
use App\Models\RegistrationSetting;
use App\Services\AppServices;
use App\Services\CommonServices;
use App\Services\MailRealSendServices;
use App\Services\NicePay\NicePayServices;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

/**
 * Class RegistrationServices
 * @package App\Services
 */
class RegistrationServices extends AppServices
{
    public function indexService(Request $request)
    {
        return $this->data;
    }

    public function applyService(Request $request)
    {
        $registrationConfig = config('site.registration');

        $this->data['price_unit'] = $request->price_unit;
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();

        $this->notLogined(); //로그인 체크
        $this->isAlreadyRegist($request); //이미 등록되어있는지 체크

        //국가 체크
        if ( thisAuth()->check() ) {
            if ( $request->price_unit == 'domestic' ){
                if (thisUser()->kind == 'overseas'){
                    $url = route('registration.apply', ['price_unit' => 'overseas']);
                    abort(redirect()->to($url));

//                    return errorRedirect('replace', "Please apply Overseas Registration", route('registration.apply',['price_unit'=>'overseas']));
                }
            }else{
                if (thisUser()->kind == 'domestic'){
                    $url = route('registration.apply', ['price_unit' => 'domestic']);
                    abort(redirect()->to($url));

//                    return errorRedirect('replace', "Please apply Domestic Registration", route('registration.apply',['price_unit'=>'domestic']));
                }
            }
        }

//        $this->checkCountry($request->price_unit); //국가체크
        $round = $this->checkRound(); //차수 체크

        $this->notPeriod($round); //기간체크

        if($request->sid){
            $this->data['reg'] = RegistrationApply::findOrFail($request->sid);
            $round = $this->data['reg']->round;
        }

        $this->data['round'] = $round;




        return $this->data;
    }

    public function previewService(Request $request)
    {
        $this->notLogined(); //로그인 체크
        
        $this->data['price_unit'] = $request->price_unit;
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();

        if($request->sid){
            $this->data['reg'] = RegistrationApply::findOrFail($request->sid);
            $this->data['round'] = $this->data['reg']->round;
        }

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'neuro-search':
                return $this->neuroSearchServices($request);
            case 'captcha-compare':
                return $this->captchaCompareServices($request);
            case 'registration-create':
                return $this->registrationCreate($request);
            case 'registration-modify':
                return $this->registrationModify($request);

            case 'preview-create':
                return $this->previewCreate($request);
            default:
                return notFoundRedirect();
        }
    }

    private function neuroSearchServices(Request $request)
    {
        $userExist = UserNeuro::where(['user_id'=>$request->neuro_id, 'del'=>'N'])->first();

        if($userExist){
            $isRegist = RegistrationApply::where(['neuro_id'=>$request->neuro_id, 'del'=>'N'])->whereNotIn('user_sid',[$request->user_sid])->exists();
            if($isRegist){
                return $this->returnJsonData('result', [
                    'res' => 'ALR',
                    'msg' => '이미 인증 완료 된 아이디입니다. 다시 입력해주세요.',
                ]);
            }else{
                return $this->returnJsonData('result', [
                    'res' => 'SUC',
                    'msg' => '대한신경과학회 회원 인증에 성공하였습니다.',
                ]);
            }
        }else{
            return $this->returnJsonData('result', [
                'res' => 'NOT',
                'msg' => '대한신경과학회 회원 인증에 실패하였습니다. 다시 입력해주세요.',
            ]);
        }

    }

    private function captchaCompareServices(Request $request)
    {
        if($request->captcha_input === session('captcha')){
            $this->setJsonData('log', 'suc');

            $this->setJsonData('data', [
                $this->ajaxActionData('#captcha_input', 'chk', 'Y'),
                'log' => 'suc',
            ]);

            return $this->returnJson();
        }
        $this->setJsonData('data', [
            $this->ajaxActionData('#captcha_input', 'chk', 'N'),
            'log' => 'fail',
        ]);

        return $this->returnJson();
    }

    private function registrationCreate(Request $request)
    {
        $registrationConfig = config('site.registration');

        /**
         * 가격체크 백단에서 한번 더 시도
         */
        $tmp_price = $registrationConfig['price'][$request->price_unit][$request->category][$request->round];
        if($request->tot_price != $tmp_price){
            return $this->returnJsonData('alert', [
                'case' => false,
                'msg' => 'Please Check Category Price.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        }

        $this->transaction();

        try {
            $reg = new RegistrationApply();
            $reg->setByData($request);
            $reg->save(); // created_at만 생성됨

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 사전등록 생성');

            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('registration.preview',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registrationModify(Request $request)
    {
        $registrationConfig = config('site.registration');

        /**
         * 가격체크 백단에서 한번 더 시도
         */
        $tmp_price = $registrationConfig['price'][$request->price_unit][$request->category][$request->round];
        if($request->tot_price != $tmp_price){
            return $this->returnJsonData('alert', [
                'case' => false,
                'msg' => 'Please Check Category Price.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        }

        $this->transaction();

        try {
            $reg = RegistrationApply::findOrFail($request->sid);
            $reg->setByData($request);
            $reg->update(); // created_at만 생성됨

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 사전등록 수정');

            if($reg->complete_yn == 'N'){
                return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('registration.preview',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) ));
            }else{
                return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('registration.preview',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) ));
            }

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function previewCreate(Request $request)
    {
        $registrationConfig = config('site.registration');
        
        $this->transaction();
        
        try {
            $reg = RegistrationApply::findOrFail($request->sid);

            if($reg->complete != 'Y'){
                //reg_num 생성
                if($reg->price_unit == 'domestic'){
                    $code_prefix = 'KR-';
                }else{
                    $code_prefix = 'OR-';
                }
                $maxRegnum = RegistrationApply::withTrashed()->where('complete', 'Y')
                    ->where('reg_num', 'LIKE', "{$code_prefix}%")
                    ->max(\DB::raw("CAST(SUBSTRING(reg_num, LENGTH('$code_prefix') + 1) AS UNSIGNED)"));

                $nextNumber = ($maxRegnum ?? 0) + 1;
                $reg_num = $code_prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

                // 생성된 regnum을 request에 추가
                $request->merge(['reg_num' => $reg_num]);
            }

            $reg->setByComplete($request);

            if($request->pay_method == 'C'){
                //카드결제
                $reg->tid = $request->tid; // 카드결제 결과 코드
                $reg->amt = $request->amount; // 카드결제
                $reg->pay_status = 'Y';
                $reg->payment_at = date('Y-m-d H:i:s');
            }else if($request->pay_method == 'F'){
                $reg->pay_status = 'Y';
            }

            if($reg->complete != 'Y') {

                if($reg->pay_status == 'Y'){
                    $mailData = [
                        'receiver_name' => $reg->user->first_name . ' ' . $reg->user->last_name,
                        'receiver_email' => $reg->user->user_id,
                        'body' => view("template.registration-ok", ['reg' => $reg ])->render(),
                    ];

                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-ok');

                    if ($mailResult !== 'suc') {
                        return $mailResult;
                    }
                    // END 메일 발송
                }else{
                    $mailData = [
                        'receiver_name' => $reg->user->first_name . ' ' . $reg->user->last_name,
                        'receiver_email' => $reg->user->user_id,
                        'body' => view("template.registration-create", ['reg' => $reg ])->render(),
                    ];

                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-create');

                    if ($mailResult !== 'suc') {
                        return $mailResult;
                    }
                    // END 메일 발송
                }


                $reg->complete = 'Y';
                $reg->complete_at = date('Y-m-d H:i:s');
            }

            $reg->update(); // created_at만 생성됨

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 사전등록 완료');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => "Your registration has been successfully created. Thank you.",
                'location' => $this->ajaxActionLocation('replace', route('mypage.registration') ),
            ]);

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    // 로그인 안되어있을때
    private function notLogined()
    {
        if ( thisAuth()->check() ) {
            return 'suc';
        }else{
            return errorRedirect('replace', "Login is required to access this page", route('login' , ['prev_url' => 'registration.online']));
        }
    }

    private function checkRound()
    {
        //Early 기간 중 등록비 입금 또는 카드결제가 완료되지 않은 상태에서 Early 기간이 종료되어 Regular 기간으로 전환되는 경우, 등록비가 자동으로 변경되지 않음
        //Regular 기간 시작 후 DB 변경 요청 예정입니다.
        $regSetting = RegistrationSetting::first();

        $now = \Carbon\Carbon::now();
        $sdate1 = \Carbon\Carbon::parse($regSetting->sdate1);
        $edate1 = \Carbon\Carbon::parse($regSetting->edate1);

        $sdate2 = \Carbon\Carbon::parse($regSetting->sdate2);
        $edate2 = \Carbon\Carbon::parse($regSetting->edate2);

        // 2. 시작일보다 이전인 경우
        $round = 0;
        if ($now->greaterThan($sdate1) && $now->lessThan($edate1)) {
            $round = 1;
        }
        if ($now->greaterThan($sdate2) && $now->lessThan($edate2)) {
            $round = 2;
        }


        // 예외 기간 검사
        $exception = ExceptionDate::where('reg_yn', 'Y')
            ->where('user_sid', thisPk())
            ->first();

        if ($exception) {
            $round = $exception->reg_round ?? 0;
        }

        return $round;
    }



    // 등록및 수정 기간 아닐때
    private function notPeriod($round)
    {
//        if (masterIp()) { // 개발자 패스
//            return 'suc';
//        }

        // 2. 시작일보다 이전인 경우
        if ($round < 1) {
            return errorRedirect('replace', "Online registration submission is closed. Thank you", route('registration.guideline'));
        }

        // TODO : 3차는 에러 처리
        // 현재 시간이 종료일보다 크면(지났으면) 에러 리다이렉트
        if ($round > 2) {
            return errorRedirect('replace', "Online registration submission is closed. Thank you", route('registration.guideline'));
        }

        return 'suc';
    }

    // 이미 등록되어있을때
    private function isAlreadyRegist(Request $request)
    {

        if($request->sid){
            $reg = RegistrationApply::where(['del'=>'N','user_sid'=>thisPK()])->whereNotIn('sid',[$request->sid])->whereNotIn('pay_status',['T'])->first();
        }else{
            $reg = RegistrationApply::where(['del'=>'N','user_sid'=>thisPK()])->whereNotIn('pay_status',['T'])->first();
        }

        if(!empty($reg)){
            return errorRedirect('replace', "You have already pre-registered.", route('mypage.registration'));
        }

        return 'suc';
    }


}
