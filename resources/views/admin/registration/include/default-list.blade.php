<div class="table-wrap" style="margin-top: 10px;">
    <table class="cst-table list-table">
        <caption class="hide">목록</caption>

        <colgroup>
            <col style="width: 2%;">
            <col style="width: 4%;">
            <col style="width: 4%;">
            <col style="width: 5%;">
            <col style="width: 3%;">

            <col style="width: 5%;">
            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 8%;">
            <col style="width: 5%;">

            <col style="width: 6%;">
            <col style="width: 8%;">
            <col style="width: 8%;">
            <col style="width: 6%;">
            <col style="width: 3%;">

            <col style="width: 5%;">
            <col style="width: 3.5%;">
        </colgroup>

        <thead>
        <tr>
            <th scope="col">번호</th>
            <th scope="col">Reg num</th>
            <th scope="col">접수번호</th>
            <th scope="col">등록상태</th>
            <th scope="col">등록구분</th>

            <th scope="col">ID</th>
            <th scope="col">Name</th>
            <th scope="col">Country</th>
            <th scope="col">Category/회원ID</th>
            <th scope="col">총 등록비</th>

            <th scope="col">등록일</th>
            <th scope="col">결제방법</th>
            <th scope="col">결제상태</th>
            <th scope="col">입금예정일/<br>입금완료일/<br>환불완료일/</th>
            <th scope="col">Abstract</th>

            <th scope="col">완료메일<br>재발송</th>
            <th scope="col">관리</th>
        </tr>
        </thead>

        <tbody>
        @forelse($list as $row)
            <tr data-sid="{{ $row->sid }}">
                <td>{{ $row->seq }}</td>
                <td>{{ $row->user->reg_num ?? '' }}</td>
                <td>
                    <a href="{{ route('registration.preview', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="abstract-upsert" data-width="1100" data-height="900" style="color: #5a5ad7;">
                        {{ $row->reg_num ?? '' }}
                    </a>
                </td>
                <td>{{ $registrationConfig['complete'][$row->complete ?? ''] ?? '' }}</td>
                <td>{{ $registrationConfig['round'][$row->round ?? ''] ?? '' }}</td>

                <td>{{ $row->user->user_id ?? '' }}</td>
                <td>{{ $row->user->first_name ?? '' }} {{ $row->user->last_name ?? '' }}</td>
                <td>{{ $userConfig['country_kr'][$row->user->country ?? '']['cn'] ?? '' }}</td>
                <td>
                    {{ $registrationConfig['category'][$row->price_unit ?? ''][$row->category ?? ''] ?? '' }}
                    @if( (($row->price_unit?? '') == 'domestic') && (($row->user_chk ?? '') == 'Y') )
                        <br>({{ $row->neuro_id ?? '' }})
                    @endif
                </td>
                <td>{{ $registrationConfig['price_unit'][$row->price_unit] ?? '' }} {{ number_format($row->tot_price ?? 0) }}</td>


                <td>{{ $row->complete_at ?? '' }}</td>
                <td>
                    <select name="pay_method" id="pay_method" class="form-item change-db">
                        @foreach($registrationConfig['pay_method'] as $key => $val)
                            <option value="{{ $key }}" {{ (($row->pay_method ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="pay_status" id="pay_status" class="form-item change-db">
                        @foreach($registrationConfig['pay_status'] as $key => $val)
                            <option value="{{ $key }}" {{ (($row->pay_status ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>

                    @if(($row->pay_status ?? '') == 'R' || ($row->pay_status ?? '') == 'T')
                        <br>
                        <a href="{{ route('registration.refund', ['sid' => $row->sid]) }}" class="btn btn-small color-type1 call-popup" data-width="1050" data-height="850" data-popup_name="registration-refund">
                            환불 신청 내용
                        </a>
                    @endif
                </td>
                <td>
                    <dl style="color: mediumvioletred">{{ $row->send_date ?? '' }}</dl>
                    @if( ($row->pay_status ?? '') != 'N' )
                        <br><dl style="color: dodgerblue">{{ $row->payment_at ?? '' }}</dl>
                    @endif
                    @if( ($row->pay_status ?? '') == 'T' )
                        <br><dl style="color: greenyellow">{{ $row->refund_complete_at ?? '' }}</dl>
                    @endif
                </td>
                <td>{{ $row->absRegist() ? 'O' : 'X' }}</td>


                <td>
                    @if(($row->complete ?? '') == 'Y')
                        @if(($row->pay_status ?? '') != 'R')
                        <a href="{{ route('registration.remail', ['sid' => $row->sid]) }}" class="btn btn-small color-type1 call-popup" data-width="1050" data-height="850" data-popup_name="resend-mail">
                            Resend
                        </a>
                        @endif
                    @endif
                </td>
                <td>
                    <a href="{{ route('registration.upsert', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="abstract-upsert" data-width="1100" data-height="900">
                        <img src="/assets_admin/image/ic_modify.png" alt="수정">
                    </a>
                    <a href="javascript:void(0);" class="btn-admin btn-del">
                        <img src="/assets_admin/image/ic_del.png" alt="삭제">
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="17">등록정보가 없습니다.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@section('regScript')
    <script>
        $(document).on('click', '.btn-del', function () {
            if (confirm('데이터 삭제 하시겠습니까?')) {
                callAjax(dataUrl, {
                    'case': 'registration-delete',
                    'sid': getPK(this),
                });
            }
        });

        $(document).on('change', '.change-db', function () {
            callAjax(dataUrl, {
                'case': 'change-db',
                'sid': getPK(this),
                'field': $(this).attr('name'),
                'val': $(this).val(),
            });
        });
    </script>
@endsection