<section id="lp_video_sec" class="lp_sec_padding">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                       {!! getDataHomePage('vedio_heading') !!}
                    <div class="lp_video_text">
                        <div class="lp_video_icon">
                            <img class="img-fluid" src="{{asset('front/image/lp_video_icon1.png')}}" alt="">
                        </div>
                        <div>
                           {!! getDataHomePage('vedio_des_one') !!}
                        </div>
                    </div>
                    <div class="lp_video_text">
                        <div class="lp_video_icon">
                            <img class="img-fluid" src="{{asset('front/image/lp_video_icon2.png')}}" alt="">
                        </div>
                        <div>
                             {!! getDataHomePage('vedio_des_two') !!}
                        </div>
                    </div>
                    <div class="lp_video_text">
                        <div class="lp_video_icon">
                            <img class="img-fluid" src="{{asset('front/image/lp_video_icon3.png')}}" alt="">
                        </div>
                        <div>
                            {!! getDataHomePage('vedio_des_three') !!}
                        </div>
                    </div>
                    <div class="lp_video_btn">
                        <a href="{{route('subscription')}}">Get Started Now</a>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="lp_video_thubm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <img class="img-fluid" src="{{asset('front/image/video_thumb_icon.png')}}" alt="">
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
    <script>
        function stopVideo() {
        
           $('iframe').attr('src', $('iframe').attr('src'));
            }
    </script>