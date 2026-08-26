<header id="myheader">
    <div class="container-fluid">
        <div class="row">
                <div class="col-lg-2 col-md-12 col-12">
                    <a href="{{url('/')}}" class="logo"><img src="{{ asset('/') }}sitesetting_images/thumb/{{ $siteSetting->site_logo }}" alt="{{ $siteSetting->site_name }}" /></a>
                    <div class="navbar-header navbar-light">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                    </div>
                </div>
                <nav class="navbar navbar-expand-xl navbar-light bg-light site-nav">
                    <div class="navbar-collapse collapse" id="navbarNav">
                        <ul class="navbar-nav main-menu"> 
                            @if(Auth::check())
                            <li class="nav-item {{ Request::url()}}"><a href="{{url('/jobs')}}" class="nav-link">{{__('Jobs')}}</a> </li>
                            @endif

                            @if(Auth::guard('school')->check())
                            <li class="nav-item"><a href="{{url('/educators')}}" class="nav-link">{{__('Educators')}}</a> </li>
                            @else
                            <li class="nav-item"><a href="{{url('/educator_register')}}" class="nav-link">{{__('Educators')}}</a> </li>
                            @endif

                            @if(Auth::guard('school')->check())
                            @elseif(Auth::user())
                            <li class="nav-item {{ Request::url()}}"><a href="{{url('/schools')}}" class="nav-link">{{__('Schools')}}</a> </li>
                            @else
                            <li class="nav-item {{ Request::url()}}"><a href="{{url('/school_register')}}" class="nav-link">{{__('Schools')}}</a> </li>
                            @endif

                            <li class="nav-item {{ Request::url() == route('blogs') ? 'active' : '' }}"><a href="{{ route('blogs') }}" class="nav-link">{{__('Resources')}}</a> </li>
                            @foreach($show_in_top_menu as $top_menu) @php $cmsContent = App\CmsContent::getContentBySlug($top_menu->page_slug); @endphp
                            <li class="nav-item {{ Request::url() == route('cms', $top_menu->page_slug) ? 'active' : '' }}"><a href="{{ route('cms', $top_menu->page_slug) }}" class="nav-link">{{ $cmsContent->page_title }}</a> </li>
                            @endforeach
                            @if(Auth::check())
                            <li class="nav-item dropdown userbtn"><a href="">{{Auth::user()->printUserImage()}}</a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item"><a href="{{route('home')}}" class="nav-link"><i class="fa fa-tachometer" aria-hidden="true"></i> {{__('Dashboard')}}</a> </li>
                                    <li class="nav-item"><a href="{{ route('my.profile') }}" class="nav-link"><i class="fa fa-user" aria-hidden="true"></i> {{__('My Profile')}}</a> </li>
                                    <li class="nav-item"><a href="{{ route('view.public.profile', Auth::user()->id) }}" class="nav-link"><i class="fa fa-eye" aria-hidden="true"></i> {{__('View Public Profile')}}</a> </li>
                                    <li><a href="{{ route('my.job.applications') }}" class="nav-link"><i class="fa fa-desktop" aria-hidden="true"></i> {{__('My Job Applications')}}</a> </li>
                                    <li class="nav-item"><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();" class="nav-link"><i class="fa fa-sign-out" aria-hidden="true"></i> {{__('Logout')}}</a> </li>
                                    <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        {{ csrf_field() }}
                                    </form>
                                </ul>
                            </li>
                            @endif @if(Auth::guard('school')->check())
                            <li class="nav-item postjob"><a href="{{route('post.job')}}" class="nav-link register">{{__('Post a job')}}</a> </li>
                            <li class="nav-item dropdown userbtn"><a href="">{{Auth::guard('school')->user()->printSchoolImage()}}</a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item"><a href="{{route('school.home')}}" class="nav-link"><i class="fa fa-tachometer" aria-hidden="true"></i> {{__('Dashboard')}}</a> </li>
                                    <li class="nav-item"><a href="{{ route('school.profile') }}" class="nav-link"><i class="fa fa-user" aria-hidden="true"></i> {{__('School Profile')}}</a></li>
                                    <li class="nav-item"><a href="{{ route('post.job') }}" class="nav-link"><i class="fa fa-desktop" aria-hidden="true"></i> {{__('Post Job')}}</a></li>
                                    <li class="nav-item"><a href="{{route('school.messages')}}" class="nav-link"><i class="fa fa-envelope-o" aria-hidden="true"></i> {{__('School Messages')}}</a></li>
                                    <li class="nav-item"><a href="{{ route('school.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-header1').submit();" class="nav-link"><i class="fa fa-sign-out" aria-hidden="true"></i> {{__('Logout')}}</a> </li>
                                    <form id="logout-form-header1" action="{{ route('school.logout') }}" method="POST" style="display: none;">
                                        {{ csrf_field() }}
                                    </form>
                                </ul>
                            </li>
                            @endif @if(!Auth::user() && !Auth::guard('school')->user())
                            <li class="nav-item"><a href="{{route('login')}}" class="nav-link">{{__('Sign in')}}</a> </li>
                            @endif
                        </ul>
                    </div>
                </nav>
        </div>
    </div>
</header>

<?php /*?>@if(!Auth::user() && !Auth::guard('school')->user())
	<div class="">my dive 2</div>
@endif<?php */?>

    <!-- Header container end --> 

</div>

