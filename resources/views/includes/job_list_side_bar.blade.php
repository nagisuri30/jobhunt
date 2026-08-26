<div class="col-md-3 col-sm-6"> 
	<div class="jobreqbtn">
	@if (Request::get('search') != '' || Request::get('functional_area_id') != '' || Request::get('country_id') != ''|| Request::get('state_id') != '' || Request::get('city_id') != ''|| Request::get('city_id') != '')
	<a class="btn btn-job-alert" href="javascript:;">
		<i class="fa fa-bell" style="font-size:1.125rem;"></i> {{__('Save Job Alert')}} </a>
	@else
	<a class="btn btn-job-alert-disabled" disabled href="javascript:;">
		<i class="fa fa-bell" style="font-size:1.125rem;"></i> {{__('Save Job Alert')}}</a>
	@endif
	
	
	@if(Auth::guard('school')->check())
	<a href="{{ route('post.job') }}" class="btn"><i class="fa fa-file-text" aria-hidden="true"></i> {{__('Post Job')}}</a>
	@else
	<a href="{{url('my-profile#cvs')}}" class="btn"><i class="fa fa-file-text" aria-hidden="true"></i> {{__('Upload Your Resume')}}</a>
	@endif
	</div>
    <!-- Side Bar start -->
    <div class="sidebar">
        <input type="hidden" name="search" value="{{Request::get('search', '')}}"/>

        <!-- Jobs By State -->
        <div class="widget">
            <h4 class="widget-title">{{__('Jobs By State')}}</h4>
            <ul class="optionlist view_more_ul">
                @if(isset($stateIdsArray) && count($stateIdsArray))
                @foreach($stateIdsArray as $key=>$state_id)
                @php
                $state = App\State::where('state_id','=',$state_id)->lang()->active()->first();			  
                @endphp
                @if(null !== $state)
                @php
                $checked = (in_array($state->state_id, Request::get('state_id', array())))? 'checked="checked"':'';
                @endphp
                <li>
                    <input type="checkbox" name="state_id[]" id="state_{{$state->state_id}}" value="{{$state->state_id}}" {{$checked}}>
                    <label for="state_{{$state->state_id}}"></label>
                    {{$state->state}} <span>{{App\Job::countNumJobs('state_id', $state->state_id)}}</span> </li>
                @endif
                @endforeach
                @endif
            </ul>
            <span class="text text-primary view_more hide_vm">{{__('View More')}}</span> </div>
        <!-- Jobs By State end--> 


        <!-- Jobs By City -->
        <div class="widget">
            <h4 class="widget-title">{{__('Jobs By City')}}</h4>
            <ul class="optionlist view_more_ul">
                @if(isset($cityIdsArray) && count($cityIdsArray))
                @foreach($cityIdsArray as $key=>$city_id)
                @php
                $city = App\City::where('city_id','=',$city_id)->lang()->active()->first();			  
                @endphp
                @if(null !== $city)
                @php
                $checked = (in_array($city->city_id, Request::get('city_id', array())))? 'checked="checked"':'';
                @endphp
                <li>
                    <input type="checkbox" name="city_id[]" id="city_{{$city->city_id}}" value="{{$city->city_id}}" {{$checked}}>
                    <label for="city_{{$city->city_id}}"></label>
                    {{$city->city}} <span>{{App\Job::countNumJobs('city_id', $city->city_id)}}</span> </li>
                @endif
                @endforeach
                @endif
            </ul>
            <span class="text text-primary view_more hide_vm">{{__('View More')}}</span> </div>
        <!-- Jobs By City end--> 

        <div class="widget">
            <h4 class="widget-title">{{__('Jobs By Subject')}}</h4>
            <ul class="optionlist view_more_ul">
                @if(isset($functionalAreaIdsArray) && count($functionalAreaIdsArray))
                @foreach($functionalAreaIdsArray as $key=>$functional_area_id)
                @php
                $functionalArea = App\FunctionalArea::where('functional_area_id','=',$functional_area_id)->lang()->active()->first();
                @endphp
                @if(null !== $functionalArea)
                @php
                $checked = (in_array($functionalArea->functional_area_id, Request::get('functional_area_id', array())))? 'checked="checked"':'';
                @endphp
                <li>
                    <input type="checkbox" name="functional_area_id[]" id="functional_area_id_{{$functionalArea->functional_area_id}}" value="{{$functionalArea->functional_area_id}}" {{$checked}}>
                    <label for="functional_area_id_{{$functionalArea->functional_area_id}}"></label>
                    {{$functionalArea->functional_area}} <span>{{App\Job::countNumJobs('functional_area_id', $functionalArea->functional_area_id)}}</span>
                </li>                
                @endif
                @endforeach
                @endif

            </ul>
            <!-- title end --> 
            <span class="text text-primary view_more hide_vm">{{__('View More')}}</span> </div>


        <!-- Top schools -->
        <div class="widget">
            <h4 class="widget-title">{{__('Jobs By School')}}</h4>
            <ul class="optionlist view_more_ul">
                @if(isset($schoolIdsArray) && count($schoolIdsArray))
                @foreach($schoolIdsArray as $key=>$school_id)
                @php
                $school = App\School::where('id','=',$school_id)->active()->first();
                @endphp
                @if(null !== $school)
                @php
                $checked = (in_array($school->id, Request::get('school_id', array())))? 'checked="checked"':'';
                @endphp
                <li>
                    <input type="checkbox" name="school_id[]" id="school_{{$school->id}}" value="{{$school->id}}" {{$checked}}>
                    <label for="school_{{$school->id}}"></label>
                    {{$school->name}} <span>{{App\Job::countNumJobs('school_id', $school->id)}}</span> 
                </li>
                @endif
                @endforeach
                @endif
            </ul>
            <span class="text text-primary view_more hide_vm">{{__('View More')}}</span> </div>
        <!-- Top schools end --> 

        <!-- Side Bar end --> 
    </div>
</div>