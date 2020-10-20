<div class="col-md-3">
    <div class="form-group has-feedback ">
        <label for="search_from">
            <strong>Search by Question : </strong>
        </label>
        <select class="form-control search-select" name="search_question_id" style="border: 1px solid #cccccc; margin-top: 3px;" required="">

            @if(!empty($question_info) && count($question_info) > 0)
            @foreach($question_info as $key => $list)
                <option {{(isset($_GET['search_question_id']) && ($_GET['search_question_id'] == $list->id)) ? 'selected' : ''}} value="{{$list->id}}">{{$list->question_title}}</option>
            @endforeach
            @endif
        </select>
    </div>
</div>