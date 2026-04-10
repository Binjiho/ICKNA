<div class="aff_div">
    <div class="write-tit-wrap">
        <h5>Institution #{{ $eq ?? 0 }}</h5>
        @if( ($eq ?? 1) != 1)
            <a href="javascript:;" class="btn btn-small color-type7 aff_del">- Delete</a>
        @endif
    </div>
    <ul>
        <li class="n2">
            <div class="form-tit"><strong class="required">*</strong> Country</div>
            <div class="form-con">
                <select name="country[]" id="" class="form-item">
                    <option value="">SELECT</option>
                    @foreach($userConfig['country_author'] as $key => $val)
                    <option value="{{ $key }}" data-ccode="{{ $val['cnum'] }}" data-cname="{{ $val['cn'] }}">{{ $val['cn'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-tit"><strong class="required">*</strong> Department</div>
            <div class="form-con">
                <input type="text" name="department[]" id="" class="form-item">
            </div>
        </li>
        <li class="n2">
            <div class="form-tit"><strong class="required">*</strong> Affiliation</div>
            <div class="form-con">
                <input type="text" name="affi[]" id="" class="form-item">
            </div>
            <div class="form-tit"><strong class="required">*</strong> City</div>
            <div class="form-con">
                <input type="text" name="city[]" id="" class="form-item">
            </div>
        </li>
    </ul>
</div>