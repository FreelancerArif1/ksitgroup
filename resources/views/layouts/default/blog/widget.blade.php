<style>
.widget_space{
padding-bottom:10px;
}    
</style>



<div class="widget">
  <div class="widget-title">
      <h2 class="title"> Other Events</h2>
  </div>
  <div class="w-lists">
    @foreach($popular as $pop)
      <div class="row mb-4 widget_space">
          <div class="col-md-3 image-thumb">
            <a href="{{ url('posts/read/'.$pop->alias) }}">
                <img src="{{ $pop->image }}" alt=""  >
              </a>
          </div>
          <div class="col-md-8">
              <a href="{{ url('posts/read/'.$pop->alias) }}">
              <h3> {{ $pop->title }} </h3>
              </a>      
                <div class="info ">
                      <i class="fa fa-eye "></i>  <span>  Views (<b> {{ $pop->views }} </b>)  </span>   
                      
                      <i class="icon-calendar3"></i>  <span> {{ date("M j, Y " , strtotime($pop->created)) }} </span> 
                      <!--<i class="fa fa-comment-o "></i>   <span>  0 comment(s)  </span> -->
                  </div>
          </div>
      </div>  
    @endforeach
  </div>
</div>    
</div>
