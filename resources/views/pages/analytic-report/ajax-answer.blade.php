
    <select class="form-control search-select" name="search_answer" style="border: 1px solid #cccccc; margin-top: 3px;" required="">

        @if(isset($question_info) && !empty($question_info))
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_1)) ? 'selected' : ''}} value="{{$question_info->question_option_1}}">{{$question_info->question_option_1}}</option>
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_2)) ? 'selected' : ''}} value="{{$question_info->question_option_2}}">{{$question_info->question_option_2}}</option>
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_3)) ? 'selected' : ''}} value="{{$question_info->question_option_3}}">{{$question_info->question_option_3}}</option>
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_4)) ? 'selected' : ''}} value="{{$question_info->question_option_4}}">{{$question_info->question_option_4}}</option>
        @endif
        
    </select>
