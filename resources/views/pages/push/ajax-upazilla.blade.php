<div class="form-group">
<label class="control-label">
    <strong>Participate Upazilla</strong>
    <span class="symbol required" aria-required="true"></span>
</label>

<select id="form-field-select-3" class="form-control search-select"
        name="upazilla">
    <option value="all">&nbsp;All</option>

    @if(!empty($upazillas))
        @foreach($upazillas as $key =>$list)
            <option value="{{$list}}">{{$list}}</option>
        @endforeach
    @endif

</select>
</div>