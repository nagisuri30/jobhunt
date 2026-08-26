@extends('layouts.app')

@section('content') 

<!-- Header start --> 

@include('includes.header') 

<!-- Header end --> 

<!-- Inner Page Title start --> 

@include('includes.inner_page_title', ['page_title'=>__('Dashboard')]) 

<!-- Inner Page Title end -->

<div class="listpgWraper">

    <div class="container">@include('flash::message')

        <div class="row"> @include('includes.school_dashboard_menu')

            <div class="col-md-9 col-sm-8"> @include('includes.school_dashboard_stats')
            <div class="col-md-12">
                @include('includes.fullcalendar');
            </div>
    </div>

        <?php

        if((bool)config('school.is_school_package_active')){        

        $packages = App\Package::where('package_for', 'like', 'employer')->get();

        $package = Auth::guard('school')->user()->getPackage();

        

        ?>

        

        <?php if(null !== $package){ ?>

        @include('includes.school_package_msg')

        @include('includes.school_packages_upgrade')

        <?php }elseif(null !== $packages){ ?>

        @include('includes.school_packages_new')

        <?php }} ?>

        </div>

        </div>

    </div>

</div>

@include('includes.footer')

@endsection

@push('scripts')

@include('includes.immediate_available_btn')

@endpush

