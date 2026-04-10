<tr class="target-author" data-sid="">
    <input type="hidden" name="author_ord[]" value="{{ ($eq ?? 1) }}">
    <td class="author-eq">{{ ($eq ?? 1) }}</td>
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

        <select name="affiliation2[]" id="affiliation2_{{ ($eq ?? 1) }}" class="form-item w-40p" {{ $affiliations_count > 1 ? '' : 'disabled'}}>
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
        @if( ( ($eq ?? 1) != 0 ) )
            <a href="javascript:;" onclick="move_order(this,'up');" class="btn btn-arrow up"></a>
        @endif
        <a href="javascript:;" onclick="move_order(this,'down');" class="btn btn-arrow down"></a>
        @if( ( ($eq ?? 1) != 0 ) )
            <a href="javascript:;" class="btn btn-arrow delete author_del"></a>
        @endif
    </td>
</tr>