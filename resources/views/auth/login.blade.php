@extends('layouts.app')
@section('content')
<!-- Header start -->
@include('includes.header')
<!-- Header end --> 

<!--
<div class="listpgWraper">
    <div class="container">
        @include('flash::message')
       
            <div class="useraccountwrap">
                <div class="userccount">
                    <div class="userbtns">
                        <ul class="nav nav-tabs">
                            <?php
                            $c_or_e = old('candidate_or_employer', 'candidate');
                            ?>
                            <li class="nav-item"><a class="nav-link {{($c_or_e == 'candidate')? 'active':''}}" data-toggle="tab" href="#candidate" aria-expanded="true">{{__('Candidate')}}</a></li>
                            <li class="nav-item"><a class="nav-link {{($c_or_e == 'employer')? 'active':''}}" data-toggle="tab" href="#employer" aria-expanded="false">{{__('School')}}</a></li>
                        </ul>
                    </div>
					
					
                    <div class="tab-content">
                        <div id="candidate" class="formpanel tab-pane {{($c_or_e == 'candidate')? 'active':''}}">
                            <div class="socialLogin">
                                        <h5>{{__('Login with Social')}}</h5>
                                        <a href="{{ url('login/jobseeker/facebook')}}" class="fb"><i class="fa fa-facebook" aria-hidden="true"></i></a><a href="{{ url('login/jobseeker/twitter')}}" class="tw"><i class="fa fa-twitter" aria-hidden="true"></i></a> </div>
                            <form class="form-horizontal" method="POST" action="{{ route('login') }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="candidate_or_employer" value="candidate" />
                                <div class="formpanel">
                                    <div class="formrow{{ $errors->has('email') ? ' has-error' : '' }}">
                                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus placeholder="{{__('Email Address')}}">
                                        @if ($errors->has('email'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="formrow{{ $errors->has('password') ? ' has-error' : '' }}">
                                        <input id="password" type="password" class="form-control" name="password" value="" required placeholder="{{__('Password')}}">
                                        @if ($errors->has('password'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                        @endif
                                    </div>            
                                    <input type="submit" class="btn" value="{{__('Login')}}">
                                </div>
                            </form>
                    <div class="newuser"><i class="fa fa-user" aria-hidden="true"></i> {{__('New User')}}? <a href="{{route('register')}}">{{__('Register Here')}}</a></div>
                    <div class="newuser"><i class="fa fa-user" aria-hidden="true"></i> {{__('Forgot Your Password')}}? <a href="{{ route('password.request') }}">{{__('Click here')}}</a></div>
                        </div>
                        <div id="employer" class="formpanel tab-pane fade {{($c_or_e == 'employer')? 'active':''}}">
                            <div class="socialLogin">
                                        <h5>{{__('Login with Social')}}</h5>
                                        <a href="{{ url('login/employer/facebook')}}" class="fb"><i class="fa fa-facebook" aria-hidden="true"></i></a> <a href="{{ url('login/employer/twitter')}}" class="tw"><i class="fa fa-twitter" aria-hidden="true"></i></a> </div>
                            <form class="form-horizontal" method="POST" action="{{ route('school.login') }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="candidate_or_employer" value="employer" />
                                <div class="formpanel">
                                    <div class="formrow{{ $errors->has('email') ? ' has-error' : '' }}">
                                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus placeholder="{{__('Email Address')}}">
                                        @if ($errors->has('email'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="formrow{{ $errors->has('password') ? ' has-error' : '' }}">
                                        <input id="password" type="password" class="form-control" name="password" value="" required placeholder="{{__('Password')}}">
                                        @if ($errors->has('password'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                        @endif
                                    </div>            
                                    <input type="submit" class="btn" value="{{__('Login')}}">
                                </div>
                            </form>
                    <div class="newuser"><i class="fa fa-user" aria-hidden="true"></i> {{__('New User')}}? <a href="{{route('register')}}">{{__('Register Here')}}</a></div>
                    <div class="newuser"><i class="fa fa-user" aria-hidden="true"></i> {{__('Forgot Your Password')}}? <a href="{{ route('school.password.request') }}">{{__('Click here')}}</a></div>
                        </div>
                    </div>
                </div>
            </div>
        
    </div>
</div>
-->


<section class="col-signup">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-6 sign-lft sign-comn">
        <img src="images/sign-school.png">
        <form class="sign-forms" method="POST" action="{{ route('school.login') }}">
            {{ csrf_field() }}
          <input type="hidden" name="candidate_or_employer" value="employer" />
          <div class="sgn-fld">
            <label>EMAIL</label><br>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="{{__('Email Address')}}">
                @if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
                @endif
          </div>
          <div class="sgn-fld">
            <label>PASSWORD</label><br>
                <input id="password" type="password" name="password" value="" required placeholder="{{__('Password')}}">
                @if ($errors->has('password'))
                <span class="help-block">
                    <strong>{{ $errors->first('password') }}</strong>
                </span>
                @endif
            </div>
          <div class="sign-btn">
             <input type="submit" value="{{__('Login')}}">
          </div>
          <div class="frgt-pswd">
            <a href="{{ route('school.password.request') }}">FORGOT PASSWORD</a>
          </div>
        </form> 
      </div>
      <div class="col-sm-12 col-md-12 col-lg-6 sign-rgt sign-comn">
        <img src="images/sign-educators.png">
        <form class="sign-forms" method="POST" action="{{ route('login') }}">
            {{ csrf_field() }}
          <input type="hidden" name="candidate_or_employer" value="candidate" />
          <div class="sgn-fld">
            <label>EMAIL</label><br>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="{{__('Email Address')}}">
                @if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
                @endif
          </div>
          <div class="sgn-fld">
            <label>PASSWORD</label><br>
                <input id="password" type="password" name="password" value="" required placeholder="{{__('Password')}}">
                @if ($errors->has('password'))
                <span class="help-block">
                    <strong>{{ $errors->first('password') }}</strong>
                </span>
                @endif
          </div>
          <div class="sign-btn">
             <input type="submit" value="{{__('Login')}}">
          </div>
          <div class="frgt-pswd">
            <a href="{{ route('password.request') }}">FORGOT PASSWORD</a>
          </div>
        </form> 
      </div>
    </div>
  </div>
</section>   


   <!-- <footer>
    <div class="container">
      <div class="row foot-pic">
        <img src="images/Layer 12.png">
      </div>
      <div class="row">
          <ul>
            <li><a href="#">Contact Us</a></li>
            <li><a href="#">Educators</a></li>
            <li><a href="#">Schools</a></li>
            <li><a href="#">Resources</a></li>
            <li><a href="#">Sign In</a></li>
          </ul>
      </div>
    </div>
   </footer> -->

   @include('includes.footer')

@endsection
