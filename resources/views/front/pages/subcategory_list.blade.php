@if($categories->design_type == 0)
   @include('front.pages.include.old_design')
@else
   @include('front.pages.include.new_design')
@endif