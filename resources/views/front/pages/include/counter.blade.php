<section class="fun-fact pt-5 pd-5">

         <div class="container">

            <div class="row justify-content-center text-center">

               <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 pd-5">

               {!! getDataHomePage('counter_heading') !!}

               </div>

               <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">

                  <div class="year">

                     <span id="count1" class="d-inline  f1" ></span>

                     <h2 class="d-inline f1">+</h2>

                     <p>{!! getDataHomePage('counter_one_heading') !!}</p>

                  </div>

               </div>

               <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">

                  <div class="customer">

                     <span id="count2" class="d-inline f1"></span>

                     <h2 class="d-inline f1">+</h2>

                     <p>{!! getDataHomePage('counter_two_heading') !!}</p>

                  </div>

               </div>

               <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">

                  <div class="readers">

                     <span id="count3" class="d-inline f1"></span>

                     <h2 class="d-inline f1">+</h2>

                     <p>{!! getDataHomePage('counter_three_heading') !!}</p>

                  </div>

               </div>

               <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">

                  <div class="socialf">

                     <span id="count4" class="d-inline f1"></span>

                     <h2 class="d-inline f1">+</h2>

                     <p>{!! getDataHomePage('counter_four_heading') !!}</p>

                  </div>

               </div>

            </div>

         </div>

      </section>

      @push('script')    
<script>
    
   
         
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

      @endpush