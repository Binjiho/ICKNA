<div class="table-wrap" style="margin-top: 10px;">
    <table class="cst-table list-table">
        <caption class="hide">목록</caption>

        <colgroup>
            <col style="width: 2%;">
            <col style="width: 3%;">
            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 5%;">

            <col style="width: 3%;">
            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 8%;">
            <col style="width: 18%;">

            <col style="width: 4%;">
            <col style="width: 4%;">
            <col style="width: 3.5%;">
        </colgroup>

        <thead>
        <tr>
            <th scope="col">번호</th>
            <th scope="col">접수번호</th>
            <th scope="col">Status</th>
            <th scope="col">ID(email)</th>
            <th scope="col">Country</th>

            <th scope="col">Type</th>
            <th scope="col">발표자</th>
            <th scope="col">교신저자</th>
            <th scope="col">Classification</th>
            <th scope="col">제목</th>

            <th scope="col">제출 완료일</th>
            <th scope="col">초록메일<br>재발송</th>
            <th scope="col">관리</th>
        </tr>
        </thead>

        <tbody>
        @forelse($list as $row)
            <tr data-sid="{{ $row->sid }}">
                <td>{{ $row->seq }}</td>
                <td>
                    <a href="{{ route('abstracts.preview', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="abstract-upsert" data-width="1100" data-height="900" style="color: #5a5ad7;">
                        {{ $row->reg_num ?? '' }}
                    </a>
                </td>
                <td>
                    <select name="complete" id="complete" class="form-item change-complete">
                        @foreach($abstractConfig['complete'] as $key => $val)
                            <option value="{{ $key }}" {{ (($row->complete ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                </td>
                <td>{{ $row->user->user_id ?? '' }}</td>
                <td>{{ $userConfig['country_kr'][$row->user->country ?? '']['cn'] ?? '' }}</td>


                <td>{{ $abstractConfig['type'][$row->type ?? ''] ?? '' }}</td>
                <td>{{ $row->presenter->first_name ?? '' }} {{ $row->presenter->last_name ?? '' }}</td>
                <td>{{ $row->corresponder->first_name ?? '' }} {{ $row->corresponder->last_name ?? '' }}</td>
                <td>{{ $abstractConfig['classification'][$row->classification ?? ''] ?? '' }}</td>
                <td>{{ $row->title ?? '' }}</td>


                <td>{{ $row->complete_at ?? '' }}</td>
                <td>
                    @if(($row->complete ?? '') == 'Y')
                        <a href="{{ route('abstracts.remail', ['sid' => $row->sid]) }}" class="btn btn-small color-type1 call-popup" data-width="1050" data-height="850" data-popup_name="resend-mail">
                            재발송
                        </a>
                    @endif
                </td>

                <td>
                    <a href="{{ route('abstracts.upsert', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="abstract-upsert" data-width="1100" data-height="900">
                        <img src="/assets_admin/image/ic_modify.png" alt="수정">
                    </a>
                    <a href="javascript:void(0);" class="btn-admin btn-del">
                        <img src="/assets_admin/image/ic_del.png" alt="삭제">
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="13">등록정보가 없습니다.</td>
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
                    'case': 'abstract-delete',
                    'sid': getPK(this),
                });
            }
        });

        $(document).on('change', '.change-complete', function () {
            callAjax(dataUrl, {
                'case': 'change-complete',
                'sid': getPK(this),
                'val': $(this).val(),
            });
        });
    </script>
@endsection