<!DOCTYPE html>
<html xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office"
  xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv=Content-Type content="text/html; charset=windows-1252">
    <meta name=ProgId content=Excel.Sheet>
    <meta name=Generator content="Microsoft Excel 15">
    <title>Document</title>
</head>

<body>

    <table class="table bestcrickterTable" cellpadding="0" cellspacing="0" style="width: 511px; margin-bottom: 40px;">
        <tr>
            <th colspan="3" style="
                    padding-top: 1px;
                    padding-right: 1px;
                    padding-left: 1px;
                    color: black;
                    font-size: 11.0pt;
                    font-weight: 400;
                    font-style: normal;
                    text-decoration: none;
                    font-family: Calibri, sans-serif;
                    text-align: general;
                    vertical-align: bottom;
                    border: none;
                    white-space: nowrap;
                    color: #9C6500;
                    font-size: 12.0pt;
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    border-top: .5pt solid windowtext;
                    border-right: none;
                    border-bottom: none;
                    border-left: .5pt solid windowtext;
                    background: #FFEB9C;
                    border-right: .5pt solid black;
                ">{{isset($data['campaign_info']->campaign_title)? $data['campaign_info']->campaign_title : ''}}</th>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                font-weight: 700;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                Report Date
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                font-weight: 700;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;">
                {{--{{isset($report_date)? $report_date : ''}}--}}
                {{isset($data['report_date'])? $data['report_date'] : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                Start Date
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;">
                {{isset($data['campaign_info']->campaign_start_date)? $data['campaign_info']->campaign_start_date : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                End Date
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;">
                {{isset($data['campaign_info']->campaign_end_date)? $data['campaign_info']->campaign_end_date : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                Target Participant
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                ">
                {{isset($data['campaign_info']->campaign_target_user)? $data['campaign_info']->campaign_target_user : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                <b><u>Participant Details </u></b>
            </td>
            <td style="
                color: black;
                font-size: 14px;
                font-family: Calibri, sans-serif;
                vertical-align: middle;
                border: none;
                white-space: nowrap;                
                font-weight: 400;
                text-align:  right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                padding: 5px 20px;
                ">

            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                Verified User
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                ">
                @php
                	$authorised_participate = (isset($data['total_participate'])? $data['total_participate'] : 0) - (isset($data['total_anonymous_participate'])? $data['total_anonymous_participate'] : 0)
                @endphp
                {{isset($authorised_participate)? $authorised_participate : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                Anonymous User
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                ">
                {{isset($data['total_anonymous_participate'])? $data['total_anonymous_participate'] : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 700;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                width: 300px;
                border-bottom: none;
                border-left: .5pt solid windowtext;
                border-bottom: .5pt solid windowtext;">
                Total Participant
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                font-weight: 700;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                border-bottom: .5pt solid windowtext;
                ">
                {{isset($data['total_participate'])? $data['total_participate'] : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                border-left: none;
                width: 108px;
                border-bottom: .5pt solid windowtext;">&nbsp;</td>
        </tr>
    </table>


    <table cellpadding="0" cellspacing="0" style="width: 511px;" class="table QuestionnaireTable">
        <tr>
            <td style="
                    padding-top: 1px;
                    padding-right: 1px;
                    padding-left: 1px;
                    color: black;
                    font-size: 11.0pt;
                    font-weight: 400;
                    font-style: normal;
                    text-decoration: none;
                    font-family: Calibri, sans-serif;
                    text-align: general;
                    vertical-align: bottom;
                    border: none;
                    white-space: nowrap;                
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    background: #FDE9D9;
                ">Questionnaire</td>
            <td colspan="2" style="
                    padding-top: 1px;
                    padding-right: 1px;
                    padding-left: 1px;
                    color: black;
                    font-size: 11.0pt;
                    font-weight: 400;
                    font-style: normal;
                    text-decoration: none;
                    font-family: Calibri, sans-serif;
                    text-align: general;
                    vertical-align: bottom;
                    border: none;
                    white-space: nowrap;                
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    background: #FDE9D9;
                ">Score</td>
        </tr>


			@if(!empty($data['question_details_info']))
			    @foreach ($data['question_details_info'] as $key => $value)

			        <tr>
			            <td style="
			                    padding-top: 1px;
			                    padding-right: 1px;
			                    padding-left: 1px;
			                    color: black;
			                    font-size: 11.0pt;
			                    font-weight: 400;
			                    font-style: normal;
			                    text-decoration: none;
			                    font-family: Calibri, sans-serif;
			                    text-align: general;
			                    vertical-align: bottom;
			                    border: none;
			                    white-space: nowrap;
			                    font-weight: 700;
			                    background: #EEECE1;
			                ">
			                {{$key+1}}. {{isset($value['question_title'])? $value['question_title'] : ''}}
			            </td>
			            <td style="
			                    padding-top: 1px;
			                    padding-right: 1px;
			                    padding-left: 1px;
			                    color: black;
			                    font-size: 11.0pt;
			                    font-weight: 400;
			                    font-style: normal;
			                    text-decoration: none;
			                    font-family: Calibri, sans-serif;
			                    text-align: general;
			                    vertical-align: bottom;
			                    border: none;
			                    white-space: nowrap;
			                    text-align: center;
			                ">
			                @if($key == 0)
				            	In Number
			            	@else
			            		&nbsp;
			            	@endif
				        </td>
			            <td style="   
			                    padding-top: 1px;
			                    padding-right: 1px;
			                    padding-left: 1px;
			                    color: black;
			                    font-size: 11.0pt;
			                    font-weight: 400;
			                    font-style: normal;
			                    text-decoration: none;
			                    font-family: Calibri, sans-serif;
			                    text-align: general;
			                    vertical-align: bottom;
			                    border: none;
			                    white-space: nowrap;
			                    text-align: center;
			                            ">
			                @if($key == 0)
				            	In Percentage
			            	@else
			            		&nbsp;
			            	@endif
			            </td>
			        </tr>

                    @if(!empty($value['question_option_1']))
    			        <tr>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    border-top: .5pt solid windowtext;
    			                    border-right: none;
    			                    border-bottom: none;
    			                    border-left: .5pt solid windowtext;
    			                    background: #DCE6F1;
    			                ">
    			                {{isset($value['question_option_1'])? $value['question_option_1'] : ''}}
    			            </td>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    font-weight: 700;
    			                    text-align: center;
    			                    border-top: .5pt solid windowtext;
    			                    border-right: .5pt solid windowtext;
    			                    border-bottom: none;
    			                    border-left: .5pt solid windowtext;
    			                    background: #DCE6F1;
    			                ">{{isset($value['question_answer_option_1'])? $value['question_answer_option_1'] : ''}}</td>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    text-align: center;
    			                    border-top: .5pt solid windowtext;
    			                    border-right: .5pt solid windowtext;
    			                    border-bottom: none;
    			                    background: #DCE6F1;
    			                    "> {{isset($value['option_1_percent'])? $value['option_1_percent'] : ''}}%</td>
    			        </tr>
                    @endif

                    @if(!empty($value['question_option_2']))
    			        <tr>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    border-right: none;
    			                    border-bottom: none;
    			                    border-left: .5pt solid windowtext;
    			                    background: #fff;
    			                ">
    			                {{isset($value['question_option_2'])? $value['question_option_2'] : ''}}
    			            </td>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    font-weight: 700;
    			                    text-align: center;
    			                    border-right: .5pt solid windowtext;
    			                    border-bottom: none;
    			                    border-left: .5pt solid windowtext;
    			                    background: #fff;
    			                ">{{isset($value['question_answer_option_2'])? $value['question_answer_option_2'] : ''}}</td>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    text-align: center;
    			                    border-right: .5pt solid windowtext;
    			                    border-bottom: none;
    			                    background: #fff;
    			                    "> {{isset($value['option_2_percent'])? $value['option_2_percent'] : ''}}%</td>
    			        </tr>
                    @endif

                    @if(!empty($value['question_option_3']))
    			        <tr>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    border-right: none;
    			                    border-bottom: none;
    			                    border-left: .5pt solid windowtext;
    			                    background: #DCE6F1;
    			                ">
    			                {{isset($value['question_option_3'])? $value['question_option_3'] : ''}}
    			            </td>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    font-weight: 700;
    			                    text-align: center;
    			                    border-right: .5pt solid windowtext;
    			                    border-bottom: none;
    			                    border-left: .5pt solid windowtext;
    			                    background: #DCE6F1;
    			                ">{{isset($value['question_answer_option_3'])? $value['question_answer_option_3'] : ''}}</td>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    text-align: center;
    			                    border-right: .5pt solid windowtext;
    			                    border-bottom: none;
    			                    background: #DCE6F1;
    			                    "> {{isset($value['option_3_percent'])? $value['option_3_percent'] : ''}}%</td>
    			        </tr>
                    @endif

                    @if(!empty($value['question_option_4']))
    			        <tr>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    border-right: none;
    			                    border-bottom: none;
    			                    border-left: .5pt solid windowtext;
    			                    background: #fff;
    			                ">
    			                {{isset($value['question_option_4'])? $value['question_option_4'] : ''}}
    			            </td>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    font-weight: 700;
    			                    text-align: center;
    			                    border-right: .5pt solid windowtext;
    			                    border-bottom: none;
    			                    border-left: .5pt solid windowtext;
    			                    background: #fff;
    			                ">{{isset($value['question_answer_option_4'])? $value['question_answer_option_4'] : ''}}</td>
    			            <td style="
    			                    padding-top: 1px;
    			                    padding-right: 1px;
    			                    padding-left: 1px;
    			                    color: black;
    			                    font-size: 11.0pt;
    			                    font-weight: 400;
    			                    font-style: normal;
    			                    text-decoration: none;
    			                    font-family: Calibri, sans-serif;
    			                    text-align: general;
    			                    vertical-align: bottom;
    			                    border: none;
    			                    white-space: nowrap;
    			                    text-align: center;
    			                    border-right: .5pt solid windowtext;
    			                    border-bottom: none;
    			                    background: #fff;
    			                "> {{isset($value['option_4_percent'])? $value['option_4_percent'] : ''}}%</td>
    			        </tr>
                    @endif

			         @if(!empty($value['question_text_value']))
				        <tr>
				            <td style="
				                    padding-top: 1px;
				                    padding-right: 1px;
				                    padding-left: 1px;
				                    color: black;
				                    font-size: 11.0pt;
				                    font-weight: 400;
				                    font-style: normal;
				                    text-decoration: none;
				                    font-family: Calibri, sans-serif;
				                    text-align: general;
				                    vertical-align: bottom;
				                    border: none;
				                    white-space: nowrap;
				                    border-right: none;
				                    border-left: .5pt solid windowtext;
				                    border-bottom: .5pt solid windowtext; 
				                    background: #DCE6F1;
				                ">
				                {{isset($value['question_text_value'])? $value['question_text_value'] : ''}}
				            </td>
				            <td style="
				                    padding-top: 1px;
				                    padding-right: 1px;
				                    padding-left: 1px;
				                    color: black;
				                    font-size: 11.0pt;
				                    font-weight: 400;
				                    font-style: normal;
				                    text-decoration: none;
				                    font-family: Calibri, sans-serif;
				                    text-align: general;
				                    vertical-align: bottom;
				                    border: none;
				                    white-space: nowrap;
				                    font-weight: 700;
				                    text-align: center;
				                    border-right: .5pt solid windowtext;
				                    border-bottom: .5pt solid windowtext;    
				                    border-left: .5pt solid windowtext;
				                    background: #DCE6F1;
				                ">{{isset($value['question_answer_text_value'])? $value['question_answer_text_value'] : ''}}</td>
				            <td style="
				                    padding-top: 1px;
				                    padding-right: 1px;
				                    padding-left: 1px;
				                    color: black;
				                    font-size: 11.0pt;
				                    font-weight: 400;
				                    font-style: normal;
				                    text-decoration: none;
				                    font-family: Calibri, sans-serif;
				                    text-align: general;
				                    vertical-align: bottom;
				                    border: none;
				                    white-space: nowrap;
				                    text-align: center;
				                    border-right: .5pt solid windowtext;
				                    border-bottom: .5pt solid windowtext;
				                    background: #DCE6F1;
				                "> {{isset($value['optional_percent'])? $value['optional_percent'] : ''}}%</td>
				        </tr>
			        @endif


				@endforeach
			@endif


    </table>



</body>

</html>
