<ul class="row profilestat">
    <li class="col-md-4 col-6">
        <div class="inbox"> <i class="fa fa-clock-o" aria-hidden="true"></i>
            <h6><a href="{{route('posted.jobs')}}">{{Auth::guard('school')->user()->countOpenJobs()}}</a></h6>
            <strong>{{__('Open Jobs')}}</strong> </div>
    </li>
    <li class="col-md-4 col-6">
        <div class="inbox"> <i class="fa fa-user-o" aria-hidden="true"></i>
            <h6><a href="{{route('school.followers')}}">{{Auth::guard('school')->user()->countFollowers()}}</a></h6>
            <strong>{{__('Followers')}}</strong> </div>
    </li>
    {{-- <li class="col-md-4 col-6">
        <div class="inbox"> <i class="fa fa-envelope-o" aria-hidden="true"></i>
            <h6><a href="{{route('school.messages')}}">{{Auth::guard('school')->user()->countSchoolMessages()}}</a></h6>
            <strong>{{__('Messages')}}</strong> </div>
    </li> --}}
</ul>