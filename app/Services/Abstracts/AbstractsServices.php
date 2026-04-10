<?php

namespace App\Services\Abstracts;

use App\Models\AbstractApply;
use App\Models\AbstractSetting;

use App\Models\Authors;
use App\Models\Affiliations;
use App\Models\ExceptionDate;
use App\Models\User;
use App\Models\Affi;
use App\Models\Country;
use App\Services\CommonServices;
use App\Services\AppServices;
use App\Services\MailRealSendServices;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * Class AbstractServices
 * @package App\Services
 */
class AbstractsServices extends AppServices
{
    private $abstractsConfig;
    private $maxAddCnt = 20; // Affiliation or Author 최대 등록 갯수
    public function __construct()
    {
        $this->abstractsConfig = config("site.abstracts");
    }

    public function indexService(Request $request)
    {

        return $this->data;
    }

    public function registService(Request $request)
    {

        $userSid = thisPk() ?? '';

        $this->data['maxAddCnt'] = $this->maxAddCnt;
//        $this->data['country'] = Country::orderBy('sid')->get();
//        $this->data['affi'] = Affi::orderBy('order')->get();
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();

        $absSetting = AbstractSetting::orderby('sid')->first();


        // 로그인 체크
        if(empty($userSid)){
            return errorRedirect('replace', "Login is required to access this page", route('login' , ['prev_url' => 'abstracts.regist']));
        }

        $this->data['lang'] = 'K';
        if(thisUser()->country != 'KR'){
            $this->data['lang'] = 'F';
        }

        // 제출 기간 체크
        $this->checkAbstractPeriod($userSid);

        // 현재 시간
        $now = now();

        // 1차 기간인지 2차 기간인지 구분
        $round = 0;
        if ($now->between($absSetting->sdate1, $absSetting->edate1)) {
            $round = 1;
        } elseif ($now->between($absSetting->sdate2, $absSetting->edate2)) {
            $round = 2;
        }

        // 예외 기간 검사
        $exception = ExceptionDate::where('abs_yn', 'Y')
            ->where('user_sid', $userSid)
            ->first();

        if ($exception) {
            $round = $exception->abs_round ?? 0;
        }

        $this->data['round'] = $round;

        // 마감일 포맷팅
        $this->data['formatted'] = null;
        if ($now->between($absSetting->sdate1, $absSetting->edate1)) {
            $this->data['formatted'] = \Carbon\Carbon::parse($absSetting->edate1)->format('F j (D), Y');
        } elseif ($now->between($absSetting->sdate2, $absSetting->edate2)) {
            $this->data['formatted'] = \Carbon\Carbon::parse($absSetting->edate2)->format('F j (D), Y');
        }

        $view_arr = $this->abstractsConfig['display']['A'];
        $html = '';
        for ($i = 0; $i < count($view_arr); $i++) {
            $html .= view('abstract.include.textarea.'.$view_arr[$i])->render();
        }

        if(!empty($request->sid)){
            $this->data['abs'] = AbstractApply::withTrashed()->findOrFail($request->sid);

            $view_arr = $this->abstractsConfig['display'][$this->data['abs']->category];
            $html = '';
            for ($i = 0; $i < count($view_arr); $i++) {
                $html .= view('abstract.include.textarea.'.$view_arr[$i], ['abs' => $this->data['abs']])->render();
            }

        }
        $this->data['html'] = $html;

        return $this->data;
    }

    public function previewService(Request $request)
    {
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();
        if(!empty($request->sid)){
            $this->data['abs'] = AbstractApply::withTrashed()->findOrFail($request->sid);
        }
        return $this->data;
    }
    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'regist-create':
                return $this->registCreate($request);
            case 'regist-update':
                return $this->registUpdate($request);
            case 'regist-preview':
                return $this->registPreview($request);
            case 'include-textarea':
                return $this->includeTextAreaServices($request);
            case 'add-affiliation':
                return $this->addAffiliationServices($request);
            case 'add-author':
                return $this->addAuthorServices($request);
            case 'country-code':
                return $this->countryCodeServices($request);
            case 'captcha-compare':
                return $this->captchaCompareServices($request);

