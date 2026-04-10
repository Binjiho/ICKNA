@extends('layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        @include("abstract.form.preview-frm")

        <div class="btn-wrap text-center">

            <a href="javascript:self.close();" class="btn btn-type1 color-type1">Close</a>
        </div>
    </article>
@endsection

@section('addScript')

@endsection
