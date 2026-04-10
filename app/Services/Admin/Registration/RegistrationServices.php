<?php

namespace App\Services\Admin\Registration;

use App\Models\RegistrationSetting;
use App\Models\RegistrationApply;

use App\Exports\RegistrationExcel;
use App\Exports\RegistrationRefundExcel;
use App\Models\Affiliations;
use App\Models\Authors;

use App\Services\MailRealSendServices;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;
use ZipArchive;
use Illuminate\Support\Facades\DB;


/**
 * Class RegistrationServices
 * @package App\Services
 */
class RegistrationServices extends AppServices
{
    private $registrationConfig;
    private $userConfig;
    private $webRegistrationServices;

    public function __construct()
    {
        $this->registrationConfig = config("site.registration");
        $this->userConfig = config("site.user");
        $this->registrationSetting = RegistrationSetting::first();
        $this->webRegistrationServices = "App\\Services\\Registration\\RegistrationServices";
    }

    public function indexService(Request $request)
    {
        $this->data['registrationSetting'] = $this->registrationSetting;

        $li_page = $request->li_page ?? 20;
        $registrationCase = $request->case ?? '';

        $query = RegistrationApply::orderByDesc('sid');

        switch ($registrationCase) {
            case 'elimination' :
                $query->where('del','Y');
                $excelName = 'Cancel_List';
                $query = $query->onlyTrashed();
                break;

            case 'refund' :
                $query->where('del','N');
                $query->whereIn('pay_status',['R','T']);
                $excelName = 'Refund_List';
                break;

            case 'domestic' :
                $query->where('del','N');
                $query->where(function($q) {
                    $q->whereNotIn('pay_status', ['R', 'T'])
                        ->orWhereNull('pay_status');
                });
                $query->whereHas('user', function($q) use ($request) {
                    $q->where('country', '=', "KR");
                });
                break;
            case 'overseas' :
                $query->where('del','N');
                 $query->where(function($q) {
                    $q->whereNotIn('pay_status', ['R', 'T'])
                        ->orWhereNull('pay_status');
                });
                $query->whereHas('user', function($q) use ($request) {
                    $q->where('country', '!=', "KR");
                });
                break;

            default:
                $query->where('del','N');
                 $query->where(function($q) {
                    $q->whereNotIn('pay_status', ['R', 'T'])
                        ->orWhereNull('pay_status');
                });
                $excelName = 'All_Registration_List';
                break;
        }

        if ($request->country) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('country', 'like', "%{$request->country}%");
            });
        }
        if ($request->user_id) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('user_id', 'like', "%{$request->user_id}%");
            });
        }
        if ($request->reg_num) {
            $query->where('reg_num', 'like', "%{$request->reg_num}%");
        }
        if ($request->name_kr) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name_kr', 'like', "%{$request->name_kr}%")
                    ->orWhere('first_name', 'like', "%{$request->name_kr}%")
                    ->orWhere('last_name', 'like', "%{$request->name_kr}%");

            });
        }
        if ($request->complete) {
            $query->where('complete', '=', $request->complete);
        }
        if ($request->category) {
            $query->where('category', '=', $request->category);
        }
        if ($request->pay_method) {
            $query->where('pay_method', '=', $request->pay_method);
        }
        if ($request->pay_status) {
            $query->where('pay_status', '=', $request->pay_status);
        }
        $query->when($request->absRegist, function ($q) use ($request) {
            if ($request->absRegist === 'Y') {
                $q->has('abs');
            } elseif ($request->absRegist === 'N') {
                $q->doesntHave('abs');
            }
        });
        
        
        // 엑셀 다운로드 할때
        if ($request->excel) {
            $this->data['total'] = $query->count();
            $this->data['collection'] = $query->lazy();
            $this->data['registrationConfig'] = $this->registrationConfig;
            $this->data['userConfig'] = $this->userConfig;

            if($registrationCase == 'refund'){
                return (new CommonServices())->excelDownload(new RegistrationRefundExcel($this->data), date('Y-m-d')."_{$excelName}");
            }

            return (new CommonServices())->excelDownload(new RegistrationExcel($this->data), date('Y-m-d')."_{$excelName}");
        }

        // 전체 카운트
        $this->data['total_cnt'] = $query->count();

        // 1. 통계용 기본 쿼리 생성 (삭제되지 않고, 환불/취소가 아니거나 상태값이 NULL인 데이터)
        $baseStatsQuery = RegistrationApply::where('del', 'N')
            ->where(function($q) {
                $q->whereNotIn('pay_status', ['R', 'T'])
                    ->orWhereNull('pay_status');
            });

        $this->data['domestic_price'] = (clone $baseStatsQuery)->where('pay_status', 'Y')
            ->whereHas('user', function($q) {
                $q->where('country', 'KR');
            })->sum('tot_price');

        $this->data['overseas_price'] = (clone $baseStatsQuery)->where('pay_status', 'Y')
            ->whereHas('user', function($q) {
                $q->whereNotIn('country', ['KR']);
            })->sum('tot_price');

        $statsData = $baseStatsQuery->get(['complete', 'pay_method', 'pay_status', 'category']);

