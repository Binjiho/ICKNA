@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit font-sebang">Registration</h3>
        </div>

        <div class="sub-conbox inner-layer">
                @if(!empty($reg))

                <div class="regist-form-wrap">
                    <ul class="write-wrap">
                        <li>
                            <div class="form-tit">Registration No.</div>
                            <div class="form-con">
                                {{ $reg->reg_num ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit">Registration Date</div>
                            <div class="form-con">
                                {{ !empty($reg->complete_at) ? substr($reg->complete_at,0,10) : '' }}
                            </div>
                        </li>
                        @if( ($reg->price_unit ?? '') == 'domestic')
                            <li>
                                <div class="form-tit">대한신경과학회 회원</div>
                                <div class="form-con">
                                    @if( ($reg->user_chk ?? '') == 'N')
                                        미인증
                                    @else
                                        인증완료 (<span class="text-skyblue">{{ $reg->neuro_id ?? '' }}</span>)
                                    @endif
                                </div>
                            </li>
                        @endif
                        <li>
                            <div class="form-tit">Category</div>
                            <div class="form-con">
                                {{ $registrationConfig['category'][$reg->price_unit ?? ''][$reg->category ?? ''] ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit">Total Amount</div>
                            <div class="form-con">
                                @php
                                    if(!empty($reg->sid)){
                                        $total_price_text = $registrationConfig['price_unit'][$reg->price_unit ?? ''] ?? '';
                                        $total_price_text .= " ". number_format($reg->tot_price ?? 0);

                                        if($reg->tot_price < 1){
                                            $total_price_text = "Free";
                                        }
                                    }
                                @endphp

                                {{ $total_price_text ?? '' }}
                            </div>
                        </li>

                        @if( ($reg->tot_price ?? 0) > 0)
                            <li>
                                <div class="form-tit">Payment Method</div>
                                <div class="form-con">
                                    {{ $registrationConfig['pay_method'][$reg->pay_method ?? ''] ?? '' }}
                                </div>
                            </li>
                            <li>
                                <div class="form-tit">Payment Status</div>
                                <div class="form-con">
                                    <span class="{{ ($reg->pay_status ?? '') == 'N' ? 'text-red' : 'text-blue' }}">{{ $registrationConfig['pay_status'][$reg->pay_status ?? ''] ?? '' }}</span>
                                </div>
                            </li>
                            @if( ($reg->pay_method ?? '') == 'B')
                                <li>
                                    <div class="form-tit">Sender's Name</div>
                                    <div class="form-con">
                                        {{ $reg->send_name ?? '' }}
                                    </div>
                                </li>
                                <li>
                                    <div class="form-tit">Remittance Date</div>
                                    <div class="form-con">
                                        {{ $reg->send_date ?? '' }}
                                    </div>
                                </li>
                            @endif
                        @endif
                    </ul>
                </div>
                <div class="btn-wrap text-center">
                    @php
                        //사전등록 접수 기간이면서, 결제 상태가 Payment needed인 경우에만 버튼 노출, 클릭 시 사전등록 등록/수정 step1 페이지로 이동
                        $now = \Carbon\Carbon::now();
                        $edate1 = \Carbon\Carbon::parse($regSetting->edate1 ?? '');
                        $edate2 = \Carbon\Carbon::parse($regSetting->edate2 ?? '');

                        $canModify = false;

                        // 1차 접수 건: 현재 1차 기간이고 1차 마감일 전일 때만 허용
                        if ($reg->round == 1 && $round == 1 && $now->lte($edate1)) {
                            $canModify = true;
                        }
                        // 2차 접수 건: 현재 2차 기간이고 2차 마감일 전일 때만 허용
                        elseif ($reg->round == 2 && $round == 2 && $now->lte($edate2)) {
                            $canModify = true;
                        }

                        // 마스터 IP는 항상 허용
                        if(masterIp()) {
                            //   $canModify = true;
                        }
                    @endphp

                    @if( $canModify && ($reg->pay_status ?? '' ) == 'N' )
                    <a href="{{ route('registration.apply',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit, 'round'=>$reg->round ]) }}" class="btn btn-type1 color-type2">Modify</a>
                    @endif

                    @if( ($reg->pay_status ?? '' ) == 'Y' )
                    <a href="{{ route('mypage.refund',['sid'=>$reg->sid]) }}" class="btn btn-type1 color-type7">Refund request</a>
                    @endif

                    @if( ($reg->pay_status ?? '' ) == 'Y' )
                        <a href="{{ route('mypage.receipt',['sid'=>$reg->sid]) }}" class="btn btn-type1 color-type6 call-popup" data-name="registration-receipt" data-width="900" data-height="800">Receipt</a>
                    @endif
                </div>

                 @endif

            @if(!empty($refund_reg))
                <div class="regist-form-wrap">
                    <ul class="write-wrap">
                        <li>
                            <div class="form-tit">Registration No.</div>
                            <div class="form-con">
                                {{ $refund_reg->reg_num ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit">Registration Date</div>
                            <div class="form-con">
                                {{ !empty($refund_reg->complete_at) ? substr($refund_reg->complete_at,0,10) : '' }}
                            </div>
                        </li>
                        @if( ($refund_reg->price_unit ?? '') == 'domestic')
                            <li>
                                <div class="form-tit">대한신경과학회 회원</div>
                                <div class="form-con">
                                    @if( ($refund_reg->user_chk ?? '') == 'N')
                                        미인증
                                    @else
                                        인증완료 (<span class="text-skyblue">{{ $refund_reg->neuro_id ?? '' }}</span>)
                                    @endif
                                </div>
                            </li>
                        @endif
                        <li>
                            <div class="form-tit">Category</div>
                            <div class="form-con">
                                {{ $registrationConfig['category'][$refund_reg->price_unit ?? ''][$refund_reg->category ?? ''] ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit">Total Amount</div>
                            <div class="form-con">
                                @php
                                    if(!empty($refund_reg->sid)){
                                        $total_price_text = $registrationConfig['price_unit'][$refund_reg->price_unit ?? ''] ?? '';
                                        $total_price_text .= " ". number_format($refund_reg->tot_price ?? 0);

                                        if($refund_reg->tot_price < 1){
                                            $total_price_text = "Free";
                                        }
                                    }
                                @endphp

                                {{ $total_price_text ?? '' }}
                            </div>
                        </li>

                        @if( ($refund_reg->tot_price ?? 0) > 0)
                            <li>
                                <div class="form-tit">Payment Method</div>
                                <div class="form-con">
                                    {{ $registrationConfig['pay_method'][$refund_reg->pay_method ?? ''] ?? '' }}
                                </div>
                            </li>
                            <li>
                                <div class="form-tit">Payment Status</div>
                                <div class="form-con">
                                    <span class="{{ ($refund_reg->pay_status ?? '') == 'N' ? 'text-red' : 'text-blue' }}">{{ $registrationConfig['pay_status'][$refund_reg->pay_status ?? ''] ?? '' }}</span>
                                </div>
                            </li>
                            @if( ($refund_reg->pay_method ?? '') == 'B')
                                <li>
                                    <div class="form-tit">Sender's Name</div>
                                    <div class="form-con">
                                        {{ $refund_reg->send_name ?? '' }}
                                    </div>
                                </li>
                                <li>
                                    <div class="form-tit">Remittance Date</div>
                                    <div class="form-con">
                                        {{ $refund_reg->send_date ?? '' }}
                                    </div>
                                </li>
                            @endif
                        @endif
                    </ul>
                </div>
            @endif
        </div>



    </article>
@endsection

@section('addScript')

@endsection
