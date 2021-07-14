<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
        &times;
    </button>
    <h4 class="modal-title">Campaign Details</h4>
</div>
<div class="modal-body">
    <div class="row">
        <div class="col-md-12">

	        <table class="table table-bordered table-hover" id="sample-table-1">
	            <thead>

		            <tr>
		                <th>Campaign Title</th>
		                <th>{{isset($campaign_info->campaign_title)? $campaign_info->campaign_title : ''}}</th>
		            </tr>

		            <tr>
		                <th>Requester Name</th>
		                <th>{{isset($campaign_info->campaign_requester_name)? $campaign_info->campaign_requester_name : ''}}</th>
		            </tr>

		            <tr>
		                <th>Requester Mobile</th>
		                <th>{{isset($campaign_info->campaign_requester_mobile)? $campaign_info->campaign_requester_mobile : ''}}</th>
		            </tr>

		            <tr>
		                <th>Start Date</th>
		                <th>{{isset($campaign_info->campaign_start_date)? $campaign_info->campaign_start_date : ''}}</th>
		            </tr>

		            <tr>
		                <th>End Date</th>
		                <th>{{isset($campaign_info->campaign_end_date)? $campaign_info->campaign_end_date : ''}}</th>
		            </tr>

		            <tr>
		                <th>Total Cost</th>
		                <th>{{isset($campaign_info->campaign_total_cost)? $campaign_info->campaign_total_cost.' Tk' : ''}}</th>
		            </tr>

		            <tr>
		                <th>Target User</th>
		                <th>{{isset($campaign_info->campaign_target_user)? $campaign_info->campaign_target_user : ''}}</th>
		            </tr>

		            <tr>
		                <th>Only For Kiosk</th>
		                <th>{{isset($campaign_info->is_kiosk) && ($campaign_info->is_kiosk == 1) ? 'Yes' : 'No'}}</th>
		            </tr>

		            <tr>
		                <th>Free Survey</th>
		                <th>{{isset($campaign_info->is_hidden_campaign) && ($campaign_info->is_hidden_campaign == 1) ? 'Yes' : 'No'}}</th>
		            </tr>
		           	<tr>
		                <th>Campaign URL</th>
		                <th>
		                	@php
		                		$is_hidden_campaign = isset($campaign_info->is_hidden_campaign) && ($campaign_info->is_hidden_campaign == 1) ? 'Yes' : 'No';
		                		$campaign_id=base64_encode('maz_'.$campaign_info->id);
		                	@endphp
	                		@if($is_hidden_campaign == 'Yes')
	                			<a href="http://beta.surveylancer.com/question/classified/{{$campaign_id}}">http://beta.surveylancer.com/question/classified/{{$campaign_id}}</a>
	                		@endif
		                </th>
		            </tr>
		            <tr>
		                <th>Campaign Description</th>
		                <th>{{isset($campaign_info->campaign_description)? $campaign_info->campaign_description : ''}}</th>
		            </tr>

	            </thead>
	        </table>
        </div>

    </div>
</div>
<div class="modal-footer">
    <button type="button" data-dismiss="modal" class="btn btn-light-grey">
        Close
    </button>
</div>