@php
$team = DB::table('con_team')->where('status', 1)->orderBy('id', 'DESC')->limit(3)->get();
@endphp
@if ($team)
@foreach ($team as $data)
 <div class="col-lg-4 col-md-6 col-sm-6">
    <div class="team-item">
       <div class="image">
          <img src="{{ asset('uploads') }}/images/team/{{$data->image}}" alt="image">
          <ul class="social">
             <li>
                <a href="{{$data->facebook}}" target="_blank">
                <i class="bx bxl-facebook"></i>
                </a>
             </li>
             <li>
                <a href="{{$data->twitter}}" target="_blank">
                <i class="bx bxl-twitter"></i>
                </a>
             </li>
             <li>
                <a href="{{$data->linkedin}}" target="_blank">
                <i class="bx bxl-linkedin"></i>
                </a>
             </li>
             <li>
                <a href="{{$data->email}}" target="_blank">
                <i class="bx bxl-instagram"></i>
                </a>
             </li>
          </ul>
       </div>
       <div class="content">
          <h3>{{$data->name}}</h3>
          <span>{{$data->position}}</span>
       </div>
    </div>
 </div>
 @endforeach
 @endif