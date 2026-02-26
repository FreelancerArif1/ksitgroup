
 <div class="instagram-area">
    <div class="instagram-slides owl-carousel owl-theme">
        <!--
        @php
            $api_url = file_get_contents('https://v1.nocodeapi.com/arif/instagram/nqlwioJFCiGxmLTx');
            $response_data = json_decode($api_url);
            $user_data = $response_data->data;
        @endphp
      
 
            @if($user_data)
            @foreach($user_data as $data)
           <div class="instagram-box">
              <img src="{{ $data->media_url }}" alt="image">
              <div class="icon">
                 <i class="flaticon-instagram"></i>
              </div>
              <a href="https://www.instagram.com/arifindex22" target="_blank"></a>
           </div>
           @endforeach
           @endif
 
            -->


    </div>
 </div>