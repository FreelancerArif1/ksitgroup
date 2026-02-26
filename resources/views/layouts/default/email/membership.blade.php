<!DOCTYPE html>
<html lang="en-US">
	<head>
		<meta charset="utf-8">
	</head>
	<body>
        <div style="margin:0px auto; width:600px;">
            <div style="padding: 0px 0px; text-align:center;background:#b8632333;width:600px;">
                <img  src="http://mybeautifullife.foundation/uploads/logo.png" alt="" style="width: 100px; height:auto; object-fit:contain;margin:0 auto;">
            </div>
            @php
                var_dump($data);
            @endphp
            <div style="padding: 10px;width:578px;border:1px solid #b8632333;line-height: 28px;">
            <p>Hello  <b>{{ $data['full_name'] }}, </b> Your join request success.</p>
            <p>Now you are member of <a href="http://mybeautifullife.foundation/"> <strong>mybeautifullife.foundation</strong> </a> </p>
	     
			<p><strong>Your login access: </strong></p>
			<p><strong>Username: </strong> {{$data['username']}}</p>
			<p><strong>Email: </strong> {{$data['email']}}</p>
	
			<br>
			<p> <a href="http://mybeautifullife.foundation/user/login"><strong>Clcik</strong></a>  here to <a href="http://mybeautifullife.foundation/user/login"><strong>Login</strong></a></p>
            </div>
            <div style="background:#b8632333;color:#000; padding: 20px 0px; width:600px;margin: 0 auto;">
            	<p style="color:#000; margin: 0px 0px 0px 10px">Stay connect with <a style="color:#000;" href="http://mybeautifullife.foundation/">mybeautifullife.foundation</a> </p> 
            </div>
        </div>
	</body>
</html>
