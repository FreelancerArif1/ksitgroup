@include('layouts.default.header')
@include('layouts.default.navigation')
<style>
.latest_title{
  font-size: 16px;
  font-weight: 100 !important;
}
@media only screen and (min-width: 768px){
.single-blog .content {
    height: 190px !important;
}
}
</style>
<div class="page-title-area" style="background-image:url({{ asset('/assets/img/blo.jpeg') }});">
    <div class="d-table">
       <div class="d-table-cell">
          <div class="container">
             <div class="page-title-content">
                <h2> @if ($title) {{ $title }} @else Blog @endif </h2>
                <ul>
                   <li><a href="{{ url('/') }}">Home</a></li>
                   <li>@if ($title) {{ $title }} @else Blog @endif</li>
                </ul>
             </div>
          </div>
       </div>
    </div>
 </div>

 <section class="blog-section pt-100 pb-100">
    <div class="container">
       <div class="row">
          <div class="col-lg-8">
             <div class="row">

               @foreach($posts as $post) 
                <div class="col-lg-6 col-md-6 col-sm-6">
                   <div class="single-blog">
                     @if(file_exists('./uploads/images/'.$post->image) && $post->image !='' )
                     <img src="{{ asset('uploads/images/'.$post->image) }}" alt="" class="img-responisve">
                     @else
                     <img src="{{ asset('uploads/images/no-image.png') }}" alt="" class="img-responisve">
                     @endif
                      <div class="content">
                         <span> @if($post->metakey) {{ $post->metakey }}, @endif {{ date("M j, Y " , strtotime($post->created)) }}</span>
                         <h3>
                            <a href="{{ url('posts/read/'.$post->alias) }}"> {{  Str::limit($post->title, $limit =100, $end = '..') }}</a>
                         </h3>
                         <a href="{{ url('posts/read/'.$post->alias) }}" class="blog-btn">Read more +</a>
                      </div>
                   </div>
                </div>
                @endforeach
                
                
                <div class="col-lg-12 col-md-12">
                   <div class="pagination-area">
                      {!! $posts->links() !!}
                   </div>
                </div>
             </div>
          </div>
          <div class="col-lg-4 col-md-12">
             <aside class="widget-area" id="secondary">
               <section class="widget widget_huruma_posts_thumb">
                  <h3 class="widget-title">Lastest Blog</h3>
                  @php
                        use \Illuminate\Support\Str;
                        $blog = DB::table('tb_pages')->where('status', 'enable')->where('pagetype', 'post')->orderBy('pageID', 'DESC')->limit(8)->get();
                  @endphp
                  @if ($blog)
                  @foreach ($blog as $data)
                  <article class="item">
                     <a href="#" class="thumb">
                     <span class="fullimage cover" role="img" style="background-image: url({{ asset('uploads') }}/images/{{$data->image}})"></span>
                     </a>
                     <div class="info">
                        <time datetime="2019-06-30">{{ date('d M Y', strtotime($data->created)) }}</time>
                        <h4 class="title usmall">
                           <a class="latest_title" href="{{ url('posts/read/'.$data->alias) }}">{{  Str::limit($data->title, $limit = 45, $end = '..') }}</a>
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
