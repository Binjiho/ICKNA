@extends('layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <div class="sub-conbox inner-layer">
        <form id="memo-frm" method="post" data-sid="{{ $abs->sid }}" data-case="memo-write">
            <ul class="write-wrap mt-50">
                <li>
                    <div class="form-tit text-center">초록 메모</div>
                    <div class="form-con">
                        <textarea name="memo" id="memo" cols="30" rows="10" style="resize: none; border: 1px solid black; padding: 10px;">{{ $abs->memo }}</textarea>
                    </div>
                </li>
            </ul>

            <div class="btn-wrap text-center">
                <a href="javascript:self.close();" class="btn btn-type1 color-type2">취소</a>
                <button type="submit" class="btn btn-type1 color-type1">등록</button>
            </div>
        </form>
    </div>
@endsection

@section('addScript')
    <script>
        const form = '#memo-frm';
        const dataUrl = '{{ route('abstract.data') }}';

        $(document).on('submit', form, function () {
            callAjax(dataUrl, formSerialize(form));
        });
    </script>
@endsection
