<?php

namespace App\Services\Mypage;

use App\Models\Board;
use App\Models\User;
use App\Models\AbstractApply;
use App\Models\AbstractSetting;
use App\Models\RegistrationApply;
use App\Models\RegistrationSetting;

use App\Services\AppServices;
use App\Services\CommonServices;
use App\Services\NicePay\NicePayServices;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

/**
 * Class MypageServices
 * @package App\Services
 */
class MypageServices extends AppServices
{
    public function indexService(Request $request)
    {
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        $this->data['user'] = thisUser();
        return $this->data;
    }

    public function abstractService(Request $request)
    {
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        $this->data['user'] = thisUser();
        $absSetting = AbstractSetting::orderby('sid')->first();
        $this->data['absSetting'] = $absSetting;
        // 현재 시간
        $now = now();

        // 1차 기간인지 2차 기간인지 구분
        $round = 0;
        if ($now->between($absSetting->sdate1, $absSetting->edate1)) {
            $round = 1;
        } elseif ($now->between($absSetting->sdate2, $absSetting->edate2)) {
            $round = 2;
        }
        $this->data['round'] = $round;

        $query = AbstractApply::withTrashed()->where(['user_sid'=>thisPK()])->orderByDesc('sid');
        $list = $query->paginate(20)->appends($request->query());

        $this->data['list'] = setListSeq($list);

        return $this->data;
    }

    public function registrationService(Request $request)
    {
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        $this->data['user'] = thisUser();
        $regSetting = RegistrationSetting::orderby('sid')->first();
        $this->data['regSetting'] = $regSetting;
        // 현재 시간
        $now = now();

        // 1차 기간인지 2차 기간인지 구분
        $round = 0;
        if ($now->between($regSetting->sdate1, $regSetting->edate1)) {
            $round = 1;
        } elseif ($now->between($regSetting->sdate2, $regSetting->edate2)) {
            $round = 2;
        }
        $this->data['round'] = $round;

        //사전등록 결과
        $this->data['reg'] = RegistrationApply::where(['user_sid'=>thisPK(), 'del'=>'N'])->whereNotIn('pay_status',['T'])->orderByDesc('sid')->first();

        //환불한 사전등록 왜이렇게해...
        $this->data['refund_reg'] = RegistrationApply::where(['user_sid'=>thisPK(), 'del'=>'N', 'pay_status'=>'T'])->orderByDesc('sid')->first();

        return $this->data;
    }

    public function receiptService(Request $request)
    {
        //사전등록 결과
        $this->data['reg'] = RegistrationApply::where(['user_sid'=>thisPK(), 'del'=>'N'])->orderByDesc('sid')->first();

        return $this->data;
    }
    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'user-modify':
                return $this->userUpdate($request);
            case 'abstract-delete':
                return $this->abstractDelete($request);
            case 'license-check':
                return $this->licenseCheckServices($request);
            case 'captcha-compare':
                return $this->captchaCompareServices($request);
            case 'registration-refund':
                return $this->registrationRefund($request);
            default:
                return notFoundRedirect();
        }
    }

    private function userUpdate(Request $request)
    {
        $this->transaction();
        
        try {
            $user = thisUser();
            $user->setByModifyData($request);
            $user->update();

            $this->dbCommit('사용자 - 회원정보 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => 'Personal Information is Modified.',
                'location' => $this->ajaxActionLocation('replace', route('mypage')),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function abstractDelete(Request $request)
    {
        $this->transaction();

        try {
            $abs = AbstractApply::findOrFail($request->sid);
            $abs->del='Y';
            $abs->deleted_at=date('Y-m-d H:i:s');
            $abs->update();

            $this->dbCommit('사용자 - 마이페이지 초록 삭제');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => 'Abstract is Deleted.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registrationRefund(Request $request)
    {
        $this->transaction();

        try {
            $reg = RegistrationApply::findOrFail($request->sid);

            $reg->bank_name=$request->bank_name;
            $reg->account_name=$request->account_name;
            $reg->bank_number=$request->bank_number;

            $reg->refund_reason=$request->refund_reason;
            $reg->agree='Y';

            $reg->pay_status='R';
            $reg->refund_request_at=date('Y-m-d H:i:s');
            $reg->update();

            $this->dbCommit('사용자 - 마이페이지 사전등록 환불 신청');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => 'Refund Request is Completed.',
                'location' => $this->ajaxActionLocation('replace', route('mypage.registration')),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function licenseCheckServices(Request $request)
    {
        $user = User::where(['license_number' => $request->license_number, 'del'=>'N'])->whereNotIn('sid',[thisPk()])->first();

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
}
