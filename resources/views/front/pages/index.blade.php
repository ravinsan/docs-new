@extends('front.layouts.master')
@section('title', $record->meta_title)
@section('meta_keywords', $record->meta_keyword)
@section('meta_description', $record->meta_description)
@section('content')

@push('customecss')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
        integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
        <link rel="stylesheet" href="{{asset('front/css/new_style.css')}}">
@endpush  
<section class="pt-5 mb-5 hero-sec relative">

         <div class="container">

            <div class="row">

               <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

                  <div class="text-center">

                       {!! getDataHomePage('description') !!}

                        <a href="{{route('subscription')}}"><button type="button" class="btn hero-btn mt-3">Get Started 
                           <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/herogrticon.png')}}" class="img-fluid lazy" alt=""> 
                        </button></a>
                  </div>

               </div>

            </div>

            <div class="row mt-5">

               <div class="col-xs-12 col-sm-12 col-md-12 col-lg-10 mx-auto">

                  <div class="hero-box ">

                     <p class="mt-4">{!! getDataHomePage('laptop_heading') !!}</p>
                     <div  class="baicons">
                     <a href="#!"><img class="msicons lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group 1000004260.png')}}" alt=""></a>
                     </div>
                     <div class="container">

                        <div class="row mt-3 mb-3">

                           <div class="col-xs-12 col-sm-12 col-md-12 col-lg-7 secptext">

                              {!! getDataHomePage('laptop_description') !!}

                              <div class="d-flex jcb mb-3">

                                 <div class="d-flex flex-column">

                                    <div class="p-2 herolp"> <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group.png')}}" class="me-2 lazy" alt=""> {!! getDataHomePage('laptop_point_one') !!}</div>

                                    <div class="p-2 herolp"><img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group.png')}}" class="me-2 lazy" alt=""> {!! getDataHomePage('laptop_point_two') !!}</div>

                                    <div class="p-2 herolp"><img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group.png')}}" class="me-2 lazy" alt=""> {!! getDataHomePage('laptop_point_three') !!}</div>

                                    <div class="p-2 herolp"><img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group.png')}}" class="me-2 lazy" alt=""> {!! getDataHomePage('laptop_point_four') !!}</div>
                                    

                                 </div>

                                 <div class="d-flex  me-auto flex-column">

                                    <div class="p-2 herolp"><img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group.png')}}" class="me-2 lazy" alt=""> {!! getDataHomePage('laptop_point_five') !!}</div>
                                    <div class="p-2 herolp"><img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group.png')}}" class="me-2 lazy" alt=""> {!! getDataHomePage('laptop_point_six') !!}</div>
                                    <div class="p-2 herolp"><img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group.png')}}" class="me-2 lazy" alt=""> {!! getDataHomePage('laptop_point_seven') !!}</div>
                                    <div class="p-2 herolp"><img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group.png')}}" class="me-2 lazy" alt=""> {!! getDataHomePage('laptop_point_eight') !!}</div>

                                 </div>

                              </div>

                              <a href="{{route('subscription')}}"><button type="button" class="btn btn btn-buy ">BUY NOW</button></a>

                           </div>

                           <div class="col-xs-12 col-sm-12 col-md-12 col-lg-5">

                              <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/laptop.png')}}" class="img-fluid d-md-none d-sm-none d-lg-block lazy" alt="">

                           </div>

                        </div>

                     </div>

                  </div>

               </div>

            </div>

         </div>

      </section>

      <section class="org-sec  mb-5 position-static">

         <div class="container">

            <div class="row">

               <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 orgsec">

               {!! getDataHomePage('slider_heading') !!}

                    @include('front.layouts.company_logo')                  

               </div>

            </div>

         </div>

      </section>

      <section class=" pt-3  toolkit-sec">

         <div class="container">

            <div class="row">

               <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 toolkit">

               {!! getDataHomePage('toolkit_description') !!}

                  <a href="{{route('subscription')}}"><button type="button" class="btn btn mt-3 mb-2 btn-started">Get Started</button></a>

               </div>

               <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 position-relative">

                  <div class="toolkitbg d-flex justify-content-center">

                     <div class="toolkitbox">

                        <div class="text-center pb-3">

                        {!! getDataHomePage('sticky_note_heading') !!}

                        </div>

                        <div class="container">

                           <div class="row">
                              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

                                 <div class="box d-flex align-items-center p-2">

                                    <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/document-kit1.png')}}" class="lazy" alt="">

                                    <div class="ms-3">

                                    {!! getDataHomePage('sticky_note_one') !!}

                                    </div>

                                 </div>

                              </div>

                              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

                                 <div class="box d-flex align-items-center  p-2">

                                    <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/document-kit2.png')}}" class="lazy" alt="">

                                    <div class="ms-3">

                                    {!! getDataHomePage('sticky_note_two') !!}

                                    </div>

                                 </div>

                              </div>

                              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

                                 <div class="box d-flex  align-items-center p-2">

                                    <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/document-kit3.png')}}" class="lazy" alt="">

                                    <div class="ms-3">

                                    {!! getDataHomePage('sticky_note_three') !!}

                                    </div>

                                 </div>

                              </div>

                              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

                                 <div class="box d-flex align-items-center  p-2">

                                    <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/document-kit4.png')}}" class="lazy" alt="">

                                    <div class="ms-3">

                                    {!! getDataHomePage('sticky_note_four') !!}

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

      </section>

