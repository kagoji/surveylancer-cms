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
            <th colspan="5" style="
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
                ">User Perticipate List</th>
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
                    border: 1px solid;
                    white-space: nowrap;
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    background: #FDE9D9;
                ">Campaign Name</td>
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
                    border: 1px solid;
                    white-space: nowrap;                
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    background: #FDE9D9;
                ">Surveyor Number</td>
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
                    border: 1px solid;
                    white-space: nowrap;
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    background: #FDE9D9;
                ">Participate Mobile</td>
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
                    border: 1px solid;
                    white-space: nowrap;
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    background: #FDE9D9;
                ">Participate District</td>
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
                    border: 1px solid;
                    white-space: nowrap;
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    background: #FDE9D9;
                ">Participate Zone</td>
        </tr>
			@if(!empty($data['all_content']))
			    @foreach ($data['all_content'] as $key => $value)
			        <tr>
			            <td>
			                {{isset($value->participate_campaign_name)? $value->participate_campaign_name : ''}}
			            </td>
			            <td>
                            {{isset($value->participate_campaign_name)? $value->campaign_participate_surveyer_mobile : ''}}
				        </td>
			            <td>
                            {{isset($value->participate_campaign_name)? $value->campaign_participate_mobile : ''}}
			            </td>
                        <td>
                            {{isset($value->participate_campaign_name)? $value->campaign_participate_district : ''}}
			            </td>
                        <td>
                            {{isset($value->participate_campaign_name)? $value->campaign_participate_zone : ''}}
			            </td>
			        </tr>
				@endforeach
			@endif
    </table>

</body>

</html>
