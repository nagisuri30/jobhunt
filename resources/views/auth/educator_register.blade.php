@extends('layouts.app')

@section('content')

<!-- Header start --> 

@include('includes.header') 

<!-- Header end --> 
<section class="educator-banner">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-6 educator-left">
        <h1>QUALIFIED EDUCATOR LOOKING TO TAKE CONTROL OF YOUR OWN SCHEDULE IN A PROGRESSIVE WORLD?</h1>
        <h2>THOUGHT SO.... EDEN IS HERE TO HELP</h2>
        <p>SIGN UP BELOW, UPLOAD YOUR PREFFERENCES TO WHAT YOU WANT TO TEACH AND LET SCHOOLS GET IN CONTACT WITH YOU DIRECTLY. ITS THAT SIMPLE.</p>

        <form class="edu-form" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
          {!! Form::open(['method' => 'post', 'class'=>'edu-form', 'route' => ['register'], 'file' => true]) !!}

          <input type="hidden" name="candidate_or_employer" value="candidate" />
          <div class="all-fldS">
            <label>NAME</label><br>
            <input type="text" name="name" value="{{old('name')}}">
            @if ($errors->has('name')) <span class="help-block"> <strong>{{ $errors->first('name') }}</strong> </span> @endif
          </div>
          <div class="all-fldS">
            <label>EMAIL</label><br>
            <input type="email"name="email" value="{{old('email')}}">
            @if ($errors->has('email')) <span class="help-block"> <strong>{{ $errors->first('email') }}</strong> </span> @endif
          </div>
          <div class="all-fldS">
            <label>PHONE</label><br>
            <input type="tel" name="phone" value="{{old('phone')}}">
            @if ($errors->has('phone')) <span class="help-block"> <strong>{{ $errors->first('phone') }}</strong> </span> @endif
          </div>
          <div class="all-fldS">
            <label>VIT REGO</label><br>
            <input type="text" name="vitrego" value="{{old('vitrego')}}">
            @if ($errors->has('vitrego')) <span class="help-block"> <strong>{{ $errors->first('vitrego') }}</strong> </span> @endif
          </div>
          <div class="all-fldS">
            <label>I.D</label><br>
            <div id="thumbnail_id_photo"></div>
            <input type="file" name="id_photo" id="id_photo">
            @if ($errors->has('id_photo')) <span class="help-block"> <strong>{{ $errors->first('id_photo') }}</strong> </span> @endif
          </div>
          <div class="all-fldS">
            <label>PASSWORD</label><br>
            <input type="password" name="pwd">
            @if ($errors->has('pwd')) <span class="help-block"> <strong>{{ $errors->first('pwd') }}</strong> </span> @endif
          </div>
          <div class="all-fldS">
            <label>CONFIRM PASSWORD</label><br>
            <input type="password" name="pwd_confirmation">
            @if ($errors->has('confirmpwd')) <span class="help-block"> <strong>{{ $errors->first('confirmpwd') }}</strong> </span> @endif
          </div>
          <div class="checkbox">
            <input type="checkbox" name="confirm" id="confirm" required/>
            <label>AGREE TO TERMS AND CONDITIONS</label>
            @if ($errors->has('confirm')) <span class="help-block"> <strong>{{ $errors->first('confirm') }}</strong> </span> @endif
          </div>
          <div class="form-btn">
          <input type="submit" value="{{__('Register')}}">
          </div>
          {!! Form::close() !!}
      </div>
      <div class="col-sm-12 col-md-12 col-lg-6 educator-right">
        <img src="images/educator-pic.png">
      </div>
    </div>
    <div class="educator-pic">
      <img src="images/educators.png">
    </div>
  </div>
</section>

<section class="col-educontent">
  <div class="container">
    <div class="row">
      <div class="educator-content">
        <p>EDEN is free for educators. No contracts, no fees. Nothing......Zilch......NADA</p>
        <p>Manage your schedule and work when you want to. EDEN is giving you the chance to make your career everything you want it to be</p>
        <p>Never miss an opportunity to educate with our job alerts for those who need your immediate help.</p>
        <p>Working casually in the Education sector has never been so simple</p>
      </div>
    </div>
  </div>
</section>

<section class="edu-step">
  <div class="container">
    <div class="row">
      <div class="all-step">
        <ul>
          <li>
            <a href="#">
            <div class="step-inn">
            <p>STEP 1</p>
            <p>SIGN UP HERE</p>
            </div>
            </a>
          </li>
          <li>
            <a href="#">
            <div class="step-inn">
            <p>STEP 2</p>
            <p>Mark your availability</p>
            </div>
            </a>
          </li>
          <li>
            <a href="#">
            <div class="step-inn">
            <p>STEP 3</p>
            <p>Accept jobs and start educating</p>
            </div>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="edu-icons">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-4 col-lg-4 icon-all icon-on">
        <img src="images/edu-icon-one.png">
      </div>
      <div class="col-sm-12 col-md-4 col-lg-4 icon-all icon-cen">
        <img src="images/cap-logo.png">
      </div>
      <div class="col-sm-12 col-md-4 col-lg-4 icon-all icon-rgt">
        <img src="images/edu-icon-two.png">
      </div>
    </div>
  </div>
</section>

<script>
  var  fileInput_id_photo= document.getElementById("id_photo");
  fileInput_id_photo.addEventListener("change", function (e) {
      var files_id_photo = this.files
      showThumbnail_id_photo(files_id_photo)
  }, false)

  function showThumbnail_id_photo(files) {
      $('#thumbnail_id_photo').html('');
      for (var i = 0; i < files.length; i++) {
          var file = files[i]
          var imageType = /image.*/
          if (!file.type.match(imageType)) {
              $('#thumbnail_id_photo').append("Not an Image");
              continue;
          }
          var reader = new FileReader()
          reader.onload = (function (theFile) {
              return function (e) {
                  $('#thumbnail_id_photo').append('<div class="fileattached"><img height="100px" src="' + e.target.result + '" > <div>' + theFile.name + '</div><div class="clearfix"></div></div>');
              };
          }(file))
          var ret = reader.readAsDataURL(file);
      }
  }
</script>
@include('includes.footer')

@endsection