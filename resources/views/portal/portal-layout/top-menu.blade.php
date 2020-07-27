        <header id="mainHeader" class="main-header">

            <!-- Header Header -->
            <div class="header-header bg-white">
                <div class="container">
                
                    <div class="row mobile_app_ref mobile_app_shade" id="printOnly">

                        <?php
                            $agent_info= $_SERVER['HTTP_USER_AGENT'];

                            $pos = strpos($agent_info, "Android");
                            if ($pos == true) {
                                $platform ='Android';
                            }
                            $pos = strpos($agent_info, "iPhone");
                            if ($pos == true) {
                                $platform ='iPhone';
                            }
                            $pos = strpos($agent_info, "Windows");
                            if ($pos == true) {
                                $platform ='Windows';
                            }
                        ?>

                        <div class="col-md-6 pull-left ">
                            <img src="{{asset('assets/images/ficon.png')}}" alt="Icon">
                            Survey Mobile App Free</span></td>
                        </div>


                        @if (isset($platform) && $platform == 'Android')
                            <div class="col-md-6 pull-right">
                                <a style="text-decoration:none;" href="#">
                                    <img src="{{asset('assets/images/play_store.png')}}" alt="Icon">
                                </a>
                            </div>
                        @elseif (isset($platform) && $platform == 'iPhone')
                            <div class="col-md-6 pull-right">
                                <a style="text-decoration:none;" href="#">
                                    <img src="{{asset('assets/images/app_store.png')}}" border="0" alt="Icon">
                                </a>
                            </div>
                        @else
                            <div class="col-md-6 pull-right">
                                <a style="text-decoration:none;" href="#">
                                    <img src="{{asset('assets/images/play_store.png')}}" alt="Icon">
                                </a>
                            </div>
                        @endif

                    </div>

                    <div class="row row-rl-0 row-tb-20 row-md-cell">
                        <!-- #mobile view -->
                        <div id="printOnly">

                            <script>
                                function openNav() {
                                    document.getElementById("mySidenav").style.width = "250px";
                                }

                                function closeNav() {
                                    document.getElementById("mySidenav").style.width = "0";
                                }
                            </script>


                            <table>
                                <tr style="width:100%">

                                    <!-- <td  style="width:5%">
                                        <div id="mySidenav" class="sidenav">
                                            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a><br><br>
					                        <div class="side_content">
                                                <a href="#"><i class=""></i> Hello</a>
					                        </div>
                                        </div>
                                        <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776;</span>
                                    </td> -->


                                    <td style="width:50%">
                                        <a href="{{url('/')}}" class="logo main_logo screen_logo">
                                            <!-- <img src="{{asset('assets/images/profile.png')}}" alt="" width="250"> -->
                                            <h1 class="mb-40" >Survey</h1>
                                        </a>
                                    </td>


                                    @if(\Cookie::has('mobile'))
                                        <?php
                                            $cookie_value = \Cookie::get('mobile');
                                            $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$cookie_value)->first();
                                            $name = isset($participate_info->participate_name)? $participate_info->participate_name : $cookie_value;
                                            $first_name=explode(' ', $name);
                                        ?>
                                    <td style="width:15%">

                                        <div class="header-cart user_all_activity">
                                            <a href="{{url('/profile')}}">
                                                <span class="top_title header-icon fa fa-user"></span>
                                                <span class="title top_title_text">{{isset($first_name)? $first_name[0] : ''}}</span>
                                            </a>
                                        </div>
                                    </td>
                                    <td  style="width:15%">

                                        <div class="header-wishlist ml-20 user_all_activity">
                                            <a href="{{url('/portal/participate/logout'.$cookie_value)}}">
                                            <span class="top_title header-icon fa fa-sign-out"></span>
                                            <span class="title top_title_text">Log Out</span>
                                            </a>
                                        </div>
                                    </td>
                                    @else
                                    <!-- <td  style="width:15%">

                                        <div class="header-cart user_all_activity">
                                            <a href="{{url('/portal/login')}}" class="all_title">
                                                <span class="top_title header-icon fa fa-lock"></span>
                                                <span class="title top_title_text ">Log In</span>
                                            </a>
                                        </div>
                                    </td> -->
                                    <td style="width:15%">
                                        <div class="header-wishlist ml-20 user_all_activity">
                                            <!-- <a href="{{url('/portal/participate/registration')}}"> -->
                                            <a href="{{url('/portal/otp/verify')}}">
                                                <span class="top_title header-icon fa fa-user"></span>
                                                <span class="title top_title_text">Sign Up</span>
                                            </a>
                                        </div>
                                    </td>
                                    @endif
                                </tr>

                            </table>


                            <table style="width:100%; margin-top:15px;">
                                <tr>
                                    <td>
                                        <form action="{{url('/search/coupon/')}}" class="search-form" method="post"> 
                                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                                        <div class="input-group">
                                            <input type="text" name="search_text" class="form-control input-lg search-input" placeholder="Enter Keyword Here ..." required="required">
                                            <div class="input-group-btn">
                                                <div class="input-group">
                                                    <div class="input-group-btn">
                                                        <button type="submit" class="btn btn-lg btn-search btn-block">
                                                            <i class="fa fa-search font-16"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </form>
                                    </td>
                                </tr>
                            </table>


                        </div>
                        <!-- end mobile view -->

                        <div id="printMainSlider">

                            <div class="brand col-md-3 t-xs-center t-md-left valign-middle">
                                <a href="{{url('/')}}" class="logo">
                                        <!-- <img class="mb-40" src="{{asset('assets/images/profile.png')}}" alt="" width="250"> -->
                                        <h1 class="mb-40" >Survey</h1>
                                </a>
                            </div>
                            <div class="header-search col-md-9">
                                <div class="row row-tb-10 ">
                                    <div class="col-md-8 search-bar">
                                        <form action="{{url('/search/coupon/')}}" class="search-form" method="post"> 
                                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                                            <div class="input-group">
                                                <input type="text" name="search_text" class="form-control input-lg search-input" placeholder="Enter Keyword Here ..." required="required">
                                                <div class="input-group-btn">
                                                    <div class="input-group">
                                                        <div class="input-group-btn">
                                                            <button type="submit" class="btn btn-lg btn-search btn-block">
                                                                <i class="fa fa-search font-16"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-md-4 search-bar" align="right">


                                        @if(\Cookie::has('mobile'))
                                            <?php
                                                $cookie_value = \Cookie::get('mobile');
                                                $participate_info = \DB::table('participate_tbl')->where('participate_mobile',$cookie_value)->first();
                                                $name = isset($participate_info->participate_name)? $participate_info->participate_name : $cookie_value;
                                                $first_name=explode(' ', $name);
                                            ?>
                                            <div class="header-cart user_all_activity">
                                                <a href="{{url('/profile')}}">
                                                    <span class="top_title header-icon fa fa-user"></span>
                                                    <span class="title top_title_text">{{isset($first_name)? $first_name[0] : ''}}</span>
                                                </a>
                                            </div>          
                                            <div class="header-wishlist ml-20 user_all_activity">
                                                <a href="{{url('/portal/participate/logout')}}">
                                                <span class="top_title header-icon fa fa-sign-out"></span>
                                                <span class="title top_title_text">Log Out</span>
                                                </a>
                                            </div>
                                        @else
                                            <!-- <div class="header-cart user_all_activity">
                                                <a href="{{url('/portal/login')}}" class="all_title">
                                                    <span class="top_title header-icon fa fa-lock"></span>
                                                    <span class="title top_title_text ">Log In</span>
                                                </a>
                                            </div> -->
                                            <div class="header-wishlist ml-20 user_all_activity">
                                                <!-- <a href="{{url('/portal/participate/registration')}}"> -->
                                                <a href="{{url('/portal/otp/verify')}}">
                                                    <span class="top_title header-icon fa fa-user"></span>
                                                    <span class="title top_title_text">Join Now</span>
                                                </a>
                                            </div>
                                        @endif


                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <!-- End Header Header -->

            <div id="printMainSlider">

                <!-- Header Menu -->
                <div class="header-menu bg-blue">
                    <div class="container">
                        <nav class="nav-bar">
                            <div class="nav-header">
                                <span class="nav-toggle" data-toggle="#header-navbar">
    		                        <i></i>
    		                        <i></i>
    		                        <i></i>
    		                    </span>
                            </div>
                            <div id="header-navbar" class="nav-collapse">
                                <ul class="nav-menu">

                                    <li class="{{isset($page_desc) && ($page_desc=='') ? 'active' : ''}}">
                                        <a href="{{url('/main/home')}}">Home</a>
                                    </li>
                                    
                                    <li class="">
                                        <a href="{{url('/earn')}}">Earn History</a>
                                    </li>

                                    <li class="">
                                        <a href="{{url('/portal/gift/list')}}">Gift List</a>
                                    </li>

                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
                <!-- End Header Menu -->
            </div>


        </header>
        <!-- –––––––––––––––[ HEADER ]––––––––––––––– -->