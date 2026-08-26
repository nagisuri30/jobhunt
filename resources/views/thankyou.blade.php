@extends('layouts.app')
@section('content')
<!-- Header start -->
@include('includes.header')
<!-- Header end --> 

<section class="col-thank">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-7 thank-pic">
        <img src="images/thank-pic.png">
    </div>
    <div class="col-sm-12 col-md-12 col-lg-5 thank-cont">
        <h2>THANK YOU</h2>
        <p>YOU WILL RECIEVE A CONFIRMATION EMAIL SHORTLY. PLEASE CLICK THE LINK TO COFIRM YOUR ACCOUNT AND SIGN IN</p>
        <div class="bnr-buttons">
            <div class="btn-on btn-same">
              <a href="/">HOME</a>
            </div>
            <div class="btn-sec btn-same">
              <a href="login">SIGN IN</a>
            </div>
          </div>
    </div>
  </div>
</section>

@include('includes.footer')
@endsection
