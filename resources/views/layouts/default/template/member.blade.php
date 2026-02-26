@include('layouts.default.header')
@include('layouts.default.navigation')
<style>
.pagination {
    justify-content: center !important;
}

@media(min-width:768px){
    .team-item .image img {
    width: 100%;
    height: 320px !important;
    object-fit: cover !important;
}
}
.btn_site{
    cursor: pointer;
}

.popup_doal_description ul{
    padding: 0;
    list-style-type: none;
    color: #000;    
}
b{
    color:#000 !important;
}
.popup_doal_description p{
    color: #000; 
}

.popup_doal_description{
    padding-top: 5px;
    line-height: 35px;
}
.modal-body img {
      max-width: 100%;
      height: auto;
      width: 100%;
      object-fit: contain;
      padding-bottom: 10px;
  }

.modal-content ul{
   padding: 0px;
   list-style-type: none;
   line-height: 35px;
}  
</style>


  <!-- Modal -->
  <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">

   </div>
 </div>
<!--modal end-->



<div class="page-title-area"  style="background-image:url({{ asset('/assets/img/member.jpeg') }});">
    <div class="d-table">
       <div class="d-table-cell">
          <div class="container">
             <div class="page-title-content">
                <h2>{{ $category->title }}</h2>
                <ul>
                   <li><a href="/">Home</a></li>
                   <li>Member</li>
                </ul>
             </div>
          </div>
       </div>
    </div>
 </div>
 <section class="team-section pt-100 pb-70">
    <div class="container">
       <div class="team-title-area">
          <div class="row align-items-center">
             <div class="col-lg-7">
                <div class="section-title">
                   <span>
                   <i class="flaticon-support"></i>
                    Our Members
                   </span>
                   <h2>Talented Team behind My Beautiful life</h2>
                   <p>Quis ipsum suspendice consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendices gravida.</p>
                </div>
             </div>
             <div class="col-lg-5">
                <div class="team-btn">
                   <a href="{{route('contact.page')}}" class="optional-btn">
                   Meet Our Members
                   <i class="flaticon-right"></i>
                   </a>
                </div>
             </div>
          </div>
       </div>
       <div class="row">
        @if ($member)
        @foreach ($member as $data)
          <div class="col-lg-4 col-md-6 col-sm-6">
             <div class="team-item btn_site" data-id="{{$data->id}}" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                <div class="image">
                    @if($data->image)
                   <img src="{{ asset('uploads') }}/images/forum/{{$data->image}}" alt="image">
                   @else
                   <img src="{{ asset('uploads') }}/images/forum/demo.png" alt="image">
                   @endif
                   <ul class="social">
                      <li>
                         <a target="_blank" href="{{$data->facebook}}">
                         <i class="bx bxl-facebook"></i>
                         </a>
                      </li>
                      <li>
                         <a target="_blank" href="{{$data->twitter}}">
                         <i class="bx bxl-twitter"></i>
                         </a>
                      </li>
                      <li>
                         <a target="_blank" href="{{$data->linkedin}}">
                         <i class="bx bxl-linkedin"></i>
                         </a>
                      </li>
                      <li>
                         <a target="_blank" href="{{$data->category}}">
                         <i class="bx bxl-instagram"></i>
                         </a>
                      </li>
                   </ul>
                </div>
                <div class="content">
                    <h3>{{$data->full_name}}</h3>
                   <span>{{$data->profession}}</span>
                </div>
             </div>
          </div>
          @endforeach
          @endif
       </div>

       <div class="row">
           <div class="col-md-12">
               {{ $member->links() }}
           </div>
       </div>
    </div>
 </section>
 @include('layouts.default.section.instagram')

 <script>
    $(document).on('click', '.btn_site', function(){
        var id = $(this).attr('data-id');
        $.ajax({
               type:'POST',
               url:'{{url("forum-for-health-modal")}}',
               data:{_token: "{{ csrf_token() }}", id:id},
               success:function(response){
                  $('.modal-dialog-centered').html(response);
               }
            });
    });
    </script>
@include('layouts.default.footer')