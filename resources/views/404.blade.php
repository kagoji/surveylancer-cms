<!DOCTYPE html>
<html lang="en">
<head>
    <title>404</title>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href='https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css' rel='stylesheet'>
    <link href="{{asset('assets/img/favicon.png')}}" type="image/x-icon" rel="shortcut icon">
</head>

<body>


<!--<div class="row m-0" style="padding: 10px;background: rgb(0,172,78);color: white;font-size: 25px">
   <a style="text-decoration: none;color: white" href="index.html"><p><b>My Sports</b></p></a>
</div> -->

<div class="container" style="background: rgb(0,172,78);margin-top: 10px">
    <div class="row m-0 p-0">
        <p style="color: white;font-size: 25px"><b>Sorry, something went wrong.</b></p>
    </div>
    <div class="row m-0 p-0">
    </div>
    <div class="row m-0 p-0" style="color: white; align-content: center;">
        <a href="{{url('/')}}" style="text-decoration: none;background: white;border-radius: 5px; text-align: center;"><button type="button" class="btn btn-outline-danger"> School Home</button></a>
    </div>
    <div class="row m-0 p-0">
        <div class="col-2"></div>
        <div class="col-8"><img src="{{asset('frontend/image/SurveyLancerLogo.png')}}" width="100%"/></div>
        <div class="col-2"></div>
    </div>
</div>

</body>
</html>