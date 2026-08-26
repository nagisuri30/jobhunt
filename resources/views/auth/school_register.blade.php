@extends('layouts.app')

@section('content')

<!-- Header start --> 

@include('includes.header') 

<!-- Header end --> 


<section class="bnr-school">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-8 schl-bnr-left">
        <h1>Find educators that will bring the joy of learning to your class room</h1>
        <p>Join Eden to have the greatest pool of educational resources just one click away.</p>
        <p>Search for the best candidates, request the days and times you need to fill. completely manage your own calander and never miss an opportunity to educate</p>
        <p>Access to Eden is easy and affordable. Based on the head count of the students enrolled you will save $$$ per year from your education budget and ensure any educator you book gets paid properly</p>
        <img src="images/school-study.png">
      </div>
      <div class="col-sm-12 col-md-12 col-lg-4 schl-bnr-right">
        <form method="POST" action="{{ route('school.register') }}">
          {{ csrf_field() }}
          <input type="hidden" name="candidate_or_employer" value="employer" />
          <div class="all-fld">
            <label>SCHOOL NAME</label><br>
            <input type="text" name="schoolname" value="{{old('schoolname')}}">
            @if ($errors->has('schoolname')) <span class="help-block"> <strong>{{ $errors->first('schoolname') }}</strong> </span> @endif
          </div>
          <div class="all-fld">
            <label>DELIGATE</label><br>
            <input type="text" name="deligate" value="{{old('deligate')}}">
            @if ($errors->has('deligate')) <span class="help-block"> <strong>{{ $errors->first('deligate') }}</strong> </span> @endif
          </div>
          <div class="all-fld">
            <label>CONTACT NUMBER</label><br>
            <input type="tel" name="phone" value="{{old('phone')}}">
            @if ($errors->has('phone')) <span class="help-block"> <strong>{{ $errors->first('phone') }}</strong> </span> @endif
          </div>
          <div class="all-fld">
            <label>EMAIL</label><br>
            <input type="email"name="email" value="{{old('email')}}">
            @if ($errors->has('email')) <span class="help-block"> <strong>{{ $errors->first('email') }}</strong> </span> @endif
          </div>
          <div class="all-fld">
            <label>PASSWORD</label><br>
            <input type="password" name="pwd" >
            @if ($errors->has('pwd')) <span class="help-block"> <strong>{{ $errors->first('pwd') }}</strong> </span> @endif
          </div>
          <div class="all-fld">
            <label>CONFIRM PASSWORD</label><br>
            <input type="password" name="pwd_confirmation">
            @if ($errors->has('pwd_confirmation')) <span class="help-block"> <strong>{{ $errors->first('pwd_confirmation') }}</strong> </span> @endif
          </div>
          <div class="all-fld">
            <label>STUDENT ENROLLMENTS</label><br>
            <input type="text" name="studenroll" value="{{old('studenroll')}}">
            @if ($errors->has('studenroll')) <span class="help-block"> <strong>{{ $errors->first('studenroll') }}</strong> </span> @endif
          </div>
          <div class="all-fld">
            <label>ABN</label><br>
            <input type="text" name="ABN" value="{{old('ABN')}}">
            @if ($errors->has('ABN')) <span class="help-block"> <strong>{{ $errors->first('ABN') }}</strong> </span> @endif
          </div>
          <div class="checkbox">
            <input type="checkbox" name="confirm" id="confirm" required/>
            <label>I confirm this account is for a registered school</label>
          </div>
          <div class="form-btn">
             <input type="submit" value="{{__('Register')}}">
             <span>*Accounts may take 24hrs to be activated</span>
          </div>
        </form> 
      </div>
    </div>
  </div>
</section>

<section class="col-afford">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-7 afford-left">
        <h2>AFFORDABLE RELIABILITY</h2>
        <p>We base our service to be the most affordable way for a school to get CRT replacements, while ensuring  educators get paid accordingly</p>
        <p>Based on the headcount of full time enrollements at your school the cost savings to your yearly CRT budget can and will be substantial</p>
        <p>Agencies will charge you a full fee for the day and pay the educator the pre agreed amount. EDEN only charges per head of FTE, spreading the cost over a calendar year. This way we can ensure the educator gets paid to the schools standard</p>
        <p>Pre-upload your schools documentation to make it easier. Digitally signed and stored, it saves valuable time in the morning and allows the educators to get into the classroom quicker </p>
        <img src="images/reliability.png">
      </div>
      <div class="col-sm-12 col-md-12 col-lg-5 afford-rgt-box">
      <div class="trngl-boxes">
      <div class="col-sm-12 col-md-12 col-lg-6 afford-right">
        <ul>
          <li>
            <div class="hexagon-wrapper">
                <div class="hexagon">
                  <div class="hexa-cont">
                    <h4>$3</h4>
                    <p>per full time enrollments per year</p>
                  </div>
                </div>
            </div>
          </li>
          <li>
            <div class="hexagon-wrapper">
                <div class="hexagon">
                  <div class="hexa-cont">
                    <p>Save thousands each year on booking fees</p>
                  </div>
                </div>
            </div>
          </li>
          <li>
            <div class="hexagon-wrapper">
                <div class="hexagon">
                  <div class="hexa-cont">
                    <p>Digitally signed and stored school registration documents<br><br>
                    Saving valuable time and resources</p>
                  </div>
                </div>
            </div>
          </li>
        </ul>
      </div>
      <div class="col-sm-12 col-md-12 col-lg-6 afford-right box-rgt">
        <ul>
          <li>
            <div class="hexagon-wrapper">
                <div class="hexagon">
                  <div class="hexa-cont">
                    <p>Pay no more regardless of the amount of bookings you make</p>
                  </div>
                </div>
            </div>
          </li>
          <li>
            <div class="hexagon-wrapper">
                <div class="hexagon">
                  <div class="hexa-cont">
                    <p>Filter by specific classroom requirements </p>
                  </div>
                </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
    </div>
  </div>
</section>

<section class="col-serv">
  <div class="container">
    <div class="row all-servc">
      <div class="col-sm-3 col-md-3 col-lg-3 servc-pic">
        <img src="images/sign-up.png">
      </div>
      <div class="col-sm-9 col-md-9 col-lg-9 servc-text">
        <span>1</span>
        <p>Sign up today and get your first month free to get you started</p>
      </div>
     </div>
      <div class="row all-servc">
      <div class="col-sm-3 col-md-3 col-lg-3 servc-pic">
        <img src="images/getstarted.png">
      </div>
      <div class="col-sm-9 col-md-9 col-lg-9 servc-text">
        <span>2</span>
        <p>Get started posting your available positions and search our pool of educators</p>
      </div>
    </div>

    <div class="row all-servc last-servc">
      <div class="col-sm-3 col-md-3 col-lg-3 servc-pic">
        <img src="images/save.png">
      </div>
      <div class="col-sm-9 col-md-9 col-lg-9 servc-text">
        <span>3</span>
        <p>Save $$$ each year and find your next full time employee with no additional fees</p>
      </div>
    </div>
    </div>
  </div>
</section>

@include('includes.footer')

@endsection