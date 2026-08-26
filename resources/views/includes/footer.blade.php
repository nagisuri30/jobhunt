<footer>
    <div class="container">
      <div class="row">
          <ul>
            <li><a href="{{url('/contact-us')}}">Contact Us</a></li>
            <li><a href="{{url('/educator_register')}}">Educators</a></li>
            @if(Auth::check() && !Auth::guard('school')->user())
              <li><a href="{{url('/schools')}}">Schools</a></li>
            @else
              <li><a href="{{url('/school_register')}}">Schools</a></li>
            @endif
            <li><a href="{{ route('blogs') }}">Resources</a></li>
            @if(!Auth::user() && !Auth::guard('school')->user())
                <li class="nav-item"><a href="{{route('login')}}" class="nav-link">{{__('Sign in')}}</a> </li>
            @endif
          </ul>
      </div>
    </div>
   </footer>

