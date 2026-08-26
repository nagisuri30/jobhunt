<div class="instoretxt">
    <div class="credit">{{__('Your Package is')}}: <strong>{{$package->package_title}} - {{ $siteSetting->default_currency_code }}{{$package->package_price}}</strong></div>
    <div class="credit">{{__('Package Duration')}} : <strong>{{Auth::guard('school')->user()->package_start_date->format('d M, Y')}}</strong> - <strong>{{Auth::guard('school')->user()->package_end_date->format('d M, Y')}}</strong></div>
    <div class="credit">{{__('Availed quota')}} : <strong>{{Auth::guard('school')->user()->availed_jobs_quota}}</strong> / <strong>{{Auth::guard('school')->user()->jobs_quota}}</strong></div>

</div>
