@php
$testimonial = DB::table('con_testimonial')->where('status', 1)->orderBy('id', 'DESC')->get();
@endphp
@if ($testimonial)
@foreach ($testimonial as $data)
<div class="feedback-item">
<div class="content">
 <h3>{{$data->title}}</h3>
 <p>{{$data->description}}</p>
 <div class="info">
    <img src="{{ asset('uploads') }}/images/testimonial/{{$data->image}}" alt="image">
    <h4>{{$data->name}}</h4>
    <span>{{$data->proffesion}}</span>
 </div>
</div>
</div>
@endforeach
@endif