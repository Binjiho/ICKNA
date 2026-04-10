<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Models\Country;
use App\Services\AppServices;
use App\Services\CommonServices;
use App\Services\MailRealSendServices;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

/**
 * Class AuthServices
 * @package App\Services
 */
class AuthServices extends AppServices
{
    public function signupAction(Request $request)
    {
        switch ($request->step) {
            case 'step1':
                $next_step = 'step2';
                break;

            case 'step2':
                $next_step = 'step3';
                break;

            case 'step3':
//                if (!$this->userCreateServices($request)) {
//                    return errorRedirect('back', 'db');
//                }
                break;

            default:
                break;
        }
        $this->data['next_step'] = $next_step ?? null;
        $this->data['step'] = $request->step ?? 'step1';

        $this->data['kind'] = $request->kind ?? 'overseas';

        $this->data['captcha'] = (new CommonServices())->captchaMakeService();

        if(!empty($request->sid)){
            $this->data['user'] = User::findOrFail($request->sid);
        }
        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'register-step1':
                return $this->step1Service($request);
            case 'register-step2':
                return $this->step2Service($request);

            case 'uid-check':
                return $this->uidCheckServices($request);
            case 'license-check':
                return $this->licenseCheckServices($request);
            case 'captcha-compare':
                return $this->captchaCompareServices($request);

            case 'forget-uid':
                return $this->forgetUid($request);
            case 'forget-password':
                return $this->forgetPassword($request);

            default:
                return notFoundRedirect();
        }
    }

    private function step1Service(Request $request)
    {
        return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('auth.signup',['step'=>'step2', 'kind'=>$request->kind]) ));
    }

    private function step2Service(Request $request)
    {
        $this->transaction();

        try {
            $user = new User();
            $user->setByData($request);
            $user->save();

            $code_prifix = $user->kind == 'domestic' ? 'K':'O';
            $max_count = User::where(['kind'=>$user->kind])->count();
            $reg_num = $code_prifix.'-'.str_pad($max_count, 4, '0', STR_PAD_LEFT);

            // 생성된 regnum을 request에 추가
            $user->reg_num = $reg_num;
            $user->update();

            // 회원가입 메일 발송
            $template = "mail-signup-kr";
            if($request->kind == 'overseas'){
                $template = "mail-signup-en";
            }

            $mailData = [
                'receiver_name' => $user->first_name.' '.$user->last_name,
                'receiver_email' => $user->user_id,
                'body' => view("template.".$template, ['user' => $user, 'userConfig'=>config('site.user')])->render(),
            ];

            $mailResult = (new MailRealSendServices())->mailSendService($mailData, "sign-up");

            if ($mailResult !== 'suc') {
                return $mailResult;
            }
            // END 회원가입 메일 발송

            $this->dbCommit('사용자 - 회원가입 완료');

            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('auth.signup',['step'=>'step3', 'sid'=>$user->sid, 'kind'=>$request->kind]) ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function uidCheckServices(Request $request)
    {
        $user = User::where(['user_id' => $request->user_id, 'del'=>'N'])->first();

        if (empty($user)) {
            $this->setJsonData('data', [
                $this->ajaxActionData('#user_id', 'chk', 'Y'),
            ]);

            return $this->returnJsonData('alert', [
                'msg' => 'Available to use',
            ]);
        } else {
            $this->setJsonData('focus', '#user_id');

            return $this->returnJsonData('alert', [
                'msg' => 'This ID is used. Please type in a new ID',
            ]);
        }
    }

    private function licenseCheckServices(Request $request)
    {
        $user = User::where(['license_number' => $request->license_number, 'del'=>'N'])->first();

        if (empty($user)) {
            $this->setJsonData('data', [
                $this->ajaxActionData('#license_number', 'chk', 'Y'),
            ]);

            return $this->returnJsonData('alert', [
                'msg' => 'Available to use',
            ]);
        } else {
            $this->setJsonData('focus', '#license_number');

            return $this->returnJsonData('alert', [
                'msg' => 'This LicenseNumber is used. Please type in a new LicenseNumber',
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


    private function forgetUid(Request $request)
    {
        if($request->kind == 'domestic'){
            $inputLastFour = preg_replace('/[^0-9]/', '', $request->mobile);

            $user = User::where('name_kr', $request->name_kr)
                ->where('del', 'N')
                ->whereRaw("RIGHT(mobile, 4) = ?", [$inputLastFour]) // mobile 컬럼의 오른쪽에서 4글자만 가져와서 비교
                ->first();
        }else{
            $user = User::where(['country' => $request->country,'first_name' => $request->first_name,'last_name' => $request->last_name, 'del'=>'N'])->first();
        }


        if(!empty($user)){
            $this->setJsonData('addCss', [
                $this->ajaxActionCss('.result-conbox', 'display', 'block'),
            ]);

            $html = "Your ID (E-Mail) : <span class=\"text-blue\">".$user->user_id."</span> ";

            return $this->returnJsonData('html', [
                $this->ajaxActionHtml('#result_text', $html),
            ]);
        }else{
            return $this->returnJsonData('alert', [
                'msg' => 'The Information you entered is incorrect. Please try again',
            ]);
        }
    }

    private function forgetPassword(Request $request)
    {
        $user = User::where(['user_id'=>$request->user_id, 'del'=>'N'])->first();

        if (empty($user)) {

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => 'The ID(E-mail) you entered is incorrect. Please try again',
                'location' => $this->ajaxActionLocation('reload'),
            ]);

        } else {

            $this->transaction();

            try {
                $tempPassword = $this->tempPassword();

                $user->password = Hash::make($tempPassword);
                $user->imsi_password = 'Y';
                $user->password_at = date('Y-m-d H:i:s');
                $user->update();
                
                $user->tempPassword = $tempPassword;

                // 임시비밀번호 메일 발송
                $mailData = [
                    'receiver_name' => $user->first_name.' '.$user->last_name,
                    'receiver_email' => $user->user_id,
                    'body' => view("template.forget-password", ['user' => $user, 'tempPassword'=>$tempPassword])->render(),
                ];

                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'forget-password');

                if ($mailResult != 'suc') {
                    return $mailResult;
                }

                $this->dbCommit('사용자 - 임시비밀번호 변경');


                return $this->returnJsonData('alert', [
                    'case' => true,
                    'msg' => 'Your Password has been sent to '.$user->user_id,
                    'location' => $this->ajaxActionLocation('reload'),
                ]);

            } catch (\Exception $e) {
                return $this->dbRollback($e);
            }
        }
    }

    private function tempPassword()
    {
        $feed1 = "0123456789";
        $feed2 = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $tempPassword = '';

        for ($i = 0; $i < 3; $i++) {
            $tempPassword .= substr($feed1, rand(0, strlen($feed1) - 1), 1);
        }

        for ($i = 0; $i < 3; $i++) {
            $tempPassword .= substr($feed2, rand(0, strlen($feed2) - 1), 1);
        }

        return str_shuffle($tempPassword);
    }
}