<section class="document_section pd-3 mt-5">
   <div class="container">
      <div>
         <span class="text_underline mb-0">
            <h4 class="haeding_news">
            {!! getDataHomePage('template_description') !!}
         </span>
      </div>
      <div
         id="home_templete"
         class="nav nav-pills mb-3"
         id="pills-tab"
         role="tablist"
         >
         <div class="row owl-carousel owl-theme">
         @foreach($latestDocutments as $key => $docutments) 
            <div class="temp owl_custom">
               <div class="nav-item" role="presentation">
                  <button class="nav-link {{($key==0) ? 'active':''}} custom_button_class" id="pills-human-resource-tab" data-bs-toggle="pill" data-bs-target="#home{{$docutments->id}}" type="button" 
                     role="tab"
                     aria-controls="pills-human-resource"
                     aria-selected="true"
                     >
                     {{$docutments->name}}
                  </button>
               </div>
            </div>
            @endforeach   
         </div>
      </div>
      <div class="tab-content" id="pills-tabContent">
      @foreach($latestDocutments as $key => $docutments)
         <div
            class="tab-pane fade show {{($key==0) ? 'active':''}}"
            id="home{{$docutments->id}}"
            role="tabpanel"
            aria-labelledby="pills-human-resource-tab"
            >
            <div class="tab_content">
               <div class="container">
                  <div class="row">
                     <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4 mt-2">
                        <div class="n-if-not-found d-if-not-found">
                                <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/folder-icon.svg')}}" class="lazy">
                                 {!! $docutments->description !!}
                                 <a href="{{route('subscription')}}">Download Templates</a>
                        </div>
                     </div>
                     <div class="col-xs-12 col-sm-12 col-md-6 col-lg-8">
                        <div class="row">
                        @foreach($docutments->subcategory as $d)
                           <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 mt-3">
                              <a href="{{route('templates.subcategory',[$docutments->slug, $d->slug])}}">
                                 <div class="d-list-docs d-flex align-items-center">
                                    <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/folder-icon.svg')}}" class="lazy" />
                                    <div class="ms-2 d-flex align-items-center">
                                       <h5>{{$d->name}}</h5>
                                       <img
                                          class="icon-end lazy"
                                          src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group 1000001366.png')}}"
                                          alt=""
                                          />
                                    </div>
                                 </div>
                              </a>
                           </div>
                           @endforeach   
                           <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 mt-3">
                              <a href="{{route('templates.category',[$docutments->slug])}}">
                                 <div class="d-list-docs d-flex align-items-center">
                                  <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/folder-icon.svg')}}" class="lazy">
                                    <div class="ms-2 d-flex align-items-center">
                                       <h5>View All</h5>
                                       <img
                                          class="icon-end lazy"
                                          src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group 1000001366.png')}}"
                                          alt=""
                                          />
                                    </div>
                                 </div>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         @endforeach   
      </div>
   </div>
