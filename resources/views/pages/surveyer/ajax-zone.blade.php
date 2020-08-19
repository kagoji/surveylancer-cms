<div class="form-group">
    <label class="col-sm-3 control-label">
        <strong>Surveyor Zone</strong>
        <span class="symbol required" aria-required="true"></span>
    </label>
    <div class="col-sm-4">
        <select id="form-field-select-3" class="form-control search-select"
                name="surveyer_zone" style="border: 1px solid #cccccc;">

            @if(!empty($zone_info))
            @foreach($zone_info as $key =>$list)
                <option value="{{$list->zone_name}}">{{$list->zone_name}}</option>
            @endforeach
            @endif

        </select>
    </div>
</div>