            default:
                return notFoundRedirect();
        }
    }
    private function registCreate(Request $request)
    {
        $this->transaction();

        try {
            $abs = new AbstractApply();

            //실제 affi count
            $real_aff_cnt = count($request->department);
            $request->merge(['aff_cnt' => $real_aff_cnt]);

            //실제 author count
            $real_author_cnt = count($request->first_name);
            $request->merge(['author_cnt' => $real_author_cnt]);

            $abs->setByStep1($request);
            $abs->save(); // created_at만 생성됨

            $this->affiDeleteRestore($request, $abs->sid);

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step'.$request->step);

            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('abstracts.preview',['sid'=>$abs->sid]) ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registUpdate(Request $request)
    {
        $this->transaction();

        try {
            $abs = AbstractApply::findOrFail($request->sid);

            //실제 affi count
            $real_aff_cnt = count($request->department);
            $request->merge(['aff_cnt' => $real_aff_cnt]);

            //실제 author count
            $real_author_cnt = count($request->first_name);
            $request->merge(['author_cnt' => $real_author_cnt]);

            $abs->setByStep1($request);
            $abs->update();

            $this->affiDeleteRestore($request, $abs->sid);

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step'.$request->step);

            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('abstracts.preview',['sid'=>$abs->sid, 'mode'=>request()->mode ?? '']) ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function registPreview(Request $request)
    {
        $this->transaction();

        try {
            $abs = AbstractApply::findOrFail($request->sid);

            /**
             * Type에 따른 초록접수번호 생성 규칙 :
             * Poster = 국내 : PK0001~ / 해외 : PF0001~
             * Platform = 국내 : LK0001~ / 해외 : LF0001~
             */
             if($abs->type == 'A'){
                 $code_prefix = 'P' . $abs->lang;
             }else{
                 $code_prefix = 'L' . $abs->lang;
             }

            $maxRegnum = AbstractApply::withTrashed()
                ->where('reg_num', 'LIKE', "{$code_prefix}%")
                ->max(\DB::raw("CAST(SUBSTRING(reg_num, LENGTH('$code_prefix') + 1) AS UNSIGNED)"));
            $nextNumber = ($maxRegnum ?? 0) + 1;
            $reg_num = $code_prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $request->merge(['reg_num' => $reg_num]);

            if($abs->complete != 'Y') {
                // 발송 완료된 이메일을 저장할 배열
                $sentEmails = [];

                // 1. 등록자 메일 발송
                $registrantEmail = $abs->user->user_id;
                $target_name = $abs->presenter->first_name . ' ' . $abs->presenter->last_name;

                if (!empty($registrantEmail)) {
                    $mailData = [
                        'receiver_name' => $abs->user->first_name . ' ' . $abs->user->last_name,
                        'receiver_email' => $registrantEmail,
                        'body' => view("template.abstract-create", ['abs' => $abs, 'target_name'=>$target_name])->render(),
                    ];

                    $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

                    if ($mailResult !== 'suc') {
                        return $mailResult;
                    }

                    // 발송 리스트에 추가
                    $sentEmails[] = $registrantEmail;

                    //사무국
//                    $mailData = [
//                        'receiver_name' => $abs->user->first_name . ' ' . $abs->user->last_name,
//                        'receiver_email' => 'info@ickna.or.kr',
//                        'body' => view("template.abstract-create", ['abs' => $abs, 'target_name'=>$target_name])->render(),
//                    ];
//                $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');
//
//                if ($mailResult !== 'suc') {
//                    return $mailResult;
//                }
                }

                // 2. 저자들(발표자, 교신저자) 메일 발송
                $authors = $abs->authors;
                foreach ($authors as $author) {
                    // 발표자 또는 교신저자인 경우에만 체크
                    if ($author->presenter_yn == 'Y') {
                        $currentEmail = $abs->p_email;
                        $target_name = $abs->presenter->first_name . ' ' . $abs->presenter->last_name;

                        // 이메일이 비어있지 않고, 아직 발송하지 않은 주소인 경우에만 진행
                        if (!empty($currentEmail) && !in_array($currentEmail, $sentEmails)) {

                            $mailData = [
                                'receiver_name' => $author->first_name . ' ' . $author->last_name,
                                'receiver_email' => $currentEmail,
                                'body' => view("template.abstract-create", ['abs' => $abs, 'target_name'=>$target_name])->render(),
                            ];

                            $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

                            if ($mailResult !== 'suc') {
                                return $mailResult;
                            }

                            // 발송 완료 리스트에 추가 (중복 발송 방지 핵심)
                            $sentEmails[] = $currentEmail;
                        }
                    }
                    if ($author->c_author_yn == 'Y') {
                        $currentEmail = $abs->c_email;
                        $target_name = $abs->corresponder->first_name . ' ' . $abs->corresponder->last_name;

                        // 이메일이 비어있지 않고, 아직 발송하지 않은 주소인 경우에만 진행
                        if (!empty($currentEmail) && !in_array($currentEmail, $sentEmails)) {

                            $mailData = [
                                'receiver_name' => $author->first_name . ' ' . $author->last_name,
                                'receiver_email' => $currentEmail,
                                'body' => view("template.abstract-create", ['abs' => $abs, 'target_name'=>$target_name])->render(),
                            ];

                            $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

                            if ($mailResult !== 'suc') {
                                return $mailResult;
                            }

                            // 발송 완료 리스트에 추가 (중복 발송 방지 핵심)
                            $sentEmails[] = $currentEmail;
                        }
                    }
                }
                // END 메일 발송
            }

            $abs->setByStep2($request);
            $abs->update(); // created_at만 생성됨

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step'.$request->step);

            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('mypage.abstract') ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function includeTextAreaServices(Request $request)
    {
        $this->abstractsConfig = config('site.abstracts');

        try {

            $view_arr = $this->abstractsConfig['display'][$request->category] ?? [];

            $html = '';
            for ($i = 0; $i < count($view_arr); $i++) {
                $html .= view('abstract.include.textarea.'.$view_arr[$i])->render();
            }

            return $this->returnJsonData('result', [
                'res' => 'SUC',
                'html' => $html,
            ]);

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function affiDeleteRestore(Request $request, $abs_sid){
        // Affiliation 제거
        if( isset($abs_sid) ){
            Affiliations::where('abs_sid', $abs_sid)->forceDelete();

            foreach ($request->country ?? [] as $key => $val) {
                $setData = [
                    'abs_sid' => $abs_sid,
                    'country' => $request->country[$key] ?? null,
                    'department' => $request->department[$key] ?? null,
                    'affi' => $request->affi[$key] ?? null,
                    'city' => $request->city[$key] ?? null,
                ];

                $abstractAffiliation = new Affiliations();
                $abstractAffiliation->setByData($setData);
                $abstractAffiliation->save();
            }
        }

        if( isset($abs_sid) ) {
            Authors::where('abs_sid', $abs_sid)->forceDelete();

            // affiliation 배열 미리 만들기
            $affiliations = [];
            $count = count($request->affiliation1 ?? []);
            for ($i = 0; $i < $count; $i++) {
                $affiliations[$i] = [
                    $request->affiliation1[$i] ?? null,
                    $request->affiliation2[$i] ?? null,
                ];
            }

            $affiliations = collect($request->affiliation1 ?? [])
                ->map(function ($item, $key) use ($request) {
                    return array_filter([
                        $item,
                        $request->affiliation2[$key] ?? null
                    ], fn($value) => !is_null($value) && $value !== '');
                })
                ->filter() // 빈 서브 배열 제거
                ->map(fn($item) => array_values($item)) // 인덱스 초기화
                ->toArray();

            foreach ($request->author_ord ?? [] as $key => $val) {
                $presenter_yn = $c_author_yn = 'N';

                if($request->presenter == ($key+1)){
                    $presenter_yn = 'Y';
                }
                if($request->c_author == ($key+1)){
                    $c_author_yn = 'Y';
                }

                $setData = [
                    'abs_sid' => $abs_sid,
                    'presenter_yn' => $presenter_yn,
                    'c_author_yn' => $c_author_yn,

                    'first_name' => $request->first_name[$key] ?? null,
                    'last_name' => $request->last_name[$key] ?? null,
                    'affiliation' => $affiliations[$key] ?? [null, null],
                ];

                $abstractAuthor = new Authors();
                $abstractAuthor->setByData($setData);
                $abstractAuthor->save();
            }
        }
    }

    private function addAffiliationServices(Request $request)
    {
        if(!empty($request->sid) && $request->sid > 0){
            $this->data['abs'] = AbstractApply::withTrashed()->findOrFail($request->sid);
        }
        $this->data['eq'] = $request->eq;

        $html = '';
        for ($i = $request->eq; $i <= $request->cnt; $i++) {
            $html .= view('abstract.include.add-affi', $this->data)->render();
            $this->data['eq']++;
        }

//        $this->setJsonData('after', [
//            $this->ajaxActionHtml('.aff_div:last', $html ),
//        ]);

        return $this->returnJsonData('result', [
            'res' => 'SUC',
            'html' => $html,
            'msg' => '네트워크 에러가 발생하였습니다.',
        ]);
    }


    private function addAuthorServices(Request $request)
    {
        if(!empty($request->sid)){
            $this->data['abs'] = AbstractApply::withTrashed()->findOrFail($request->sid);
        }

        $this->data['eq'] = $request->eq;
        $this->data['maxAddCnt'] = $this->maxAddCnt;
        $this->data['affiliations_count'] = $request->affiliations_count;

        $html = '';
        for ($i = $request->eq; $i <= $request->cnt; $i++) {
            $html .= view('abstract.include.add-author', $this->data)->render();
            $this->data['eq']++;
        }

        return $this->returnJsonData('result', [
            'res' => 'SUC',
            'html' => $html,
            'msg' => '네트워크 에러가 발생하였습니다.',
        ]);
    }

    private function countryCodeServices(Request $request)
    {
        $country = Country::findOrFail($request->sid);

        $this->setJsonData('input', [
            $this->ajaxActionInput('#code', $country->code ?? 'None'),
        ]);

        return $this->returnJson();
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


    private function checkAbstractPeriod($userSid)
    {
        $now = now();

        // 예외 기간 검사
        $exception = ExceptionDate::where('abs_yn', 'Y')
            ->where('user_sid', $userSid)
            ->first();

        /**
         * 기간 설정된 사람은 무 조 건 설정된 기간 안에서만 접근이 가능해져여.
         * 만약에 저걸 초기화하면 예외처리가 없어지니까 시스템 접수 기간에 접근이 가능해지는거고여
         */
        if ($exception) {
            $abs_start = $exception->abs_sdate;
            $abs_end = $exception->abs_edate;

            if ($now->between($abs_start, $abs_end)) {
                return true;
            }else{
                return errorRedirect('replace', "Online abstract submission is closed. Thank you", route('abstract.guideline'));
            }
        }

        $absSetting = AbstractSetting::orderby('sid')->first();

        $start1 = $absSetting->sdate1;
        $end1 = $absSetting->edate1;

        $start2 = $absSetting->sdate2;
        $end2 = $absSetting->edate2;

        // 1차, 2차 기간 내면 true 반환
        if ($now->between($start1, $end1) || $now->between($start2, $end2)) {
            return true;
        }

        // 모두 해당하지 않으면 false
        return errorRedirect('replace', "Online abstract submission is closed. Thank you", route('abstract.guideline'));
    }

}