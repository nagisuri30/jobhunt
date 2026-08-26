<div class="col-md-3 col-sm-4">
	<div class="usernavwrap">
    <ul class="usernavdash">
        <li class="{{ Request::url() == route('school.home') ? 'active' : '' }}"><a href="{{route('school.home')}}"><i class="fa fa-tachometer" aria-hidden="true"></i> {{__('Dashboard')}}</a></li>
        <li class="{{ Request::url() == route('school.profile') ? 'active' : '' }}"><a href="{{ route('school.profile') }}"><i class="fa fa-pencil" aria-hidden="true"></i> {{__('Edit Profile')}}</a></li>
        <li><a href="{{ route('school.detail', Auth::guard('school')->user()->slug) }}"><i class="fa fa-user" aria-hidden="true"></i> {{__('School Public Profile')}}</a></li>
        <li class="{{ Request::url() == route('post.job') ? 'active' : '' }}"><a href="{{ route('post.job') }}"><i class="fa fa-desktop" aria-hidden="true"></i> {{__('Post Job')}}</a></li>
        <li class="{{ Request::url() == route('posted.jobs') ? 'active' : '' }}"><a href="{{ route('posted.jobs') }}"><i class="fa fa-black-tie" aria-hidden="true"></i> {{__('School Jobs')}}</a></li>

        <!-- <li class="{{ Request::url() == route('school.packages') ? 'active' : '' }}"><a href="{{ route('school.packages') }}"><i class="fa fa-user" aria-hidden="true"></i> {{__('CV Search Packages')}}</a></li> -->
        
        <li class="{{ Request::url() == route('school.unloced-users') ? 'active' : '' }}"><a href="{{ route('school.unloced-users') }}"><i class="fa fa-user" aria-hidden="true"></i> {{__('Unlocked Users')}}</a></li>

        <li class="{{ Request::url() == route('school.messages') ? 'active' : '' }}"><a href="{{route('school.messages')}}"><i class="fa fa-envelope-o" aria-hidden="true"></i> {{__('School Messages')}}</a></li>
        <li class="{{ Request::url() == route('school.followers') ? 'active' : '' }}"><a href="{{route('school.followers')}}"><i class="fa fa-users" aria-hidden="true"></i> {{__('School Followers')}}</a></li>
        <li><a href="{{ route('school.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-sign-out" aria-hidden="true"></i> {{__('Logout')}}</a>
            <form id="logout-form" action="{{ route('school.logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form>
        </li>
    </ul>
	</div>
    <div class="row">
        <div class="col-md-12">{!! $siteSetting->dashboard_page_ad !!}</div>
    </div>
</div>