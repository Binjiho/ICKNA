<fieldset>
    <legend class="hide">Online Submission</legend>
    <ul class="write-wrap">
        <li>
            <div class="form-tit"><strong class="required">*</strong> Category</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($abstractConfig['category'] as $key => $val)
                        <label for="category_{{ $key }}" class="radio-group">
                            <input type="radio" name="category" id="category_{{ $key }}" value="{{ $key }}" {{ ($abs->category ?? '') == $key ? 'checked' : '' }}> {{ $val }}
                        </label>
                    @endforeach
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Presentation Type</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($abstractConfig['type'] as $key => $val)
                        <label for="type_{{ $key }}" class="radio-group">
                            <input type="radio" name="type" id="type_{{ $key }}" value="{{ $key }}" {{ ($abs->type ?? '') == $key ? 'checked' : '' }}> {{ $val }}
                        </label>
                    @endforeach
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Check ONE option for preferred classification of your abstract</div>
            <div class="form-con">
                <div class="radio-wrap cst n2">
                    @foreach($abstractConfig['classification'] as $key => $val)
                        <label for="classification_{{ $key }}" class="radio-group">
                            <input type="radio" name="classification" id="classification_{{ $key }}" value="{{ $key }}" {{ ($abs->classification ?? '') == $key ? 'checked' : '' }}> {{ $val }}
                        </label>
                    @endforeach
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Abstract Title</div>
            <div class="form-con">
                <input type="text" name="title" id="title" value="{{ $abs->title ?? '' }}" class="form-item" upperCase ennameNumber>
                <p class="mt-10">
                    <input type="text" name="title_word" id="title_word" value="{{ $abs->title_word ?? 0 }}" class="form-item n-bd text-center" style="margin-top: -4px;" > / 30words (The title should be less than 30 words.)
                </p>
                <p class="help-text text-red mt-10">* The First letter of the words should be typed in capital. Article and Preposition are to be written in small letter.</p>
            </div>
        </li>
    </ul>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit font-sebang">Authors Information</h4>
    </div>
    <ul class="list-type list-type-star">
        <li>If the author and co-author’s Affiliation are the same, please select <strong class="text-skyblue">‘1’ as the Affiliation number</strong> and click Insert button to enter all required information.</li>
        <li>If the author and co-author’s Affiliation are different, please select <strong class="text-skyblue">the number of Affiliation</strong>  and click the Insert button to enter all required information.</li>
    </ul>
    <div class="select-box">
        <div class="form-group">
            Select the number of all institution
            <select name="aff_cnt" id="aff_cnt" class="form-item x-small">
                @for($i=1;$i<=$maxAddCnt;$i++)
                    <option value="{{ $i }}" {{ ($abs->aff_cnt ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor

            </select>
            <a href="javascript:addAffiliation();" class="btn btn-small color-type4">+ Insert</a>
        </div>
        <div class="help-text text-gray">
            Fields marked with an asterisk(<strong class="required">*</strong>) are required.
        </div>
    </div>

    <div class="write-wrap">
        @forelse(($abs?->affiliations ?? []) as $key => $row)
            <div class="aff_div">
                <div class="write-tit-wrap">
                    <h5>Institution #{{ $key+1 }}</h5>
                </div>
                <ul>
                    <li class="n2">
                        <div class="form-tit"><strong class="required">*</strong> Country</div>
                        <div class="form-con">
                            <select name="country[]" id="" class="form-item">
                                @foreach($userConfig['country_author'] as $key => $val)
                                    <option value="{{ $key }}" {{ $row->country == $key ? 'selected' : '' }} data-ccode="{{ $val['cnum'] }}" data-cname="{{ $val['cn'] }}">{{ $val['cn'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-tit"><strong class="required">*</strong> Department</div>
                        <div class="form-con">
                            <input type="text" name="department[]" id="" value="{{ $row->department ?? '' }}" class="form-item">
                        </div>
                    </li>
                    <li class="n2">
                        <div class="form-tit"><strong class="required">*</strong> Affiliation</div>
                        <div class="form-con">
                            <input type="text" name="affi[]" id="" value="{{ $row->affi ?? '' }}" class="form-item">
                        </div>
                        <div class="form-tit"><strong class="required">*</strong> City</div>
                        <div class="form-con">
                            <input type="text" name="city[]" id="" value="{{ $row->city ?? '' }}" class="form-item">
                        </div>
                    </li>
                </ul>
            </div>
        @empty
            <div class="aff_div">
                <div class="write-tit-wrap">
                    <h5>Institution #1</h5>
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
                            <input type="text" name="department[]" id="" value="" class="form-item">
                        </div>
                    </li>
                    <li class="n2">
                        <div class="form-tit"><strong class="required">*</strong> Affiliation</div>
                        <div class="form-con">
                            <input type="text" name="affi[]" id="" value="" class="form-item">
                        </div>
                        <div class="form-tit"><strong class="required">*</strong> City</div>
                        <div class="form-con">
                            <input type="text" name="city[]" id="" value="" class="form-item">
                        </div>
                    </li>
                </ul>
            </div>
        @endforelse

    </div>
    <div class="select-box">
        <div class="form-group">
            Select the number of all Affiliation
            <select name="author_cnt" id="author_cnt" class="form-item x-small">
                @for($i=1;$i<=$maxAddCnt;$i++)
                    <option value="{{ $i }}" {{ ($abs->author_cnt ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
            <a href="javascript:addAuthor();" class="btn btn-small color-type1">+ Insert</a>
        </div>
    </div>
    <div class="write-wrap">
        <div class="table-wrap scroll-x touch-help">
            <table class="cst-table">
                <caption class="hide">Authors information</caption>
                <colgroup>
                    <col style="width: 10%;">
                    <col>
                    <col>
                    <col>
                    <col>
                    <col>
                    <col>
                </colgroup>
                <thead>
                <tr>
                    <th scope="col">Order</th>
                    <th scope="col">First Name <strong class="required">*</strong></th>
                    <th scope="col">Last Name <strong class="required">*</strong></th>
                    <th scope="col">Institution No. <strong class="required">*</strong></th>
                    <th scope="col">Presentation Author <strong class="required">*</strong></th>
                    <th scope="col">Corresponding Author <strong class="required">*</strong></th>
                    <th scope="col">Author Order</th>
                </tr>
                </thead>
                <tbody>
                @forelse(($abs?->authors ?? []) as $key => $row)
                    <tr class="target-author" data-sid="{{ $row->sid ?? '' }}">
                        <input type="hidden" name="author_ord[]" value="{{ ($key ?? 0) + 1 ?? ($eq ?? 1) }}">
                        <td class="author-eq">{{ (($key ?? 0) + 1 ?? 1) }}</td>
                        <td>
                            <input type="text" name="first_name[]" id="first_name_{{ (($key ?? 0) + 1) }}" value="{{ $row->first_name ?? '' }}" class="form-item" noneKo>
                        </td>
                        <td>
                            <input type="text" name="last_name[]" id="last_name_{{ (($key ?? 0) + 1) }}" value="{{ $row->last_name ?? '' }}" class="form-item" noneKo>
                        </td>
                        <td>
                            <select name="affiliation1[]" id="affiliation1_{{ (($key ?? 0) + 1) }}" class="form-item w-40p" >
                                @for($i=1; $i <= ($abs->affiliations->count() ?? 1); $i++)
                                    <option value="{{ $i }}" {{ ($row->affiliation[0] ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                            <select name="affiliation2[]" id="affiliation2_{{ (($key ?? 0) + 1) }}" class="form-item w-40p">
                                <option value=""></option>
                                @for($i = 1; $i <= ($abs->affiliations->count() ?? 1); $i++)
                                    <option value="{{ $i }}" {{ (isset($row->affiliation[1]) && $row->affiliation[1] == $i) ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </td>
                        <td>
                            <div class="radio-wrap cst text-center no-text">
                                <label class="radio-group"><input type="radio" name="presenter" id="presenter_{{ (($key ?? 0) + 1) }}" value="{{ (($key ?? 0) + 1) }}" {{ ($row->presenter_yn ?? '') == 'Y' ? 'checked' : '' }}></label>
                            </div>
                        </td>
                        <td>
                            <div class="radio-wrap cst text-center no-text" {!! ($abs->same_chk ?? '') == 'Y' ? 'style="pointer-events: none; opacity: 0.7;"' : '' !!}>
                                <label class="radio-group"><input type="radio" name="c_author" id="c_author_{{ (($key ?? 0) + 1) }}" value="{{ (($key ?? 0) + 1) }}" {{ ($row->c_author_yn ?? '') == 'Y' ? 'checked' : '' }}></label>
                            </div>
                        </td>
                        <td>
                            @if( ( ($key ?? 0) != 0 ) )
                            <a href="javascript:;" onclick="move_order(this,'up');" class="btn btn-arrow up"></a>
                            @endif
                            <a href="javascript:;" onclick="move_order(this,'down');" class="btn btn-arrow down"></a>
                            @if( ( ($key ?? 0) != 0 ) )
                            <a href="javascript:;" class="btn btn-arrow delete author_del"></a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="target-author" data-sid="">
                        <input type="hidden" name="author_ord[]" value="{{ ($eq ?? 1) }}">
                        <td class="author-eq">1</td>
                        <td>
                            <input type="text" name="first_name[]" id="first_name_{{ ($eq ?? 1) }}" value="" class="form-item" noneKo>
                        </td>
                        <td>
                            <input type="text" name="last_name[]" id="last_name_{{ ($eq ?? 1) }}" value="" class="form-item" noneKo>
                        </td>
                        <td>
                            <select name="affiliation1[]" id="affiliation1_{{ ($eq ?? 1) }}" class="form-item w-40p" >
                                @for($i=1; $i <= ($affiliations_count ?? 1); $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>

                            <select name="affiliation2[]" id="affiliation2_{{ ($eq ?? 1) }}" class="form-item w-40p" disabled>
                                <option value=""></option>
                                @for($i=1; $i <= ($affiliations_count ?? 1); $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </td>
                        <td>
                            <div class="radio-wrap cst text-center no-text">
                                <label class="radio-group"><input type="radio" name="presenter" id="presenter_{{ ($eq ?? 1) }}" value="{{ ($eq ?? 1) }}" {{ ($row->presenter_yn ?? '') == 'Y' ? 'checked' : '' }}></label>
                            </div>
                        </td>
                        <td>
                            <div class="radio-wrap cst text-center no-text">
                                <label class="radio-group"><input type="radio" name="c_author" id="c_author_{{ ($eq ?? 1) }}" value="{{ ($eq ?? 1) }}" {{ ($row->c_author_yn ?? '') == 'Y' ? 'checked' : '' }}></label>
                            </div>
                        </td>
                        <td>
                            @if( ( ($key ?? 0) != 0 ) )
                                <a href="javascript:;" onclick="move_order(this,'up');" class="btn btn-arrow up"></a>
                            @endif
                            <a href="javascript:;" onclick="move_order(this,'down');" class="btn btn-arrow down"></a>
                        </td>
                    </tr>
                @endforelse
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
                    <div class="form-group n2">
                        <input type="text" name="p_first_name" id="p_first_name" class="form-item" value="{{ $abs->presenter->first_name ?? '' }}" placeholder="First Name" readonly>
                        <input type="text" name="p_last_name" id="p_last_name" class="form-item" value="{{ $abs->presenter->last_name ?? '' }}" placeholder="Last(Family) Name" readonly>
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Institution No. </div>
                <div class="form-con">
                    <div class="form-group">
                        @php
                            $p_ins = array();
                            if(!empty($abs->sid)){
                                $p_ins = $abs->presenter->affiliation;
                            }
                        @endphp
                        <input type="text" name="p_affiliation1" id="p_affiliation1" class="form-item w-10p" value="{{ $p_ins[0] ?? '' }}" readonly>
                        <input type="text" name="p_affiliation2" id="p_affiliation2" class="form-item w-10p" value="{{ $p_ins[1] ?? '' }}" readonly>
{{--                        <select name="p_affiliation1" id="p_affiliation1" class="form-item w-10p" readonly style="pointer-events: none; " tabindex="-1">--}}
{{--                            <option value=""></option>--}}
{{--                        </select>--}}
{{--                        <select name="p_affiliation2" id="p_affiliation2" class="form-item w-10p" readonly style="pointer-events: none; " tabindex="-1">--}}
{{--                            <option value=""></option>--}}
{{--                        </select>--}}
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Country </div>
                <div class="form-con">
{{--                    <select name="p_country" id="" class="form-item">--}}
{{--                        <option value="">SELECT</option>--}}
{{--                        @foreach($userConfig['country_kr'] as $key => $val)--}}
{{--                            <option value="{{ $key }}" {{ ($row->p_country ?? '') == $key ? 'selected' : '' }}>{{ $val['cn'] }}</option>--}}
{{--                        @endforeach--}}
{{--                    </select>--}}
                    <input type="hidden" name="p_country" id="p_country" class="form-item w-40p" value="{{ $abs->p_country ?? '' }}" readonly>
                    <input type="text" name="p_country_text" id="p_country_text" class="form-item w-40p" value="{{ $userConfig['country_kr'][$abs->p_country ?? '']['cn'] ?? '' }}" readonly>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> E-mail </div>
                <div class="form-con">
                    <input type="text" name="p_email" id="p_email" value="{{ $abs->p_email ?? '' }}" class="form-item w-40p" emailOnly>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Position </div>
                <div class="form-con">
                    <div class="radio-wrap cst">
                        @foreach($abstractConfig['position'] as $key => $val)
                            <label for="p_position_{{ $key }}" class="radio-group">
                                <input type="radio" name="p_position" id="p_position_{{ $key }}" value="{{ $key }}" {{ ($abs->p_position ?? '') == $key ? 'checked' : '' }}>{{ $val }}
                            </label>
                        @endforeach

                        <input type="text" name="p_position_etc" id="p_position_etc" value="{{ $abs->p_position_etc ?? '' }}" class="form-item" {{ ($abs->p_position ?? '') == 'Z' ? '': 'disabled' }}>
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Mobile </div>
                <div class="form-con">
                    <div class="form-group form-group-text n2">
                        <div class="text-wrap w-20p">
                            <p>+ Country Code</p>
                            <input type="text" name="p_ccode" id="p_ccode" class="form-item" value="{{ $abs->p_ccode ?? '' }}" readonly>
                        </div>
                        <span class="text">-</span>
                        <div class="text-wrap w-20p">
                            <p>Mobile Number</p>
                            <input type="text" name="p_phone" id="p_phone" class="form-item" value="{{ $abs->p_phone ?? '' }}" onlyNumber>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
        <div class="write-tit-wrap">
            <h5>Corresponding Author Information</h5>
        </div>
        <ul>
            <li>
                <div class="form-con">
                    <div class="checkbox-wrap">
                        <label for="same_chk" class="checkbox-group"><input type="checkbox" name="same_chk" id="same_chk" value="Y" {{ ($abs->same_chk ?? '') == 'Y' ? 'checked' : '' }}> Please check this box if the presenting author and corresponding author are the same. </label>
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Name </div>
                <div class="form-con">
                    <div class="form-group n2">
                        <input type="text" name="c_first_name" id="c_first_name" class="form-item" value="{{ $abs->corresponder->first_name ?? '' }}" placeholder="First Name" readonly>
                        <input type="text" name="c_last_name" id="c_last_name" class="form-item" value="{{ $abs->corresponder->last_name ?? '' }}" placeholder="Last(Family) Name" readonly>
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Institution No. </div>
                <div class="form-con">
                    <div class="form-group">
                        @php
                        $c_ins = array();
                        if(!empty($abs->sid)){
                            $c_ins = $abs->corresponder->affiliation;
                        }
                        @endphp
                        <input type="text" name="c_affiliation1" id="c_affiliation1" class="form-item w-10p" value="{{ $c_ins[0] ?? '' }}" readonly>
                        <input type="text" name="c_affiliation2" id="c_affiliation2" class="form-item w-10p" value="{{ $c_ins[1] ?? '' }}" readonly>
{{--                        <select name="c_affiliation1" id="c_affiliation1" class="form-item w-10p" readonly style="pointer-events: none; " tabindex="-1">--}}
{{--                            <option value=""></option>--}}
{{--                        </select>--}}
{{--                        <select name="c_affiliation2" id="c_affiliation2" class="form-item w-10p" readonly style="pointer-events: none; " tabindex="-1">--}}
{{--                            <option value=""></option>--}}
{{--                        </select>--}}
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Country </div>
                <div class="form-con">
{{--                    <select name="c_country" id="" class="form-item">--}}
{{--                        <option value="">SELECT</option>--}}
{{--                        @foreach($userConfig['country_kr'] as $key => $val)--}}
{{--                            <option value="{{ $key }}" {{ ($row->c_country ?? '') == $key ? 'selected' : '' }}>{{ $val['cn'] }}</option>--}}
{{--                        @endforeach--}}
{{--                    </select>--}}
                    <input type="hidden" name="c_country" id="c_country" class="form-item w-40p" value="{{ $abs->c_country ?? '' }}" readonly>
                    <input type="text" name="c_country_text" id="c_country_text" class="form-item w-40p" value="{{ $userConfig['country_kr'][$abs->c_country ?? '']['cn'] ?? '' }}" readonly>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> E-mail </div>
                <div class="form-con">
                    <input type="text" name="c_email" id="c_email" value="{{ $abs->c_email ?? '' }}" class="form-item w-40p" emailOnly>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Position </div>
                <div class="form-con">
                    <div class="radio-wrap cst">
                        @foreach($abstractConfig['position'] as $key => $val)
                            <label for="c_position_{{ $key }}" class="radio-group">
                                <input type="radio" name="c_position" id="c_position_{{ $key }}" value="{{ $key }}" {{ ($abs->c_position ?? '') == $key ? 'checked' : '' }}>{{ $val }}
                            </label>
                        @endforeach

                        <input type="text" name="c_position_etc" id="c_position_etc" value="{{ $abs->c_position_etc ?? '' }}" class="form-item" {{ ($abs->c_position ?? '') == 'Z' ? '': 'disabled' }}>
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Mobile </div>
                <div class="form-con">
                    <div class="form-group form-group-text n2">
                        <div class="text-wrap w-20p">
                            <p>+ Country Code</p>
                            <input type="text" name="c_ccode" id="c_ccode" class="form-item" value="{{ $abs->c_ccode ?? '' }}" readonly>
                        </div>
                        <span class="text">-</span>
                        <div class="text-wrap w-20p">
                            <p>Mobile Number</p>
                            <input type="text" name="c_phone" id="c_phone" class="form-item" value="{{ $abs->c_phone ?? '' }}" onlyNumber>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit font-sebang">Abstract Information</h4>
    </div>
    <ul class="list-type list-type-dot">
        <li class="text-red">When using the hospital Internet, abstract text writing function may not be available due to an internet firewall blocking it.</li>
        <li class="text-red">In this case, please temporarily save the content other than the abstract text then connect to another Internet, fill out the abstract text and submit it.</li>
    </ul>
    <div class="write-wrap mt-20">
        <ul>
            <li class="wide">
                <input type="hidden" name="editor_word" id="editor_word" value="{{ $abs->editor_word ?? 0 }}" readonly>
                <div class="form-tit"><strong class="required">*</strong>
                    ※ The abstract must not exceed 600 words. (All abstract words :&nbsp;<strong class="text-red"><ee id="editor_word_text">0</ee> / 600</strong>) <br>
                    (Less than 600 words excluding the abstract title. Spaces do not count as characters.)
                </div>
            </li>
            <div class="textarea_div">

                {!! $html !!}

            </div>

            <li>
                <div class="form-tit"><strong class="required">*</strong> Keywords</div>
                <div class="form-con">
                    <div class="form-group n6">
                        <input type="text" name="keyword1" id="keyword1" value="{{ $abs->keyword1 ?? '' }}" class="form-item" noneKo>
                        <input type="text" name="keyword2" id="keyword2" value="{{ $abs->keyword2 ?? '' }}" class="form-item" noneKo>
                        <input type="text" name="keyword3" id="keyword3" value="{{ $abs->keyword3 ?? '' }}" class="form-item" noneKo>
                        <input type="text" name="keyword4" id="keyword4" value="{{ $abs->keyword4 ?? '' }}" class="form-item" noneKo>
                        <input type="text" name="keyword5" id="keyword5" value="{{ $abs->keyword5 ?? '' }}" class="form-item" noneKo>
                        <input type="text" name="keyword6" id="keyword6" value="{{ $abs->keyword6 ?? '' }}" class="form-item" noneKo>
                    </div>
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
                    <div class="radio-wrap cst">
                        <label for="agree_Y" class="radio-group"><input type="radio" name="agree" id="agree_Y" value="Y" {{ ($abs->agree ?? '') == 'Y' ? 'checked' :'' }}>Yes</label>
                        <label for="agree_N" class="radio-group"><input type="radio" name="agree" id="agree_N" value="N" {{ ($abs->agree ?? '') == 'N' ? 'checked' :'' }}>No</label>
                    </div>
                </div>
            </li>
        </ul>
    </div>

    @if(checkUrl() != 'admin')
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

@section('reg-script')
    <script src="{{ asset('plugins/tinymce/tinymce.min.js') }}"></script>
    <script>
        const _maxAddCnt = 20;
        // $(function () {
        //     tinyInit();
        // });

        $(document).on("keyup", "#title", function () {
            const _limit = 30;
            let _val = $(this).val();

            // 1. 공백 기준으로 단어 쪼개기 (연속된 공백 처리 포함)
            const words = _val.split(/\s+/).filter(word => word.length > 0);
            const wordCount = words.length;

            // 2. 현재 단어 수 실시간 표시
            $("#title_word").val(wordCount);

            // 3. 30단어 초과 시 처리
            if (wordCount > _limit) {
                alert('The title should be less than 30 words.');

                // 딱 30단어까지만 잘라서 다시 합치기
                const truncated = words.slice(0, _limit).join(' ');

                // 입력창에 반영 (넘어간 부분만 삭제됨)
                $(this).val(truncated);

                // 단어 수도 다시 30으로 세팅
                $("#title_word").val(_limit);
            }
        });

        // 소속추가
        const addAffiliation = () => {
            const target = $('.aff_div');
            const length = target.length;

            if( length < _maxAddCnt){
                // callAjax(dataUrl, {
                //     'case': 'add-affiliation',
                //     'sid': $("#register-frm").data('sid'),
                //     'eq': (length + 1),
                //     'cnt': $("[name='aff_cnt']").val(),
                // });


                callbackAjax(dataUrl, {
                    'case': 'add-affiliation',
                    'sid': $("#register-frm").data('sid'),
                    'eq': (length + 1),
                    'cnt': $("[name='aff_cnt']").val(),
                }, function(data) {
                    if(data && data.result['res'] != 'NOT'){
                        $(".aff_div:last").after(data.result['html']);

                        const updatedLength = $('.aff_div').length;
                        console.log("실제 추가된 후 개수: ", updatedLength);

                        authorListChange(updatedLength);
                    }else{
                        alert(data.result['msg']);
                    }
                });

            }

        }

        $(document).on('click', '.aff_del', function() {
            const deleteIndex = $('.aff_del').index(this) + 1; // Affiliation 1은 delete 버튼없어서 +1

            $(this).closest('.aff_div').remove();

            $('.aff_div').each(function(index, item) {
                const eq = (index + 1);
                $(item).find('h5').text('Affiliation #' + eq);
            });

            authorListChange( deleteIndex );
        });

        //저자 추가
        const addAuthor = () => {
            const target = $('.target-author');
            const length = target.length;

            if (length < _maxAddCnt) {
                // callAjax(dataUrl, {
                //     'case': 'add-author',
                //     'sid': $("#register-frm").data('sid'),
                //     'eq': (length + 1),
                //     'cnt': $("#author_cnt").val(),
                //     'affiliations_count': $('.aff_div').length,
                // });

                callbackAjax(dataUrl, {
                    'case': 'add-author',
                    'sid': $("#register-frm").data('sid'),
                    'eq': (length + 1),
                    'cnt': $("#author_cnt").val(),
                    'affiliations_count': $('.aff_div').length,
                }, function(data) {
                    if(data && data.result['res'] != 'NOT'){
                        $(".target-author:last").after(data.result['html']);

                        const $lastRow = $('.target-author:last');
                        $lastRow.find('select[name="affiliation1[]"]').trigger('change');
                    }else{
                        alert(data.result['msg']);
                    }
                });
            }
        }

        $(document).on('click', '.author_del', function() {
            $(this).closest('tr').remove();

            $('.author-eq').each(function(index, item) {
                const eq = (index + 1);
                $(item).html(eq);
            });

        });

        //순서 변경
        function move_order(el,mode)
        {
            const _target = $(el).closest("tr");
            if (mode === "down") {
                const _next = _target.next();
                if (_next.length) {
                    _target.insertAfter(_next);
                }
            } else {
                const _prev = _target.prev();
                if (_prev.length) {
                    _target.insertBefore(_prev);
                }
            }

            $('.affiliation-eq').each(function(index, item) {
                const eq = (index + 1);
                $(item).html(eq);
            });

            $('.author-eq').each(function(index, item) {
                const eq = (index + 1);
                $(item).html(eq);
            });
        }

        $(document).on('click', "[name='p_position']", function() {
            const _val = $(this).val();

            if(_val == 'Z'){
                $("#p_position_etc").prop('disabled',false);
            }else{
                $("#p_position_etc").prop('disabled',true);
                $("#p_position_etc").val('');
            }
        });

        $(document).on('click', "[name='c_position']", function() {
            const _val = $(this).val();

            if(_val == 'Z'){
                $("#c_position_etc").prop('disabled',false);
            }else{
                $("#c_position_etc").prop('disabled',true);
                $("#c_position_etc").val('');
            }
        });

        $(document).on('click', '[name="presenter"]', function() {
            const $tr = $(this).closest('tr');

            if($("#same_chk").is(":checked")) {
                $tr.find('input[name="c_author"]').prop('checked', true);
            }

            const _first = $tr.find('[name="first_name[]"]').val();
            const _last = $tr.find('[name="last_name[]"]').val();
            const _affi1 = $tr.find('[name="affiliation1[]"]').val();
            const _affi2 = $tr.find('[name="affiliation2[]"]').val();

            $("#p_first_name").val(_first);
            $("#p_last_name").val(_last);
            $("#p_affiliation1").val(_affi1);
            $("#p_affiliation2").val(_affi2);

            // [추가] Institution No.1에 해당하는 국가(Country) 연동
            if (_affi1) {
                const $targetAff = $('.aff_div').eq(_affi1 - 1);
                const $countrySelect = $targetAff.find('select[name="country[]"]');

                const countryVal = $countrySelect.val();
                const _ccode = $countrySelect.find('option:selected').data('ccode');
                const _cname = $countrySelect.find('option:selected').data('cname');

                $('[name="p_country"]').val(countryVal);
                $('[name="p_country_text"]').val(_cname);
                $('[name="p_ccode"]').val(_ccode);
            }

        });

        $(document).on('click', '[name="same_chk"]', function() {
            if($("[name='same_chk']").is(":checked")){
                //체크박스를 해제하지 않을 경우 저자 리스트에서 Corresponding Author는 선택 값을 변경할 수 없습니다.
                $("input[name='c_author']").closest('.radio-wrap').css({'pointer-events': 'none', 'opacity': '0.7'});

                $("#c_email").prop("readonly", true);
                $("#c_phone").prop("readonly", true);

                $("input[name='c_position']").closest('.radio-wrap').css({'pointer-events': 'none', 'opacity': '0.7'});

                // 체크된 presenter가 있는 행(tr)을 찾아 그 줄의 c_author를 체크합니다.
                const $targetTr = $('input[name="presenter"]:checked').closest('tr');
                $targetTr.find('input[name="c_author"]').prop('checked', true);

                const _first = $("#p_first_name").val();
                const _last = $("#p_last_name").val();
                const _affi1 = $("#p_affiliation1").val();
                const _affi2 = $("#p_affiliation2").val();
                const _country = $("#p_country").val();
                const _country_text = $("#p_country_text").val();
                const _email = $("#p_email").val();
                const _position = $("[name='p_position']:checked").val();
                const _position_etc = $("#p_position_etc").val();
                const _ccode = $("#p_ccode").val();
                const _phone = $("#p_phone").val();

                $("#c_first_name").val(_first);
                $("#c_last_name").val(_last);
                $("#c_affiliation1").val(_affi1);
                $("#c_affiliation2").val(_affi2);
                $("#c_country").val(_country);
                $("#c_country_text").val(_country_text);
                $("#c_email").val(_email);
                // $("[name='c_position']").val(_position);
                // $("#c_position_etc").val(_position_etc);
                $("#c_ccode").val(_ccode);
                $("#c_phone").val(_phone);

                if(_position) {
                    $(`input[name="c_position"][value="${_position}"]`).prop('checked', true);
                }
                if(_position === 'Z'){
                    $("#c_position_etc").prop('disabled', false).val(_position_etc);
                } else {
                    $("#c_position_etc").prop('disabled', true).val('');
                }
            }else{
                $("#c_email").prop("readonly", false);
                $("#c_phone").prop("readonly", false);
                // 라디오 버튼 클릭 활성화
                $("input[name='c_position']").closest('.radio-wrap').css({'pointer-events': 'auto', 'opacity': '1'});
                $("input[name='c_author']").closest('.radio-wrap').css({'pointer-events': 'auto', 'opacity': '1'});
            }
        });

        $(document).on('click', '[name="c_author"]', function() {
            if($("[name='same_chk']").is(":checked")){
                // 단, Co-author의 경우 발표자와 동일하다는 박스가 체크 된 경우 발표자 정보를 연동해오는 조건이 가장 최우선 반영 됩니다. (즉, Author 리스트에서 Co-author 선택과 무관)
            }else{

                const $tr = $(this).closest('tr');
                const _first = $tr.find('[name="first_name[]"]').val();
                const _last = $tr.find('[name="last_name[]"]').val();
                const _affi1 = $tr.find('[name="affiliation1[]"]').val();
                const _affi2 = $tr.find('[name="affiliation2[]"]').val();

                $("#c_first_name").val(_first);
                $("#c_last_name").val(_last);
                $("#c_affiliation1").val(_affi1);
                $("#c_affiliation2").val(_affi2);

                if (_affi1) {
                    const $targetAff = $('.aff_div').eq(_affi1 - 1);
                    const $countrySelect = $targetAff.find('select[name="country[]"]');

                    const countryVal = $countrySelect.val();
                    const _ccode = $countrySelect.find('option:selected').data('ccode');
                    const _cname = $countrySelect.find('option:selected').data('cname');

                    $('[name="c_country"]').val(countryVal);
                    $('[name="c_country_text"]').val(_cname);

                    $('[name="c_ccode"]').val(_ccode);
                }
            }

        });

        // Affiliation 1과 2 사이의 중복 옵션 비활성화 로직
        $(document).on('change', 'select[name="affiliation1[]"], select[name="affiliation2[]"]', function() {
            const $tr = $(this).closest('tr');
            const $aff1 = $tr.find('select[name="affiliation1[]"]');
            const $aff2 = $tr.find('select[name="affiliation2[]"]');

            const val1 = $aff1.val();
            const val2 = $aff2.val();

            // 모든 옵션의 disabled를 먼저 해제 (초기화)
            $aff1.find('option').prop('disabled', false);
            $aff2.find('option').prop('disabled', false);

            // Affiliation 1에서 고른 값은 Affiliation 2에서 disabled
            if (val1) {
                $aff2.find('option[value="' + val1 + '"]').prop('disabled', true);
            }

            // Affiliation 2에서 고른 값은 Affiliation 1에서 disabled
            if (val2) {
                $aff1.find('option[value="' + val2 + '"]').prop('disabled', true);
            }
        });

        // 2. 저자 리스트 변경 시 소속 박스 활성화/비활성화 제어 보강
        function authorListChange( idx ) {
            const target = $('.target-author');
            const isMoreThanTwo = (idx >= 2); // 소속이 2개 이상일 때만 2번 박스 활성화

            target.each(function(key, author) {
                const eq = key + 1;
                $(author).find('.author-eq').html(eq);

                const selects = [
                    $(author).find('select[name="affiliation1[]"]'),
                    $(author).find('select[name="affiliation2[]"]')
                ];

                selects.forEach(($select, i) => {
                    const currentVal = $select.val();
                    $select.empty();

                    if(i === 1) $select.append('<option value=""></option>');

                    for (let i = 1; i <= idx; i++) {
                        $select.append(`<option value="${i}">${i}</option>`);
                    }

                    // 기존 선택값 복구
                    if (currentVal && currentVal <= idx) {
                        $select.val(currentVal);
                    }

                    // 소속이 2개 미만이면 두 번째 박스는 무조건 잠금
                    if(i === 1) {
                        $select.prop('disabled', !isMoreThanTwo);
                        if(!isMoreThanTwo) $select.val('');
                    }
                });

                // [중요] 옵션을 새로 다 그렸으므로, 현재 선택값 기준으로 disabled 상태를 다시 동기화
                $(author).find('select[name="affiliation1[]"]').trigger('change');
            });
        }

    </script>

    <script>
        $(function () {
            tinyInit();
        });

        $(document).on('change',"[name='category']", function(){
            const _category = $(this).val();
            let _max_word = 600;

            // if(_category == 'T'){
            //     _max_word = 350;
            // }

            // $("#wordsCnt").html(_max_word);

            let ajaxData = {
                'case' : 'include-textarea',
                'category' : _category,
            };

            // 기존 TinyMCE 인스턴스 제거
            $('.tinymce').each(function () {
                const id = $(this).attr('id');
                const ed = tinymce.get(id);
                if (ed) ed.remove();
            });

            $(".textarea_div").children().remove();

            callbackAjax(dataUrl, ajaxData, function(data, error) {
                if (data && data.result['res'] != 'NOT') {
                    $(".textarea_div").append(data.result['html']);
                    tinyInit(_max_word);
                } else {
                    alert(data.result['msg']);
                }
            }, true);
        });

        function tinyInit(max_word = null)
        {
            tinymce.init({
                promotion: false,
                selector: '.tinymce', // 에디터 사용 클래스
                language: 'en',
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'charmap', 'preview',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'help', 'wordcount'
                ],
                toolbar: 'undo redo | blocks | ' +
                    'bold italic backcolor | alignleft aligncenter ' +
                    'alignright alignjustify | bullist numlist outdent indent | ' +
                    'removeformat | help',
                relative_urls: false,
                remove_script_host: false,
                images_upload_handler: function (blobInfo, success, failure) {
                    failure('Image upload is disabled.');
                },
                file_picker_types: 'file', // 이미지 선택기 제거
                setup: function(editor) {
                    editor.on('keyup', function(e) {
                        const textContent = editor.getContent({ format: 'text' });
                        const hasKorean = /[ㄱ-힣]/.test(textContent);

                        if (hasKorean) {
                            alert('Please enter English only.');
                            // 한글 제거
                            const removed = textContent.replace(/[ㄱ-힣]/g, '');
                            editor.setContent(removed);
                            return; // 이후 단어수 체크 로직은 건너뜀
                        }

                        // ===== 기존 단어수 체크 로직 시작 =====
                        const editorName = editor.getElement().getAttribute('name');
                        const lengthCheckEditor = ['objective', 'methods', 'results', 'conclusions', 'significance', 'case', 'conclusion'];
                        if (lengthCheckEditor.includes(editorName)) {
                            let tinymceVal = editor.getContent(); // HTML 내용
                            let plainText = tinymceVal.replace(/<[^>]*>?/g, "").replace(/\&nbsp;/g, ' ');

                            const editor_word = $(form).find('#editor_word');
                            const targetTinyWord = $(form).find('#' + editor.id).closest('.form-con').find('.tiny-word');

                            const currentWordCount = plainText.trim().split(/\s+/).filter(Boolean).length;
                            const maxWord = 600;

                            // 현재 에디터 단어수 표시
                            targetTinyWord.val(currentWordCount);

                            // 전체 합계 계산
                            let tinyWordCnt = 0;
                            $(form).find('.tiny-word').each(function(k, v) {
                                tinyWordCnt += parseInt($(v).val()) || 0;
                            });

                            if (tinyWordCnt == 600) {
                                alert(`The abstract body should be less than ${maxWord} words`);
                            }

                            if (tinyWordCnt > maxWord) {
                                alert(`The abstract body should be less than ${maxWord} words`);

                                // 현재 에디터에서 남길 단어 수 계산
                                const excessWord = currentWordCount - (tinyWordCnt - maxWord);

                                // 태그 유지하면서 잘라내기
                                const body = editor.getBody();
                                const walker = editor.getDoc().createTreeWalker(body, NodeFilter.SHOW_TEXT, null, false);

                                let allowedWords = excessWord;
                                let currentWords = 0;

                                while (walker.nextNode()) {
                                    const node = walker.currentNode;
                                    const words = node.nodeValue.trim().split(/\s+/).filter(Boolean);

                                    if (words.length === 0) continue;

                                    if (currentWords + words.length <= allowedWords) {
                                        currentWords += words.length;
                                    } else {
                                        const keepCount = allowedWords - currentWords;
                                        if (keepCount > 0) {
                                            node.nodeValue = words.slice(0, keepCount).join(' ') + ' ';
                                        } else {
                                            node.nodeValue = '';
                                        }
                                        // 이후 모든 텍스트 노드 초기화
                                        while (walker.nextNode()) {
                                            walker.currentNode.nodeValue = '';
                                        }
                                        break;
                                    }
                                }

                                editor.save();
                                editor.selection.setCursorLocation(editor.getBody().lastChild, 0);

                                // 다시 단어 카운트
                                const newPlainText = editor.getContent({ format: 'text' });
                                const currentWordReCount = newPlainText.trim().split(/\s+/).filter(Boolean).length;
                                targetTinyWord.val(currentWordReCount);

                                // 전체 합계 다시 계산
                                tinyWordCnt = 0;
                                $(form).find('.tiny-word').each(function(k, v) {
                                    tinyWordCnt += parseInt($(v).val()) || 0;
                                });
                            }

                            editor_word.val(tinyWordCnt);
                            $("#editor_word_text").text(tinyWordCnt);
                        }
                        // ===== 기존 단어수 체크 로직 끝 =====
                    });
                }
            });
        }


        $(document).on('keyup', '#captcha_input', function() {
            const _captcha_input = $(this).val();
            callNoneSpinnerAjax(dataUrl, {
                'case': 'captcha-compare',
                'captcha_input': _captcha_input,
            });
        });

        $(document).on('submit', form, function() {

            if ( $("[name='category']:checked").length < 1  ) {
                alert('Please choose Category.');
                $("[name='category']").focus();
                return false;
            }
            if ( $("[name='type']:checked").length < 1  ) {
                alert('Please choose Presentation Type.');
                $("[name='type']").focus();
                return false;
            }
            if ( $("[name='classification']:checked").length < 1  ) {
                alert('Please choose preferred classification of your abstract.');
                $("[name='classification']").focus();
                return false;
            }
            if ( isEmpty( $("[name='title']").val() ) ) {
                alert('Please enter Abstract Title.');
                $("[name='title']").focus();
                return false;
            }

            //country
            let countryInvalid = false;
            $('[name="country[]"]').each(function () {
                const $select = $(this);

                if ($select.is(':visible') && $select.val().trim() === '') {
                    countryInvalid = true;
                    $select.focus();
                }
            });
            if( countryInvalid ){
                alert("Please select Country");
                return false; // break
            }

            //department
            let departmentInvalid = false;
            $('[name="department[]"]').each(function () {
                const $select = $(this);

                if ($select.is(':visible') && $select.val().trim() === '') {
                    departmentInvalid = true;
                    $select.focus();

                }
            });
            if( departmentInvalid ){
                alert("Please enter Department");
                return false; // break
            }

            //city
            let cityInvalid = false;
            $('[name="city[]"]').each(function () {
                const $select = $(this);

                if ($select.is(':visible') && $select.val().trim() === '') {
                    cityInvalid = true;
                    $select.focus();

                }
            });
            if( cityInvalid ){
                alert("Please enter City");
                return false; // break
            }

            // affiliation
            let affiInvalid = false;
            $('[name="affi[]"]').each(function () {
                const $select = $(this);

                if ($select.is(':visible') && $select.val().trim() === '') {
                    affiInvalid = true;
                    $select.focus();

                }
            });
            if( affiInvalid ){
                alert("Please enter Affiliation");
                return false; // break
            }

            // first_name
            let first_nameInvalid = false;
            $('[name="first_name[]"]').each(function () {
                const $select = $(this);

                if ($select.is(':visible') && $select.val().trim() === '') {
                    first_nameInvalid = true;
                    $select.focus();

                }
            });
            if( first_nameInvalid ){
                alert("Please enter First Name");
                return false; // break
            }
            // last_name
            let last_nameInvalid = false;
            $('[name="last_name[]"]').each(function () {
                const $select = $(this);

                if ($select.is(':visible') && $select.val().trim() === '') {
                    last_nameInvalid = true;
                    $select.focus();

                }
            });
            if( last_nameInvalid ){
                alert("Please enter Last Name");
                return false; // break
            }

            //Institution No
            let affiliationValid = false; // 둘 중 하나라도 선택되면 true
            $('select[name="affiliation1[]"], select[name="affiliation2[]"]').each(function () {
                const $select = $(this);
                const value = $select.val();

                if ($select.is(':visible') && !$select.prop('disabled') && value && value.length > 0) {
                    affiliationValid = true;
                    return false;
                }
            });

            if (!affiliationValid) {
                alert("Please select at least one Institution No.");
                $('select[name="affiliation1[]"]').first().focus();
                return false;
            }

            //발표자체크
            if ($("[name='presenter']:checked").length < 1){
                alert("Please choose Presentation Author");
                return false;
            }

            //공저자체크
            if ($("[name='c_author']:checked").length < 1){
                alert("Please choose Corresponding Author");
                return false;
            }

            if ( isEmpty( $("[name='p_email']").val() ) ) {
                alert('Please enter Presenting Author E-mail.');
                $("[name='p_email']").focus();
                return false;
            }
            if ($("[name='p_position']:checked").length < 1){
                alert("Please choose Presenting Author Position");
                return false;
            }
            if($("[name='p_position']:checked").val() == 'Z'){
                if ( isEmpty( $("[name='p_position_etc']").val() ) ) {
                    alert("Please enter PresentingAuthor Position Others");
                    return false;
                }
            }
            if ( isEmpty( $("[name='p_phone']").val() ) ) {
                alert('Please enter Presenting Author Mobile.');
                $("[name='p_phone']").focus();
                return false;
            }

            if ( isEmpty( $("[name='c_email']").val() ) ) {
                alert('Please enter Corresponding Author E-mail.');
                $("[name='c_email']").focus();
                return false;
            }
            if ($("[name='c_position']:checked").length < 1){
                alert("Please choose Corresponding Author Position");
                return false;
            }
            if($("[name='c_position']:checked").val() == 'Z'){
                if ( isEmpty( $("[name='c_position_etc']").val() ) ) {
                    alert("Please enter Corresponding Author Position Others");
                    return false;
                }
            }
            if ( isEmpty( $("[name='c_phone']").val() ) ) {
                alert('Please enter Corresponding Author Mobile.');
                $("[name='c_phone']").focus();
                return false;
            }

            let tinyInvalid = false;
            $('.tinymce').each(function () {
                const id = $(this).attr('id');
                const ed = tinymce.get(id);
                const val = ed.getContent();

                if (isEmpty(val)) {
                    tinyInvalid = true;
                    alert(`Please enter ${id}.`);
                    return false;
                }

                const textVal = ed.getContent({format: 'text'}).trim();
                const invalidChars = hancheck(textVal);

                if (invalidChars) {
                    tinyInvalid = true;

                    // 2. 중복된 글자 제거 (예: '가'를 여러 번 써도 한 번만 표시)
                    const uniqueChars = [...new Set(invalidChars)].join(', ');

                    alert(`The following characters are not allowed: [ ${uniqueChars} ]\n\nPlease use only English and allowed symbols.`);
                    ed.focus();
                    return false;
                }
            });

            if(tinyInvalid){
                return false;
            }

            //300단어 이상 입력시 : The abstract should be less than 300 words.

            if ( isEmpty($("#keyword1").val()) && isEmpty($("#keyword2").val()) && isEmpty($("#keyword3").val()) && isEmpty($("#keyword4").val()) && isEmpty($("#keyword5").val()) && isEmpty($("#keyword6").val()) ) {
                alert('Please enter Keywords.');
                $("#keyword1").focus();
                return false;
            }


            if ($("[name='agree']:checked").length < 1){
                alert("Please choose the abstract contains information");
                return false;
            }

            //캡챠
            @if(checkUrl() != 'admin')
            if (isEmpty($("#captcha_input").val())) {
                alert('Please enter Security Check.');
                $("#captcha_input").focus();
                return false;
            }
            if ( $("#captcha_input").data('chk') == 'N' ) {
                alert('Please check Security Check.');
                $("#captcha_input").focus();
                return false;
            }
            @endif

            boardSubmit();
        });

    </script>
@endsection