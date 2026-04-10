<fieldset>
    <legend class="hide">Online Submission</legend>
    <ul class="write-wrap">
        <li>
            <div class="form-tit"><strong class="required">*</strong> Category</div>
            <div class="form-con">
                {{ $abstractConfig['category'][$abs->category ?? ''] ?? '' }}
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Presentation Type</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    {{ $abstractConfig['type'][$abs->type ?? ''] ?? '' }}
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Check ONE option for preferred classification of your abstract</div>
            <div class="form-con">
                <div class="radio-wrap cst n2">
                    {{ $abstractConfig['classification'][$abs->classification ?? ''] ?? '' }}
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Abstract Title</div>
            <div class="form-con">
                {{ $abs->title ?? '' }}
            </div>
        </li>
    </ul>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit font-sebang">Authors Information</h4>
    </div>
    <div class="write-wrap">
        <div class="table-wrap scroll-x touch-help">
            <table class="cst-table">
                <caption class="hide">Authors inforamtion</caption>
                <colgroup>
                    <col style="width: 10%;">
                    <col style="width: 12%">
                    <col style="width: 12%">
                    <col style="width: 42%;">
                    <col style="width: 12%">
                    <col style="width: 12%">
                </colgroup>
                <thead>
                <tr>
                    <th scope="col">Order</th>
                    <th scope="col">First Name <strong class="required">*</strong></th>
                    <th scope="col">Last Name <strong class="required">*</strong></th>
                    <th scope="col">Institution No. <strong class="required">*</strong></th>
                    <th scope="col">Presentation Author <strong class="required">*</strong></th>
                    <th scope="col">Corresponding Author <strong class="required">*</strong></th>
                </tr>
                </thead>
                <tbody>
                @foreach($abs->authors as $key => $val)
                    <tr>
                        <td>{{ $key+1 }} </td>
                        <td>{{ $val->first_name ?? '' }} </td>
                        <td>{{ $val->last_name ?? '' }} </td>
                        <td>
                            @if(!empty($val->affiliation))
                                @foreach($val->affiliation as $aff_key => $aff_val)
                                    {{ $aff_val }}.{{ $abs->affiliations[(int)$aff_val-1]->department ?? '' }}, {{ $abs->affiliations[(int)$aff_val-1]->affi ?? '' }}, {{ $abs->affiliations[(int)$aff_val-1]->city ?? '' }}, {{ $userConfig['country_kr'][$abs->affiliations[(int)$aff_val-1]->country ?? '']['cn'] ?? '' }}
                                    <br>
                                @endforeach
                            @endif
                        </td>
                        <td>
                            @if( ($val->presenter_yn ?? '') == 'Y' )
                                <div class="radio-wrap cst text-center">
                                    <label for="" class="radio-group"><input type="radio" name="" id="" checked></label>
                                </div>
                            @endif
                        </td>
                        <td>
                            @if( ($val->c_author_yn ?? '') == 'Y' )
                                <div class="radio-wrap cst text-center">
                                    <label for="" class="radio-group"><input type="radio" name="" id="" checked></label>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="write-wrap">
        <div class="write-tit-wrap">
            <h5>Presenting Author Information</h5>
        </div>
        <ul>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Name </div>
                <div class="form-con">
                    {{ $abs->presenter->first_name ?? '' }} {{ $abs->presenter->last_name ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Institution No. </div>
                <div class="form-con">
                    @if(!empty($abs->presenter->affiliation))
                        @foreach($abs->presenter->affiliation as $aff_key => $aff_val)
                            {{ $aff_val }}.{{ $abs->affiliations[(int)$aff_val-1]->department ?? '' }}, {{ $abs->affiliations[(int)$aff_val-1]->affi ?? '' }}, {{ $abs->affiliations[(int)$aff_val-1]->city ?? '' }}, {{ $userConfig['country_kr'][$abs->affiliations[(int)$aff_val-1]->country ?? '']['cn'] ?? '' }}
                            <br>
                        @endforeach
                    @endif
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Country </div>
                <div class="form-con">
                    {{ $userConfig['country_kr'][$abs->p_country ?? '']['cn'] ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> E-mail </div>
                <div class="form-con">
                    {{ $abs->p_email ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Position </div>
                <div class="form-con">
                    {{ $abstractConfig['position'][$abs->p_position ?? ''] ?? '' }}
                    @if( ($abs->p_position ?? '') == 'Z')
                        ({{ $abs->p_position_etc ?? '' }})
                    @endif
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Mobile </div>
                <div class="form-con">
                    +{{ $abs->p_ccode ?? '' }} {{ $abs->p_phone ?? '' }}
                </div>
            </li>
        </ul>
        <div class="write-tit-wrap">
            <h5>Corresponding Author  Information</h5>
        </div>
        <ul>
            <li>
                <div class="form-con">
                    <div class="checkbox-wrap">
                        <label for="" class="checkbox-group"><input type="checkbox" name="same_chk" id="same_chk" {{ ($abs->same_chk ?? '') == 'Y' ? 'checked' : '' }}> Please check this box if the presenting author and corresponding author are the same. </label>
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Name </div>
                <div class="form-con">
                    {{ $abs->corresponder->first_name ?? '' }} {{ $abs->corresponder->last_name ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Institution No. </div>
                <div class="form-con">
                    @if(!empty($abs->corresponder->affiliation))
                        @foreach($abs->corresponder->affiliation as $aff_key => $aff_val)
                            {{ $aff_val }}.{{ $abs->affiliations[(int)$aff_val-1]->department ?? '' }}, {{ $abs->affiliations[(int)$aff_val-1]->affi ?? '' }}, {{ $abs->affiliations[(int)$aff_val-1]->city ?? '' }}, {{ $userConfig['country_kr'][$abs->affiliations[(int)$aff_val-1]->country ?? '']['cn'] ?? '' }}
                            <br>
                        @endforeach
                    @endif
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Country </div>
                <div class="form-con">
                    {{ $userConfig['country_kr'][$abs->c_country ?? '']['cn'] ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> E-mail </div>
                <div class="form-con">
                    {{ $abs->c_email ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Position </div>
                <div class="form-con">
                    {{ $abstractConfig['position'][$abs->c_position ?? ''] ?? '' }}
                    @if( ($abs->c_position ?? '') == 'Z')
                        ({{ $abs->c_position_etc ?? '' }})
                    @endif
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Mobile </div>
                <div class="form-con">
                    +{{ $abs->c_ccode ?? '' }} {{ $abs->c_phone ?? '' }}
                </div>
            </li>
        </ul>
    </div>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit font-sebang">Abstract Information</h4>
    </div>
    <div class="write-wrap mt-20">
        <ul>
            @if( ($abs->category ?? '') == 'A')
                <li>
                    <div class="form-tit"><strong class="required">*</strong> Objectvie</div>
                    <div class="form-con">
                        {!! $abs->objective !!}
                    </div>
                </li>
                <li>
                    <div class="form-tit"><strong class="required">*</strong> Methods</div>
                    <div class="form-con">
                        {!! $abs->methods !!}
                    </div>
                </li>
                <li>
                    <div class="form-tit"><strong class="required">*</strong> Results</div>
                    <div class="form-con">
                        {!! $abs->results !!}
                    </div>
                </li>
                <li>
                    <div class="form-tit"><strong class="required">*</strong> Conclusions</div>
                    <div class="form-con">
                        {!! $abs->conclusions !!}
                    </div>
                </li>
            @elseif(($abs->category ?? '') == 'B')
                <li>
                    <div class="form-tit"><strong class="required">*</strong> Background & Significance </div>
                    <div class="form-con">
                        {!! $abs->significance !!}
                    </div>
                </li>
                <li>
                    <div class="form-tit"><strong class="required">*</strong> Case</div>
                    <div class="form-con">
                        {!! $abs->cases !!}
                    </div>
                </li>
                <li>
                    <div class="form-tit"><strong class="required">*</strong> Conclusion</div>
                    <div class="form-con">
                        {!! $abs->conclusion !!}
                    </div>
                </li>
            @endif


            <li>
                <div class="form-tit"><strong class="required">*</strong> Keywords</div>
                <div class="form-con">
                    {{ $abs->keyword1 ?? '' }}{{ $abs->keyword2 ? ', '.$abs->keyword2 : '' }}{{ $abs->keyword3 ? ', '.$abs->keyword3 : '' }}{{ $abs->keyword4 ? ', '.$abs->keyword4 : '' }}{{ $abs->keyword5 ? ', '.$abs->keyword5 : '' }}{{ $abs->keyword6 ? ', '.$abs->keyword6 : '' }}
                </div>
            </li>
        </ul>
    </div>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit font-sebang">Authors Information</h4>
    </div>
    <div class="write-wrap">
        <ul>
            <li class="reverse">
                <div class="form-tit">
                    <strong class="required">*</strong> I have confirmed that the abstract contains information and results that have been completed and reflects a true and accurate status of the results of work completed at this time. I hereby assign copyright of this abstract to the ICKNA 2026
                </div>
                <div class="form-con">
                    {{ ($abs->agree ?? '') == 'Y' ? 'Yes' : 'No' }}
                </div>
            </li>
        </ul>
    </div>

    @if(checkUrl() != 'admin' && strpos(request()->path(),'pop') == false)
        <div class="sub-tit-wrap">
            <h3 class="sub-tit font-sebang">Preventing Automation Program Entry</h3>
        </div>
        <div class="write-wrap">
            <ul>
                <li>
                    <div class="form-con">
                        @include('components.captcha')
                        <p class="help-text text-blue mt-10">
                            * For information security, you can register as a member after entering the text written below.
                        </p>
                    </div>
                </li>
            </ul>
        </div>
    @endif

    
</fieldset>