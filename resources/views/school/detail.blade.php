@extends('layouts.app')

@section('content')

<!-- Header start -->

@include('includes.header')

<!-- Header end -->

<!-- Inner Page Title start -->

@include('includes.inner_page_title', ['page_title'=>__('School Detail')])

<!-- Inner Page Title end -->

<div class="listpgWraper">

    <div class="container">

        @include('flash::message')

        <!-- Job Header start -->

        <div class="job-header">

            <div class="jobinfo">

                <div class="row">

                    <div class="col-md-8 col-sm-8">

                        <!-- Candidate Info -->

                        <div class="candidateinfo">

                            <div class="userPic"><a href="{{route('school.detail',$school->slug)}}">{{$school->printSchoolImage()}}</a>

                            </div>

                            <div class="title">{{$school->name}}</div>

                            <div class="desi">{{$school->getIndustry('industry')}}</div>

                            <div class="loctext"><i class="fa fa-history" aria-hidden="true"></i>

                                {{__('Member Since')}}, {{$school->created_at->format('M d, Y')}}</div>

                            <div class="loctext"><i class="fa fa-map-marker" aria-hidden="true"></i>

                                {{$school->location}}</div>

                            <div class="clearfix"></div>

                        </div>

                    </div>

                    <div class="col-md-4 col-sm-4">

                        <!-- Candidate Contact -->

						@if(!Auth::user() && !Auth::guard('school')->user())

							<h5>Login to View contact details</h5>

							<a href="{{route('login')}}" class="btn">Login</a>

						@else

                        <div class="candidateinfo">

                            @if(!empty($school->phone))

                            <div class="loctext"><i class="fa fa-phone" aria-hidden="true"></i> <a href="tel:{{$school->phone}}">{{$school->phone}}</a></div>

                            @endif

                            @if(!empty($school->email))

                            <div class="loctext"><i class="fa fa-envelope" aria-hidden="true"></i> <a href="mailto:{{$school->email}}">{{$school->email}}</a></div>

                            @endif

                            @if(!empty($school->website))

                            <div class="loctext"><i class="fa fa-globe" aria-hidden="true"></i> <a href="{{$school->website}}" target="_blank">{{$school->website}}</a></div>

                            @endif

                            <div class="cadsocial"> {!!$school->getSocialNetworkHtml()!!} </div>

                        </div>						

						@endif

						

                    </div>

                </div>

            </div>



            <!-- Buttons -->

            <div class="jobButtons"> @if(Auth::check() && Auth::user()->isFavouriteSchool($school->slug)) <a

                    href="{{route('remove.from.favourite.school', $school->slug)}}" class="btn"><i

                        class="fa fa-floppy-o" aria-hidden="true"></i> {{__('Favourite School')}} </a> @else <a

                    href="{{route('add.to.favourite.school', $school->slug)}}" class="btn"><i class="fa fa-floppy-o"

                        aria-hidden="true"></i> {{__('Add to Favourite')}}</a> @endif <a

                    href="{{route('report.abuse.school', $school->slug)}}" class="btn report"><i

                        class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{__('Report Abuse')}}</a> <a

                    href="javascript:;" onclick="send_message()" class="btn"><i class="fa fa-envelope"

                        aria-hidden="true"></i> {{__('Send Message')}}</a> </div>

        </div>



        <!-- Job Detail start -->

        <div class="row">

            <div class="col-md-8">

                <!-- About Employee start -->

                <div class="job-header">

                    <div class="contentbox">

                        <h3>{{__('About School')}}</h3>

                        <p>{!! $school->description !!}</p>

                    </div>

                </div>



                <!-- Opening Jobs start -->

                <div class="relatedJobs">

                    <h3>{{__('Job Openings')}}</h3>

                    <ul class="searchList">

                        @if(isset($school->jobs) && count($school->jobs))

                        @foreach($school->jobs as $schoolJob)

                        <!--Job start-->

                        <li>

                            <div class="row">

                                <div class="col-md-8 col-sm-8">

                                    <div class="jobimg"><a href="{{route('job.detail', [$schoolJob->slug])}}"

                                            title="{{$schoolJob->title}}"> {{$school->printSchoolImage()}} </a></div>

                                    <div class="jobinfo">

                                        <h3><a href="{{route('job.detail', [$schoolJob->slug])}}"

                                                title="{{$schoolJob->title}}">{{$schoolJob->title}}</a></h3>

                                        <div class="schoolName"><a href="{{route('school.detail', $school->slug)}}"

                                                title="{{$school->name}}">{{$school->name}}</a></div>

                                        <div class="location">

                                            <label class="fulltime"

                                                title="{{$schoolJob->getJobType('job_type')}}">{{$schoolJob->getJobType('job_type')}}</label>

                                            <label class="partTime"

                                                title="{{$schoolJob->getJobShift('job_shift')}}">{{$schoolJob->getJobShift('job_shift')}}</label>

                                            - <span>{{$schoolJob->getCity('city')}}</span></div>

                                    </div>

                                    <div class="clearfix"></div>

                                </div>

                                <div class="col-md-4 col-sm-4">

                                    <div class="listbtn"><a

                                            href="{{route('job.detail', [$schoolJob->slug])}}">{{__('View Detail')}}</a>

                                    </div>

                                </div>

                            </div>

                            <p>{{\Illuminate\Support\Str::limit(strip_tags($schoolJob->description), 150, '...')}}</p>

                        </li>

                        <!--Job end-->

                        @endforeach

                        @endif



                        <!-- Job end -->

                    </ul>

                </div>

            </div>

            <div class="col-md-4">

                <!-- School Detail start -->

                <div class="job-header">

                    <div class="jobdetail">

                        <h3>{{__('School Detail')}}</h3>

                        <ul class="jbdetail">

                            <li class="row">

                                <div class="col-md-6 col-xs-6">{{__('Is Email Verified')}}</div>

                                <div class="col-md-6 col-xs-6"><span>{{((bool)$school->verified)? 'Yes':'No'}}</span>

                                </div>

                            </li>

                            <li class="row">

                                <div class="col-md-6 col-xs-6">{{__('Total Employees')}}</div>

                                <div class="col-md-6 col-xs-6"><span>{{$school->no_of_employees}}</span></div>

                            </li>

                            <li class="row">

                                <div class="col-md-6 col-xs-6">{{__('Established In')}}</div>

                                <div class="col-md-6 col-xs-6"><span>{{$school->established_in}}</span></div>

                            </li>

                            <li class="row">

                                <div class="col-md-6 col-xs-6">{{__('Current jobs')}}</div>

                                <div class="col-md-6 col-xs-6">

                                    <span>{{$school->countNumJobs('school_id',$school->id)}}</span></div>

                            </li>

                        </ul>

                    </div>

                </div>



                <!-- Google Map start -->

                <div class="job-header">

                    <div class="jobdetail">
                        <iframe src="https://maps.google.it/maps?q={{urlencode(strip_tags($school->map))}}&output=embed" allowfullscreen></iframe>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Modal -->

