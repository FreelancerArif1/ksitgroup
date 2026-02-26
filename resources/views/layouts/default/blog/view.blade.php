

@include('layouts.default.navigation')

<style>
h3{
   color: #404040;
    font-family: none;
    font-weight: 600;   
    font-size: 20px;
    line-height: 35px;
}   

h4{
   font-family: none;
}
.btn_primary{
   background: #85b155;
    border: 1px solid #85b155;
}
.blog-item .content h3 {
    font-size: 18px;
    padding-bottom: 10px;
}
.blog-item .content p {
    font-size: 14px;
}
.blog-item .content .blog-btn-one {
 padding: 5px 15px;
}

.blog-item {
    overflow: hidden;
}
p {

    color: #333;
}

.blog-item .image {
    position: relative;
    height: 250px;
}
.blog-details-desc .article-content .entry-meta ul li span , .blog-details-desc .article-content .entry-meta ul li a {
    color: #333;
}
.blog-details-desc{
   padding-bottom: 50px;
}
</style>


<div class="page-title-area">
    <div class="d-table">
       <div class="d-table-cell">
          <div class="container">
             <div class="page-title-content">
                @php
                    $cat = DB::table('tb_categories')->where('cid', $posts->cid)->first();
                @endphp
                <h2> @if($cat->name) {{ $cat->name }} @else Single Blog @endif </h2>
                <ul>
                   <li><a href="index.html">Home</a></li>
                   <li>{{ $posts->title }}</li>
                </ul>
             </div>
          </div>
       </div>
    </div>
 </div>
 <section class="blog-details-area ptb-100">
    <div class="container">
       <div class="row">
          <div class="col-lg-8 col-md-12">
             <div class="blog-details-desc">
                <div class="article-image">
                    @if(file_exists('./uploads/images/'.$posts->image) && $posts->image !='' )
                    <img src="{{ asset('uploads/images/'.$posts->image) }}" alt="" class="img-responisve">
                    @else
                    <img src="{{ asset('uploads/images/no-image.png') }}" alt="" class="img-responisve">
                    @endif
                </div>
                <div class="article-content">
                   <div class="entry-meta">
                      <ul>
                         <li>
                            <span>Posted On:</span>
                            <a href="#">{{ date("M j, Y " , strtotime($posts->created)) }}</a>
                         </li>
                         <li>
                            <span>Posted By:</span>
                            <a href="#">{{ ucwords($posts->username) }}</a>
                         </li>
                      </ul>
                   </div>
                   <h3>{{ $title }}</h3>
                   <p>{!! PostHelpers::formatContent($posts->note) !!} </p>
                </div>
             </div>







             <hr>

             <h4 class="blog-item-comment-title"><i class="icon-comment"></i> Comments </h4>
             @foreach($comments as $comm)
             <div class="blog-item-comments">
                
                 <div class="box-avatar">
                    
                 <?php //if(file_exists( './uploads/users/'.$comm->avatar) && $comm->avatar !='') { ?>
                     {{-- <img src="{{ asset('uploads/users').'/'.$comm->avatar }} " border="0" width="60" class="avatar" /> --}}
                 <?php  //} else { ?> 
                     {{-- <img alt="" src="http://www.gravatar.com/avatar/{{md5($comm->email) }}" width="60" class="avatar" /> --}}
                 <?php// } ?> 



                 
                  <img alt="" src="http://www.gravatar.com/avatar/{{md5($comm->email) }}" width="60" class="avatar" />
               







                 </div>
                 <div class="content">
                      <div class="info" >
                         {{ ucwords($comm->username) }} | 
                         {{ date("M j, Y " , strtotime($comm->posted)) }}
                     </div>
                     {!!$comm->comments !!}
                     <div class="tools">
                         @if(Session::get('gid') == '1' OR $comm->userID == Session::get('uid')) 
                         <a href="{{ url('posts/remove/'.$posts->pageID.'/'. $posts->alias.'/'.$comm->commentID) }}" class="text-danger remove"><i class="fa fa-minus-circle"></i> Remove  </a>
                         @endif
                     </div>
                 </div> 
             </div>
             @endforeach
             <div class="blog-item-comments">                   
                 <div class="box-avatar">
                     {!! SiteHelpers::avatar('60') !!}    
                 </div>
                 <div class="content">
                     <h4> Leave Comment </h4>
                      <form method="post"  action="{{ url('posts/comment') }}" parsley-validate novalidate class="form">
                     {{ csrf_field() }}
                         <textarea rows="5" placeholder="Leave comments here ...." class="form-control " required name="comments"></textarea><br />
                         <button type="submit" class="btn btn-primary btn_primary"> Submit Comment </button>    
                         <input type="hidden" name="pageID" value="{{ $posts->pageID }}" />    
                         <input type="hidden" name="alias" value="{{ $posts->alias }}" />                      
                     </form>
                 </div> 
             </div>




          </div>
          <div class="col-lg-4 col-md-12">
             <aside class="widget-area" id="secondary">
				<section class="widget widget_huruma_posts_thumb">
                    <h3 class="widget-title">Lastest Posts</h3>
                    @php
                           use \Illuminate\Support\Str;
                           $blog = DB::table('tb_pages')->where('status', 'enable')->where('pagetype', 'post')->orderBy('pageID', 'DESC')->limit(8)->get();
                     @endphp
                     @if ($blog)
                     @foreach ($blog as $data)
                    <article class="item">
                       <a href="#" class="thumb">
                       <span class="fullimage cover" role="img" style="background-image: url({{ asset('uploads') }}/images/{{ $data->image }})"></span>
                       </a>
                       <div class="info">
                          <time datetime="2019-06-30">  {{ date('d M Y', strtotime($data->created)) }}</time>
                          <h4 class="title usmall">
                             <a href="{{url('posts/read/')}}/{{ $data->alias }}"> {{  Str::limit($data->title, $limit = 55, $end = '..') }}</a>
                          </h4>
                       </div>
                       <div class="clear"></div>
                    </article>
                    @endforeach
                    @endif
                 </section>
             </aside>
          </div>
       </div>
    </div>
 </section>


 <section class="testimonials-section pb-30">
   <div class="container">
      <div class="section-title">
         <h2>What people say about our doctor ?</h2>
      </div>
      <div class="feedback-slider owl-carousel owl-theme">
        @include('layouts.default.section.testimonial')
      </div>
   </div>
