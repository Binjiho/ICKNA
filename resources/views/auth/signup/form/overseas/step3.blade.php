<fieldset>
    <legend class="hide">Sign-Up</legend>
    <div class="sub-tit-wrap">
        <h4 class="sub-tit font-sebang">Personal Information</h4>
    </div>
    <div class="write-wrap">
        <ul>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Country</div>
                <div class="form-con">
                    {{ $userConfig['country'][$user->country ?? '']['cn'] ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> ID (Email)</div>
                <div class="form-con">
                    {{ $user->user_id ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Name</div>
                <div class="form-con">
                    {{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Title</div>
                <div class="form-con">
                    {{ $userConfig['title'][$user->title ?? ''] ?? '' }}
                    @if( ($user->title ?? '') == 'Z' )
                        ({{ $user->title_etc ?? '' }})
                    @endif
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Department</div>
                <div class="form-con">
                    {{ $user->department ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Affiliation</div>
                <div class="form-con">
                    {{ $user->affiliation ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Mobile</div>
                <div class="form-con">
                    +{{ $userConfig['country'][$user->country ?? '']['cnum'] ?? '' }} {{ $user->mobile ?? '' }}
                </div>
            </li>
        </ul>
    </div>

</fieldset>