<div class="modal fade" id="sendmessage" role="dialog">

    <div class="modal-dialog">



        <!-- Modal content-->

        <div class="modal-content">

            <form action="" id="send-form">

                @csrf

                <input type="hidden" name="school_id" id="school_id" value="{{$school->id}}">

                <div class="modal-header">                    

                    <h4 class="modal-title">Send Message</h4>

					<button type="button" class="close" data-dismiss="modal">&times;</button>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <textarea class="form-control" name="message" id="message" cols="10" rows="7"></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                    <button type="submit" class="btn btn-primary">Submit</button>

                </div>

            </form>

        </div>



    </div>

</div>

@include('includes.footer')

@endsection

@push('styles')

<style type="text/css">

.formrow iframe {

    height: 78px;

}

</style>

@endpush

@push('scripts')

<script type="text/javascript">

$(document).ready(function() {

    $(document).on('click', '#send_school_message', function() {

        var postData = $('#send-school-message-form').serialize();

        $.ajax({

            type: 'POST',

            url: "{{ route('contact.school.message.send') }}",

            data: postData,

            //dataType: 'json',

            success: function(data) {

                response = JSON.parse(data);

                var res = response.success;

                if (res == 'success') {

                    var errorString = '<div role="alert" class="alert alert-success">' +

                        response.message + '</div>';

                    $('#alert_messages').html(errorString);

                    $('#send-school-message-form').hide('slow');

                    $(document).scrollTo('.alert', 2000);

                } else {

                    var errorString = '<div class="alert alert-danger" role="alert"><ul>';

                    response = JSON.parse(data);

                    $.each(response, function(index, value) {

                        errorString += '<li>' + value + '</li>';

                    });

                    errorString += '</ul></div>';

                    $('#alert_messages').html(errorString);

                    $(document).scrollTo('.alert', 2000);

                }

            },

        });

    });

});



function send_message() {

    const el = document.createElement('div')

    el.innerHTML =

        "Please <a class='btn' href='{{route('login')}}' onclick='set_session()'>log in</a> as a Canidate and try again."

    @if(Auth::check())

    $('#sendmessage').modal('show');

    @else

    swal({

        title: "You are not Loged in",

        content: el,

        icon: "error",

        button: "OK",

    });

    @endif

}

if ($("#send-form").length > 0) {

    $("#send-form").validate({

        validateHiddenInputs: true,

        ignore: "",



        rules: {

            message: {

                required: true,

                maxlength: 5000

            },

        },

        messages: {



            message: {

                required: "Message is required",

            }



        },

        submitHandler: function(form) {

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            @if(null !== (Auth::user()))

            $.ajax({

                url: "{{route('submit-message')}}",

                type: "POST",

                data: $('#send-form').serialize(),

                success: function(response) {

                    $("#send-form").trigger("reset");

                    $('#sendmessage').modal('hide');

                    swal({

                        title: "Success",

                        text: response["msg"],

                        icon: "success",

                        button: "OK",

                    });

                }

            });

            @endif

        }

    })

}

</script>

@endpush