// [complete] 통계
        $this->data['completeCnt'] = $statsData->groupBy('complete')->map(function ($group) {
            return $group->count();
        });

// [pay_method] 통계
        $this->data['payMethodCnt'] = $statsData->where('complete','Y')->groupBy('pay_method')->map(function ($group) {
            return $group->count();
        });

// [pay_status] 통계
        $this->data['payStatusCnt'] = $statsData->where('complete','Y')->groupBy('pay_status')->map(function ($group) {
            return $group->count();
        });

// [category] 통계
        $this->data['categoryCnt'] = $statsData->where('complete','Y')->groupBy('category')->map(function ($group) {
            return $group->count();
        });



        $list = $query->paginate($li_page)->appends($request->query());

        $this->data['list'] = setListSeq($list);
        $this->data['li_page'] = $li_page;

        $this->data['registrationCase'] =  ['case' => $registrationCase];


        return $this->data;
    }



    public function upsertService(Request $request)
    {
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        if(!empty($request->sid)){
            $this->data['reg'] = RegistrationApply::withTrashed()->findOrFail($request->sid);
            $this->data['price_unit'] = $this->data['reg']->price_unit;
            $this->data['round'] = $this->data['reg']->round;
        }
        return $this->data;
    }

    public function remailService(Request $request)
    {
        $this->data['reg'] = RegistrationApply::withTrashed()->findOrFail($request->sid);
        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'time-save':
                return $this->timeSave($request);
            case 'registration-reset':
                return $this->registrationReset($request);

            case 'registration-modify':
                return $this->registrationModify($request);
            case 'registration-delete':
                return $this->registrationDelete($request);
            case 'registration-restore':
                return $this->registrationRestore($request);

            case 'resend-mail':
                return $this->resendMail($request);

            case 'neuro-search':
            case 'captcha-compare':
                return (new $this->webRegistrationServices())->dataAction($request);

            case 'change-db':
                return $this->changeDb($request);

            default:
                return notFoundRedirect();
        }
    }

    private function timeSave(Request $request)
    {
        $this->transaction();

        try {
            $registrationSetting = RegistrationSetting::first();
            $registrationSetting->{$request->field} = $request->value;
            $registrationSetting->update();

            $this->dbCommit('관리자 - 사전등록 세팅 시간변경');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '저장 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registrationReset(Request $request)
    {
        $reg_tbl = RegistrationSetting::first();

        $this->transaction();

        try {
            if($request->type == '1'){
                $reg_tbl->sdate1 = null;
                $reg_tbl->edate1 = null;
            }else{
                $reg_tbl->sdate2 = null;
                $reg_tbl->edate2 = null;
            }
            $reg_tbl->save();

            $this->dbCommit('관리자 사전등록 접수 기간 초기화');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '초기화 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registrationModify(Request $request)
    {
        $this->transaction();

        try {
            $reg = RegistrationApply::findOrFail($request->sid);

            $reg->setByAdmin($request);
            $reg->update();

            $this->dbCommit( '관리자 - 사전등록 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'winClose' => $this->ajaxActionWinClose(true),
            ]);

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }



    private function registrationDelete(Request $request)
    {
        $this->transaction();

        try {
            $registration = RegistrationApply::findOrFail($request->sid);
            $registration->del='Y';
            $registration->deleted_at=date('Y-m-d H:i:s');
            $registration->update();

            $this->dbCommit('관리자 - 사전등록 접수 삭제');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '삭제 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registrationRestore(Request $request)
    {
        $this->transaction();

        try {
            $registration = RegistrationApply::withTrashed()->findOrFail($request->sid);
            $registration->del='N';
            $registration->deleted_at=null;
            $registration->update();

            $this->dbCommit('관리자 - 사전등록 접수 원복');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '원복 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function resendMail(Request $request)
    {
        $reg = RegistrationApply::findOrFail($request->sid);

        //등록자 메일 발송
        $registrantEmail = $reg->user->user_id;
        if(!empty($request->email)){
            $registrantEmail = $request->email;
        }

        if (!empty($registrantEmail)) {

            if( ($reg->pay_status ?? '') == 'N' ){
                $mailData = [
                    'receiver_name' => $reg->user->first_name . ' ' . $reg->user->last_name,
                    'receiver_email' => $registrantEmail,
                    'body' => view("template.registration-create", ['reg' => $reg])->render(),
                ];

                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-create');

                if ($mailResult !== 'suc') {
                    return $mailResult;
                }
            }else if( ($reg->pay_status ?? '') == 'Y' ){
                $mailData = [
                    'receiver_name' => $reg->user->first_name . ' ' . $reg->user->last_name,
                    'receiver_email' => $registrantEmail,
                    'body' => view("template.registration-ok", ['reg' => $reg])->render(),
                ];

                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-ok');

                if ($mailResult !== 'suc') {
                    return $mailResult;
                }
            }else if( ($reg->pay_status ?? '') == 'T' ){
                $mailData = [
                    'receiver_name' => $reg->user->first_name . ' ' . $reg->user->last_name,
                    'receiver_email' => $registrantEmail,
                    'body' => view("template.registration-refund", ['reg' => $reg])->render(),
                ];

                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-refund');

                if ($mailResult !== 'suc') {
                    return $mailResult;
                }
            }

            //사무국
//                    $mailData = [
//                        'receiver_name' => $abs->user->first_name . ' ' . $abs->user->last_name,
//                        'receiver_email' => 'kna@neuro.or.kr',
//                        'body' => view("template.registration-create", ['abs' => $abs, 'target_name'=>$target_name])->render(),
//                    ];
//                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-create');
//
//                if ($mailResult !== 'suc') {
//                    return $mailResult;
//                }
        }

        return $this->returnJsonData('alert', [
            'case' => true,
            'msg' => '재발송 되었습니다.',
            'winClose' => $this->ajaxActionWinClose(true),
        ]);
    }



    private function changeDb(Request $request)
    {
        $this->transaction();

        try {
            $registration = RegistrationApply::findOrFail($request->sid);
            $registration->{$request->field} = $request->val;

            if($request->field == 'pay_status'){

                switch ($request->val){
                    case 'N':
                        $registration->payment_at = null;
                        break;
                    case 'R':
                        $registration->refund_request_at = date('Y-m-d H:i:s');
                        break;
                    case 'T':

                        $mailData = [
                            'receiver_name' => $registration->user->first_name . ' ' . $registration->user->last_name,
                            'receiver_email' => $registration->user->user_id,
                            'body' => view("template.registration-refund", ['reg' => $registration ])->render(),
                        ];

                        $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'registration-refund');

                        if ($mailResult !== 'suc') {
                            return $mailResult;
                        }
                        // END 메일 발송

                        $registration->refund_complete_at = date('Y-m-d H:i:s');
                        break;
                    default:
                        $registration->payment_at = date('Y-m-d H:i:s');
                        break;
                }
            }
            $registration->timestamps = false; // updated_at 자동 업데이트 방지
            $registration->update();

            $this->dbCommit('관리자 - 사전등록 db 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }
}
