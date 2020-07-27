@extends('portal.portal-layout.master')
@section('content')

    <main id="mainContent" class="main-content">

        <div class="page-container ptb-10">
            <div class="container">
                <section class="sign-area panel p-40">

                    <!--error message*******************************************-->
                    <div class="row">
                        <div class="col-md-12 message-box">
                            @if($errors->count() > 0 )
                            <div class="alert alert-danger">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <h6>The following errors have occurred:</h6>
                                <ul>
                                    @foreach( $errors->all() as $message )
                                    <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            @if(Session::has('message'))
                            <div class="alert alert-success" role="alert">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                {{ Session::get('message') }}
                            </div> 
                            @endif

                            @if(Session::has('errormessage'))
                            <div class="alert alert-danger" role="alert">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                {{ Session::get('errormessage') }}
                            </div>
                            @endif
                        </div>
                    </div>


				    <div class="row">
				        <div class="col-md-3"></div>
				        <div class="col-md-6">
				            <h3 align="center"><strong> OTP Verification</strong></h3>
				                <div class="col-md-12">
				                    <form>
				                        <label><strong>Mobile Number<span class="symbol required-sign">*</span></strong></label>
				                        <input type="text" id="number" class="form-control" placeholder="+880********" value="+880">
				                        <div id="recaptcha-container"></div><br>
				                        <button type="button" onclick="phoneAuth();" class="btn btn-block common_background btn-lg">SendCode</button>
				                    </form>

				                </div><br>

				                <div class="col-md-12">

				                    <form>
				                        <label><strong>Please Give The Correct OTP<span class="symbol required-sign">*</span></strong></label>
				                        <input type="text" id="verificationCode" class="form-control" placeholder="Enter verification code"><br>
				                        <button type="button" onclick="codeverify();"  class="btn btn-block common_background btn-lg">Verify code</button>
				                    </form>

				                </div><br>

				        </div>
				        <div class="col-md-3"></div>
				    </div>


	<!-- The core Firebase JS SDK is always required and must be listed first -->
	<script src="https://www.gstatic.com/firebasejs/7.16.1/firebase-app.js"></script>

	<!-- TODO: Add SDKs for Firebase products that you want to use
	     https://firebase.google.com/docs/web/setup#available-libraries -->

	<script src="https://www.gstatic.com/firebasejs/7.16.0/firebase-auth.js"></script>

	<script src="https://www.gstatic.com/firebasejs/7.16.0/firebase-database.js"></script>

	<script>
	  // Your web app's Firebase configuration
	  var firebaseConfig = {
	    apiKey: "AIzaSyA0NP9Ea4RW_2aiK5JNTwnppKcCclXO6dE",
	    authDomain: "survey-36570.firebaseapp.com",
	    databaseURL: "https://survey-36570.firebaseio.com",
	    projectId: "survey-36570",
	    storageBucket: "survey-36570.appspot.com",
	    messagingSenderId: "206711659458",
	    appId: "1:206711659458:web:3c8acca0ea6693c5ca545b",
	    measurementId: "G-46WHZDGTDZ"
	  };
	  // Initialize Firebase
	  firebase.initializeApp(firebaseConfig);
	  firebase.analytics();
	</script>

	<script>

	    // var site_url = $('.site_url').val();
	    var site_url = "<?php echo 'http://localhost:8092/' ?>";
	    var number;
	    window.onload=function () {
	        render();
	    };
	    function render() {

	        /*window.recaptchaVerifier=new firebase.auth.RecaptchaVerifier('recaptcha-container');
	        recaptchaVerifier.render();*/

	        window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier(
	            "recaptcha-container",
	            {
	              size: "invisible",
	              callback: function(response) {
	                submitPhoneNumberAuth();
	              }
	            }
	        );
	    }
	    function phoneAuth() {
	        //get the number
	        number=document.getElementById('number').value;
	        //phone number authentication function of firebase
	        //it takes two parameter first one is number,,,second one is recaptcha

	        firebase.auth().signInWithPhoneNumber(number,window.recaptchaVerifier).then(function (confirmationResult) {
	            //s is in lowercase
	            window.confirmationResult=confirmationResult;
	            coderesult=confirmationResult;
	            console.log(coderesult);
	            // alert("Message sent successfully");
	            $('.message-box').html('<div class="alert alert-success alert-dismissible">\n' +
	                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +
	                                '<strong>Success! </strong> Message sent successfully.</div>');

	        }).catch(function (error) {
	            // alert(error.message);
	            $('.message-box').html('<div class="alert alert-danger alert-dismissible">\n' +
	                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +error.message+ '</div>');
	        });


	    }


	    function codeverify() {
	        var code=document.getElementById('verificationCode').value;
	        coderesult.confirm(code).then(function (result) {
	            // alert("Successfully registered");
	            $('.message-box').html('<div class="alert alert-success alert-dismissible">\n' +
	                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +
	                                '<strong>Success! </strong> Successfully registered.</div>');
	            var user=result.user;
	            console.log(user);
	            window.location.href = site_url+"/portal/final/redirect/page-"+number;
	        }).catch(function (error) {
	            // alert(error.message);
	             $('.message-box').html('<div class="alert alert-danger alert-dismissible">\n' +
	                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +error.message+ '</div>');
	        });
	    }

	</script>


                </section>
                <br/><br/><br/>
            </div>
        </div>


    </main>
@endsection
