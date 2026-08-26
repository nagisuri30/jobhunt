<div class="section">
    <div class="container"> 
        <!-- title start -->
        <div class="titleTop">            
            <h3>{{__('Featured')}} <span>{{__('schools')}}</span></h3>
        </div>
        <!-- title end -->

        <ul class="employerList owl-carousel">
            <!--employer-->
            @if(isset($topSchoolIds) && count($topSchoolIds))
            @foreach($topSchoolIds as $school_id_num_jobs)
            <?php
            $school = App\School::where('id', '=', $school_id_num_jobs->school_id)->active()->first();
            if (null !== $school) {
                ?>
                <li class="item" data-toggle="tooltip" data-placement="bottom" title="{{$school->name}}" data-original-title="{{$school->name}}">
					<div class="empint">
					<a href="{{route('school.detail', $school->slug)}}" title="{{$school->name}}">{{$school->printSchoolImage()}}</a>			
					
					</div>
			</li>
                <?php
            }
            ?>
            @endforeach
            @endif
        </ul>

    </div> 
	
	
	<div class="largebanner shadow3">
<div class="adin">
{!! $siteSetting->index_page_below_top_employes_ad !!}
</div>
<div class="clearfix"></div>
</div>

	
	
</div>


