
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

  </style>


  <!-- Modal -->
  <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">

    </div>
  </div>
<!--modal end-->

<div class="page-title-area"  style="background-image:url({{ asset('/assets/img/media.jpeg') }});">
  <div class="d-table">
     <div class="d-table-cell">
        <div class="container">
           <div class="page-title-content">
              <h2>Media</h2>
              <ul>
                 <li><a href="{{url('/')}}">Home</a></li>
                 <li>Media</li>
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
                  Our Media
                 </span>
                 <h2>You Can Visit Our Media</h2>
              </div>
           </div>
        </div>
     </div>
     <div class="row">
      @php
          $media = DB::table('our_gallary')->where('status', 1)->orderBy('id', 'DESC')->paginate(6);
      @endphp
      @if ($media)
      @foreach ($media as $data)
        <div class="col-lg-4 col-md-6 col-sm-6">
           <div class="team-item btn_site" data-id="{{$data->id}}" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
              <div class="image">
                 <img src="{{ asset('uploads') }}/images/gallery/{{$data->image}}" alt="image">
              </div>
              <div class="content">
                <p>{{$data->title}}</p>
              </div>
           </div>
        </div>
        @endforeach
        @endif
     </div>

     <div class="row">
         <div class="col-md-12">
             {{ $media->links() }}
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
             url:'{{url("media-modal")}}',
             data:{_token: "{{ csrf_token() }}", id:id},
             success:function(response){
                $('.modal-dialog-centered').html(response);
             }
          });
  });
  </script>
@include('layouts.default.footer')