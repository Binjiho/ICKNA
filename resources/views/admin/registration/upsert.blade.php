@extends('layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <div class="write-form-wrap" style="font-size:14px;">
        <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($reg->sid) ? $reg->sid : '' }}" data-case="registration-modify">
            <input type="hidden" name="tot_price" id="tot_price" value="{{ $reg->tot_price ?? 0 }}" readonly>
            <fieldset>
                @if( ($reg->price_unit ?? '') == 'domestic')
                    @include("registration.form.frm_domestic")
                @else
                    @include("registration.form.frm_overseas")
                @endif

                <div class="btn-wrap text-center">
                    <a href="javascript:self.close();" class="btn btn-type1 color-type1 cancle">Cancel</a>
                    <button type="submit" class="btn btn-type1 color-type4">Modify</button>
                </div>
            </fieldset>
        </form>
    </div>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('registration.data') }}';


        const boardSubmit = () => {

            let ajaxData = newFormData(form);

            if( $(".tinymce").length > 0 ){
                ajaxData.append('purpose', tinymce.get('purpose').getContent());
                ajaxData.append('methods', tinymce.get('methods').getContent());
                ajaxData.append('results', tinymce.get('results').getContent());
                ajaxData.append('conclusion', tinymce.get('conclusion').getContent());
            }
            callMultiAjax(dataUrl, ajaxData);
        }
    </script>
    @yield('reg-script')
@endsection