</section>



      

      <section id="n-package" class="price position-relative mt-5">
         <div class="text-center">
         {!! getDataHomePage('subscription_heading') !!}
         </div>
      </section>

      <section id="n-package" class="pricing-sec">

         <img src="https://placehold.co/1x1.png" data-src="{{asset('front/img/price-shape3.png')}}" class="lazy">

         <div class="container">

            <div class="row">

               @include('front.layouts.subscription')               

            </div>

         </div>

      </section>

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

      <section class="work-sec mt-5 mb-5">

         <div class="container">

            <div class="row">

               <div class="col-lg-5">

                  <div class="bg-img p-5">

                  {!! getDataHomePage('policy_description') !!}
                    
                     <div class="we-rec-btn">
                       <a href="{{route('subscription')}}">
                        <button type="button" class="btn btn work-btn mt-5">Get Started Free  </button>
                        </a>
                     </div>

                  </div>

               </div>

               <div class="col-lg-7">

                  <div class="row process">

                     <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">

                        <div class="justify-content-start mt-3">

                           <h2>01</h2>

                           {!! getDataHomePage('policy_note_one') !!}

                        </div>

                     </div>

                     <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">

                        <div class="justify-content-start mt-3">

                           <h2>02</h2>

                           {!! getDataHomePage('policy_note_two') !!}

                        </div>

                     </div>

                     <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">

                        <div class="justify-content-start mt-3">

                           <h2>03</h2>

                           {!! getDataHomePage('policy_note_three') !!}

                        </div>

                     </div>

                     <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">

                        <div class="justify-content-start mt-3">

                           <h2>04</h2>

                           {!! getDataHomePage('policy_note_four') !!}

                        </div>

                     </div>

                  </div>

               </div>

            </div>

         </div>

      </section>

      

      @include('front.layouts.business-box-corpbiz') 



      <!-- <section  id="blogres" class="news-sec mt-5 mb-5">

        

        

               <div class="blog-news">

                  <div class="text-left">

                  {!! getDataHomePage('blogs_heading') !!}

                  </div>

            

          

                  <div class="we-rec-btn">

                     <a href="#"><button type="button" class="btn btn mt-3 mb-2 btn-news text-end">See More News</button></a>

                  </div>

        

            </div>

      

         <div class="container mt-5 mb-5">

            <div class="row blog">

              <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">

              

                  <div class="position-static blog-res">

                    <img class="img-fluid" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/news/Image1.png')}}" alt="" />

                    <div class="news-btn d-flex justify-content-around">

                      <a href="blog-details.html">

                      <button

                        type="button"

                        class="btn btn mt-3 mb-2 btn-news-btn"

                        >

                      Analyze

                      </button></a

                        >

                      <a href="blog-details.html">

                      <button

                        type="button"

                        class="btn btn mt-3 mb-2 btn-news-btn"

                        >

                      Marketing

                      </button></a

                        >

                    </div>

                    <div class="d-flex justify-content-between news-dt">

                      <p>December 05, 2021</p>

                      <p>3 min read</p>

                    </div>

                    <div>

                      <a href="#!">

                        <h3>Detailed insights for your social media</h3>

                      </a>

                      <p>

                        Lorem Ipsum is simply dummy text the printing and

                        typesetting industry. Lorem Ipsum has been the standard

                        dummy.

                      </p>

                      <a type="button" class="btn btn-news-more">View More</a>

                    </div>

                  </div>

               

              </div>

              <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">

                <div class="position-static blog-res">

                  <img class="img-fluid" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/news/Image2.png')}}" alt="" />

                  <div class="news-btn d-flex justify-content-around">

                    <a href="blog-details.html">

                    <button type="button" class="btn btn mt-3 mb-2 btn-news-btn">

                    Analyze

                    </button></a

                      >

                  </div>

                  <div class="d-flex justify-content-between news-dt">

                    <p>December 05, 2021</p>

                    <p>3 min read</p>

                  </div>

                  <div>

                    <a href="#!">

                      <h3>New Device Invention for Digital Platform</h3>

                    </a>

                    <p>

                      Lorem Ipsum is simply dummy text the printing and typesetting

                      industry. Lorem Ipsum has been the standard dummy.

                    </p>

                    <a type="button" class="btn btn-news-more">View More</a>

                  </div>

                </div>

              </div>

              <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">

                <div class="position-static blog-res">

                  <img class="img-fluid" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/news/Image3.png')}}" alt="" />

                  <div class="news-btn d-flex justify-content-around">

                    <a href="blog-details.html">

                    <button type="button" class="btn btn mt-3 mb-2 btn-news-btn">

                    Analyze

                    </button></a

                      >

                    <a href="blog-details.html">

                    <button type="button" class="btn btn mt-3 mb-2 btn-news-btn">

                    Marketing

                    </button></a

                      >

                  </div>

                  <div class="d-flex justify-content-between news-dt">

                    <p>December 05, 2021</p>

                    <p>3 min read</p>

                  </div>

                  <div>

                    <a href="#!">

                      <h3>Business Strategy Make His Goal Acheive</h3>

                    </a>

                    <p>

                      Lorem Ipsum is simply dummy text the printing and typesetting

                      industry. Lorem Ipsum has been the standard dummy.

                    </p>

                    <a type="button" class="btn btn-news-more">View More</a>

                  </div>

                </div>

              </div>

              <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">

                <div class="position-static blog-res">

                  <img class="img-fluid" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/news/Image1.png')}}" alt="" />

                  <div class="news-btn d-flex justify-content-around">

                    <a href="blog-details.html">

                    <button type="button" class="btn btn mt-3 mb-2 btn-news-btn">

                    Analyze

                    </button></a

                      >

                    <a href="blog-details.html">

                    <button type="button" class="btn btn mt-3 mb-2 btn-news-btn">

                    Marketing

                    </button></a

                      >

                  </div>

                  <div class="d-flex justify-content-between news-dt">

                    <p>December 05, 2021</p>

                    <p>3 min read</p>

                  </div>

                  <div>

                    <a href="#!">

                      <h3>Detailed insights for your social media</h3>

                    </a>

                    <p>

                      Lorem Ipsum is simply dummy text the printing and typesetting

                      industry. Lorem Ipsum has been the standard dummy.

                    </p>

                    <a type="button" class="btn btn-news-more">View More</a>

                  </div>

                </div>

              </div>

              <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">

                <div class="position-static blog-res">

                  <img class="img-fluid" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/news/Image2.png')}}" alt="" />

                  <div class="news-btn d-flex justify-content-around">

                    <a href="blog-details.html">

                    <button type="button" class="btn btn mt-3 mb-2 btn-news-btn">

                    Analyze

                    </button></a

                      >

                  </div>

                  <div class="d-flex justify-content-between news-dt">

                    <p>December 05, 2021</p>

                    <p>3 min read</p>

                  </div>

                  <div>

                    <a href="#!">

                      <h3>New Device Invention for Digital Platform</h3>

                    </a>

                    <p>

                      Lorem Ipsum is simply dummy text the printing and typesetting

                      industry. Lorem Ipsum has been the standard dummy.

                    </p>

                    <a type="button" class="btn btn-news-more">View More</a>

                  </div>

                </div>

              </div>

              <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">

                <div class="position-static blog-res">

                  <img class="img-fluid" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/news/Image3.png')}}" alt="" />

                  <div class="news-btn d-flex justify-content-around">

                    <a href="blog-details.html">

                    <button type="button" class="btn btn mt-3 mb-2 btn-news-btn">

                    Analyze

                    </button></a

                      >

                    <a href="blog-details.html">

                    <button type="button" class="btn btn mt-3 mb-2 btn-news-btn">

                    Marketing

                    </button></a

                      >

                  </div>

                  <div class="d-flex justify-content-between news-dt">

                    <p>December 05, 2021</p>

                    <p>3 min read</p>

                  </div>

                  <div>

                    <a href="#!">

                      <h3>Business Strategy Make His Goal Acheive</h3>

                    </a>

                    <p>

                      Lorem Ipsum is simply dummy text the printing and typesetting

                      industry. Lorem Ipsum has been the standard dummy.

                    </p>

                    <a type="button" class="btn btn-news-more">View More</a>

                  </div>

                </div>

              </div>

            </div>

          </div>

      </section> -->

      <!-- Vedio Section -->
     @include('front.pages.include.video') 
    <!-- End Vedio Section -->

      <!-- Start Counter -->
      @include('front.pages.include.counter') 
      <!-- End Counter -->

      <section class="subscribe-sec position-static mb-5">

         <div class="container">

            <div class="subscribe-sec-bgimg">

               <div class="row py-5 p-5">

                  <div class="col-lg-7 mt-3 mb-3">

                  {!! getDataHomePage('newsletter_heading') !!}

                     <div class="mt-4">

                     <span id="email_subscribe" class="text-white"></span> 

                              @error('email')

                                    <span class="invalid-feedback text-white" role="alert">

                                        <strong>{{ $message }}</strong>

                                    </span>

                                @enderror

                        <form class="form-subscribe" action="#">

                           <div class="input-group">

                              <input type="email" class="form-control input-lg" name="email" id="email_id" placeholder="Enter Your Email ID">

                              <span class="input-group-btn">

                              <button class="btn btn-success" type="submit" id="subscribes">Start</button>

                              </span>

                              

                           </div>

                           

                        </form>

                     </div>

                     <div class="d-flex d-inline gap-4 sub-img">

                        <div class="mt-4">

                           <img class="d-inline lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group 16.svg')}}" alt="">

                           <p class="d-inline">{!! getDataHomePage('newsletter_offer') !!}</p>

                        </div>

                        <div class="mt-4">

                           <img class="d-inline lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group 16.svg')}}" alt="">

                           <p class="d-inline">{!! getDataHomePage('newsletter_tips') !!}</p>

                        </div>

                        <div class="mt-4">

                           <img class="d-inline lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/Group 16.svg')}}" alt="">

                           <p class="d-inline">{!! getDataHomePage('newsletter_update') !!}</p>

                        </div>

                     </div>

                  </div>

                  <div class="col-lg-5">

                     <img class="img-fluid sub-group-img lazy" src="https://placehold.co/1x1.png" data-src="{{asset('front/img/sub-group-img.png')}}" alt="">

                  </div>

               </div>

            </div>

         </div>

      </section>

      <!-- Modal -->
 <div
      class="modal fade"
      id="exampleModal"
      tabindex="-1"
      aria-labelledby="exampleModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Bizkit Download 20,000+ Business Documents</h5>
            <button onclick="stopVideo()"
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body" id="abcddd">
            <iframe class="videoPlayer" width="100%" height="240" id="vedios" src="https://www.youtube.com/embed/O6E1w5QF0tk"></iframe>
          </div>
          <!-- <div class="modal-footer">
            <button onclick="stopVideo()"
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Close
            </button>
          </div> -->
        </div>
      </div>
    </div>

      <!--Show pop up on page leave-->

@endsection  
<!-- @push('script')    
<script>
    
    function stopVideo() {
      $('iframe').attr('src', $('iframe').attr('src'));
            }
         
    document.addEventListener("DOMContentLoaded", () => {
            function counter(id, start, end, duration) {
              let obj = document.getElementById(id),
              current = start,
              range = end - start,
              increment = end > start ? 1 : -1,
              step = Math.abs(Math.floor(duration / range)),
              timer = setInterval(() => {
                current += increment;
                obj.textContent = current;
                if (current == end) {
                clearInterval(timer);
                }
              }, step);
            }
            counter("count1", 19500, {!! getDataHomePage('counter_one') !!}, 2500);
            counter("count2", 15, {!! getDataHomePage('counter_two') !!}, 1);
            counter("count3", 250, {!! getDataHomePage('counter_three') !!}, 10);
            counter("count4", 10, {!! getDataHomePage('counter_four') !!}, 1);
            
            });
        
        
</script>

      @endpush -->