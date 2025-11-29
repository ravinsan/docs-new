@extends('front.layouts.master')
@section('title', $seo->meta_title ?? getDataFromSetting('company_name'))
@section('meta_keywords', $seo->meta_keyword ?? getDataFromSetting('company_name'))
@section('meta_description', $seo->meta_description ?? getDataFromSetting('company_name'))
@section('content')
<!--------------------------- Bizkit Landing HTML top sec Start ------------------------>
    <section id="land_top_sec">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="land_top_img">
                        <img class="img-fluid" src="{{asset($categories->banner)}}" alt="banner">
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                <div class="landing_top_textsec">
                {!! $categories->sidebar_description !!}
                        <div class="lt_price">
                            <p>A Huge drop in Price</p>
                            <div class="lp_prices">
                                <div class="lp_old_price">
                                    <p>
                                        RS.
                                        <span>4,999</span>
                                    </p>
                                </div>
                                <div class="lp_new_price ms-3">
                                    <p>
                                        RS.
                                        <span>{{$categories->price}}</span>
                                        /Yearly
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="lp_get_btn">
                        @if(getFreeSubscription())
                        <a href="{{url('pay-now/'.base64_encode(getFreeSubscription()->id))}}">Get Started Free</a>
                        @else                                            
                            <a href="{{route('subscription')}}">Get Started Free</a>
                        @endif
                            
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>
    <!--------------------------- Bizkit Landing HTML top sec Start ------------------------>
	
	
    <!----------------------- Bizkit Landing HTML Logo Slider sec Start -------------------->
    <section class="org-sec  mb-3 position-static mt-5">

         <div class="container">

            <div class="row">

               <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

               {!! getDataHomePage('slider_heading') !!}

                    @include('front.layouts.company_logo')                  

               </div>

            </div>

         </div>

      </section>
    <!----------------------- Bizkit Landing HTML Logo Slider sec End ---------------------->
    <!----------------------- Bizkit Landing HTML Our Offerings sec Start ------------------>
    <section id="lp_offering_sec" class="lp_sec_padding">
        <div class="container">
            <!---Description-->
			{!! $categories->description !!}
            <!-- Document List Start -->
            <div class="row">
			  @foreach($categories->subcategory as $subactegory)
              @php $len = strlen($subactegory->name); @endphp
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
                   <a href="{{route('templates.subcategory', [$categories->slug, $subactegory->slug])}}">
				      <div class="lp_offering">
                        <div class="lp_offer_text">
                            <img class="img-fluid lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/image/lp_folder_icon.png')}}" alt="{{$subactegory->name}}">
                            <p>@if($len > 35) {{substr($subactegory->name, 0, 35)."..."}} @else {{$subactegory->name}} @endif</p>
                        </div>
                        <div class="arrow-left ms-auto">
                            <img class="img-fluid lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/image/lp_arrow-left-short.png')}}" alt="icon">
                        </div>
                     </div>
				   </a>
                </div>
			  @endforeach	
            </div>
            <!-- Document List End -->
            <!-- Document List Start -->
            <div class="row mt-4">
             @foreach($documents as $doc)               
			   <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
			      <a href="{{route('templates.document_details', [$categories->slug, $doc->subcategory->slug, $doc->slug])}}">
                    <div class="lp_doc_sec">
                        <img  class="img-fluid lazy" src="https://placehold.co/1x1.png" data-src="{{asset($doc->image)}}" class="img-fluid" >
                        <div class="lp_doc_text">
                            <p>{{$doc->document_name}}</p>
                        </div>
                    </div>
				 </a>	
                </div>
			@endforeach                
            </div>
            <!-- Document list End -->
			
            <!-- Document List Start -->
            <div id="lp_docs_list" class="row">
               @foreach($documents_list as $list) 
               @php $len = strlen($list->document_name); @endphp 
				<div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
				<a href="{{route('templates.document_details', [$categories->slug, $list->subcategory->slug, $list->slug])}}">
                    <div class="lp_docs_text">
                        <img class="img-fluid lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/folder-icon.svg')}}" alt="{{$list->document_name}}" />
                        <p>
                           @if($len > 35) {{substr($list->document_name, 0, 35)."..."}} @else {{$list->document_name}} @endif
                        </p>
                    </div>
			    </a> 		
                </div>
			  @endforeach
            </div>
            <!-- Document List Start -->
            <div class="lp_our_offer_btn">
                @if(getFreeSubscription())
                <a href="{{url('pay-now/'.base64_encode(getFreeSubscription()->id))}}">BUY NOW FOR {{$categories->price}}</a>
                @else                                            
                    <a href="{{route('subscription')}}">BUY NOW FOR {{$categories->price}}</a>
                @endif
            </div>
        </div>
    </section>
    <!----------------------- Bizkit Landing HTML Our Offerings sec End -------------------->
	
	<!------- Long Description -------->
	
    {!! $categories->long_description !!}
    
	<!--End Long Description-->
    <!----------------------- Bizkit Landing HTML Video sec End ---------------------------->
    <!-- Vedio Section -->
     @include('front.pages.include.video') 
    <!-- End Vedio Section -->
	<!-- Start FAQ--->
	
	  {!! $categories->short_description !!}
	
	<!----End 7 FAQ---->
	
	
	
    <!----------------------- Bizkit Landing HTML Money Back sec End ----------------------->
    <!----------------------- Bizkit Landing HTML Testimonial sec End ---------------------->
    <section class="testmonial-sec  mt-5 mb-5">

         <div class="container pt-2">

            <div class="text-center mt-5">

               <h4 class="title-bold">{!! getDataHomePage('testmonial_heading') !!} </h4>

            </div>

            <div class="row p-5">

               <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

                  <div class="testbg2 p-5">

                     <div class="owl-carousel owl-theme">



                     @include('front.layouts.testimonial')

                        

                     </div>

                  </div>

               </div>

            </div>

         </div>

      </section>
    <!----------------------- Bizkit Landing HTML Testimonial sec End ---------------------->
    <!----------------------- Bizkit Landing HTML Fun Fact sec End ------------------------->
    <!-- Start Counter -->
      @include('front.pages.include.counter') 
      <!-- End Counter -->
    

    <!-- Modal -->
    <div class="modal fade" id="lp_auto_model" tabindex="-1" aria-labelledby="lp_auto_modelLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="lp_auto_model_content">
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                <img class="img-fluid lp_auto_img lazy" src="https://placehold.co/1x1.png" data-src="{{asset($categories->banner)}}" alt="banner">
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                <div class="lp_auto_model_text">
                                    <h3><span>WAIT!</span> Looking For A
                                        Budget Options?</h3>

                                    <h4>Get Our Standard Plan</h4>
                                    <div class="lp_md_list">
                                        <img class="img-fluid lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/image/lp_model_ok.png')}}" alt="">
                                        <p>Trusted By <span>20,000+</span> Businesses.</p>
                                    </div>
                                    <div class="lp_md_list">
                                        <img class="img-fluid lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/image/lp_model_ok.png')}}" alt="">
                                        <p>7 days <span> Free Trial</span></p>
                                    </div>

                                    <h5>Now Price Dropped</h5>

                                    <div class="landing_model_textsec">

                                        <div class="lt_price">
                                            <div class="lp_prices">
                                                <div class="lp_old_price_mpdel">
                                                    <p>
                                                        RS.
                                                        <span>4,999</span>
                                                    </p>
                                                </div>
                                                <div class="lp_new_pricemodel ms-3">
                                                    <p>
                                                        RS.
                                                        <span>{{$categories->price}}</span>
                                                        /Yearly
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="lp_model_btn mt-5">
                                           @if(getFreeSubscription())
                                            <a href="{{url('pay-now/'.base64_encode(getFreeSubscription()->id))}}">BUY NOW</a>
                                            @else                                            
                                             <a href="{{route('subscription')}}">BUY NOW</a>
                                            @endif
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
   
    <script>
        // window.onload = () => {
        //     $('#lp_auto_model').modal('show');
        // }        
        $(window).on('load',function() {
            
              inactiveTime = setTimeout(function() {
                $('#lp_auto_model').modal('show');
            }, 
            5000);
            // $("body").trigger("mousemove");
        });

        // $(document).ready(function () {
        //     var inactiveTime;
        //     $('*').bind('mousemove click mouseup mousedown keydown keypress keyup submit change mouseenter scroll resize dblclick', function () {
    
        //         function alertUser() {
        //              $('#lp_auto_model').modal('show');
        //             //alert("User is inactive.");
        //         }
                
        //         clearTimeout(inactiveTime);
    
        //         inactiveTime = setTimeout(alertUser, 1000 * 3); // 5 seconds
        //     });
        //     $('#lp_auto_model').modal('hide');
        // });
        
    </script>
@endpush