</section>


<section class="blog-section pt-100 pb-70">
   <div class="container">
      <div class="row pb-4">
         <h2>Related Posts</h2>
      </div>
      <div class="row">
        @php
              $blog = DB::table('tb_pages')->where('status', 'enable')->where('pagetype', 'post')->where('cid', $posts->cid)->orderBy('pageID', 'DESC')->limit(4)->get();
        @endphp
        @if ($blog)
        @foreach ($blog as $data)

         <div class="col-lg-3 col-md-3">
            <div class="blog-item">
               <div class="image">
                  <img src="{{ asset('uploads') }}/images/{{ $data->image }}" alt="image">
               </div>
               <div class="content">
                  <span>@if($data->metakey) {{ $data->metakey }}, @endif {{ date('d M Y', strtotime($data->created)) }}</span>
                  <h3>{{  Str::limit($data->title, $limit = 60, $end = '..') }}</h3>
                  <p>{{  Str::limit($data->metadesc, $limit = 100, $end = '..') }}</p>
                  <a href="{{url('posts/read/')}}/{{ $data->alias }}" class="blog-btn-one">
                  Learn more
                  <i class="flaticon-plus"></i>
                  </a>
               </div>
            </div>
         </div>

         @endforeach
         @endif
      </div>
   </div>
</section>



 <script type="text/javascript">
   $(function(){
       $('.remove').on('click',function(){
           if(confirm('Remove comment ?'))
           {
               return true;
           }
           return false;
       })
   })
</script>