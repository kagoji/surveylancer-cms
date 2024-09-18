<div class="main-navigation navbar-collapse collapse">
    <!-- start: MAIN MENU TOGGLER BUTTON -->
    <div class="navigation-toggler">
        <i class="clip-chevron-left"></i>
        <i class="clip-chevron-right"></i>
    </div>
    <!-- end: MAIN MENU TOGGLER BUTTON -->
    <!-- start: MAIN NAVIGATION MENU -->
    <ul class="main-navigation-menu">
        @if(\Auth::user()->user_role == "admin")
            <li class="{{isset($page_title) && ($page_title=='Admin Dashboard') ? 'active' : ''}} ">
                <a href="{{url('admin/dashboard')}}"><i class="clip-home-3"></i>
                    <span class="title"> Dashboard </span>
                    <span class="selected"></span>
                </a>
            </li>
            <li class="{{isset($page_title) && ($page_title=='Admin Profile') ? 'active' : ''}} ">
                <a href="{{url('admin/profile')}}"><i class="clip-user-2"></i>
                    <span class="title"> My Profile </span>
                    <span class="selected"></span>
                </a>
            </li>

            <li class="{{(isset($page_title) && (strpos($page_title,'User')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> User Management </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu">
                    <li>
                        <a href="{{url('admin/user/management?tab=create_user')}}">
                            <span class="title"> Create User </span>
                        </a>
                    </li>
                    <li>
                        <a href="{{url('admin/user/management?tab=blocked_user')}}">
                            <span class="title"> Blocked User </span>
                        </a>
                    </li>

                    <li>
                        <a href="javascript:;">
                            User List <i class="icon-arrow"></i>
                        </a>
                        <ul class="sub-menu">
                            <li>
                                <a href="{{url('admin/user/management?tab=admins')}}">
                                    All Users
                                </a>
                            </li>
                            {{-- <li>
                                <a href="{{url('admin/user/management/participate?tab=participate')}}">
                                    All Users
                                </a>
                            </li> --}}
                            <!-- <li>
                                <a href="{{url('change/password/by/admin')}}">
                                    User Password Change
                                </a>
                            </li> -->
                        </ul>
                    </li>
                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Join Point')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Join Point </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Join Point') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Participate Join Point Create') ? 'active' : ''}}">
                        <a href="{{url('/participate/join/point/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Participate Join Point </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>



            <li class="{{(isset($page_title) && (strpos($page_title,'Profile Complete Point')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Profile Complete Point </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Profile Complete Point') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Profile Complete Point Create') ? 'active' : ''}}">
                        <a href="{{url('/profile/complete/point/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Profile Complete Point </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Category')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Category </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Category') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Category Create') ? 'active' : ''}}">
                        <a href="{{url('/category/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Category </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Category List') ? 'active' : ''}}">
                        <a href="{{url('/category/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Category List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Template Category Create') ? 'active' : ''}}">
                        <a href="{{url('/template/category/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Template Category Create</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Template Category List') ? 'active' : ''}}">
                        <a href="{{url('/template/category/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Template Category List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Zone')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Zone </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Zone') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Zone Create') ? 'active' : ''}}">
                        <a href="{{url('/zone/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Zone </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Zone List') ? 'active' : ''}}">
                        <a href="{{url('/zone/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Zone List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Surveyor')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Surveyor </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Surveyor') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Surveyor Create') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Surveyor </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Get All Pending Surveyor Content') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/pending/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Pending Surveyor List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Get All Surveyor Content') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Surveyor List</span>
                            <span class="selected"></span>
                        </a>
                    </li>


                    <li class="{{isset($page_title) && ($page_title=='Surveyor Assign') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/assign')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Surveyor Assign </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Surveyor Assign List') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/assign/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Surveyor Assign List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                </ul>
            </li>



            <li class="{{(isset($page_title) && (strpos($page_title,'Requester')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Requester </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Requester') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Requester Create') ? 'active' : ''}}">
                        <a href="{{url('/requester/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Requester </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Get All Requester Content') ? 'active' : ''}}">
                        <a href="{{url('/requester/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Requester List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>



            <li class="{{(isset($page_title) && (strpos($page_title,'Campaign')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Campaign </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Campaign') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Campaign Create') ? 'active' : ''}}">
                        <a href="{{url('/campaign/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Campaign </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    
                    <li class="{{isset($page_title) && ($page_title=='Get All Campaign Content') ? 'active' : ''}}">
                        <a href="{{url('/campaign/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Campaign List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Active Campaign List') ? 'active' : ''}}">
                        <a href="{{url('/participate/campaign/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Active Campaign List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Campaign Payment') ? 'active' : ''}}">
                        <a href="{{url('/campaign/payment')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Campaign Payment </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    
                    <li class="{{isset($page_title) && ($page_title=='Campaign Payment List') ? 'active' : ''}}">
                        <a href="{{url('/campaign/payment/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Campaign Payment List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Campaign Survey Countdown') ? 'active' : ''}}">
                        <a href="{{url('/question/campaign/participate/countdown')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Campaign Realtime Report</span>
                            <span class="selected"></span>
                        </a>
                    </li>


                    <li class="{{isset($page_title) && ($page_title=='Campaign Final Report') ? 'active' : ''}}">
                        <a href="{{url('/campaign/final/report')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Campaign Final Report</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    
                    <!-- <li class="{{isset($page_title) && ($page_title=='Date Wise Campaign Countdown') ? 'active' : ''}}">
                        <a href="{{url('date/wise/survey/countdown')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Date Wise Campaign Countdown</span>
                            <span class="selected"></span>
                        </a>
                    </li> -->


                    <li class="{{isset($page_title) && ($page_title=='Campaign Participate List') ? 'active' : ''}}">
                        <a href="{{url('/campaign/participate/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Campaign Participate List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                </ul>
            </li>

            
        

            <li class="{{(isset($page_title) && (strpos($page_title,'Question')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Question </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Question') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Question Create') ? 'active' : ''}}">
                        <a href="{{url('/question/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Question </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Get All Question Content') ? 'active' : ''}}">
                        <a href="{{url('/question/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Question List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Demo Question Create') ? 'active' : ''}}">
                        <a href="{{url('/demo/question/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title">Demo Question Create</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Get All Demo Question Content') ? 'active' : ''}}">
                        <a href="{{url('/demo/question/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Demo Question List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Question Answer List') ? 'active' : ''}}">
                        <a href="{{url('/question/answer/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Question Answer List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Text Question Answer Countdown') ? 'active' : ''}}">
                        <a href="{{url('/text/question/answer/participate/countdown')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Text Question Answer Countdown</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    
                    <li class="{{isset($page_title) && ($page_title=='Question Audio Answer List') ? 'active' : ''}}">
                        <a href="{{url('/question/audio/answer/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Question Audio Answer List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                </ul>
            </li>



            <!-- <li class="{{(isset($page_title) && (strpos($page_title,'Participate')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Participate </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Participate') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Add Participate') ? 'active' : ''}}">
                        <a href="{{url('/participate/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Participate </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Participate List') ? 'active' : ''}}">
                        <a href="{{url('/participate/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Participate List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li> -->


            <li class="{{(isset($page_title) && (strpos($page_title,'Gift')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Gift </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Gift') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Gift Create') ? 'active' : ''}}">
                        <a href="{{url('/gift/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Gift </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Gift List') ? 'active' : ''}}">
                        <a href="{{url('/gift/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Gift List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="{{(isset($page_title) && (strpos($page_title,'Earn Payment')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Earn  </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Earn') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Earn Payment') ? 'active' : ''}}">
                        <a href="{{url('/earn/payment')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Earn </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Participate Earn Payment List') ? 'active' : ''}}">
                        <a href="{{url('/participate/earn/payment/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Participate Earn List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Survey Earn Payment List') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/earn/payment/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Surveyor Earn List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Push')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Push  </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Push') !== false) ) ? 'block':'active'}};">

                    <li class="{{isset($page_title) && ($page_title=='Add Campaign Alert Push') ? 'active' : ''}}">
                        <a href="{{url('/campaign/alert/push/send')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Campaign Alert Push Send </span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Link Open Push') ? 'active' : ''}}">
                        <a href="{{url('/link-open/push/send')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Link Open Push </span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Event or News Push Send') ? 'active' : ''}}">
                        <a href="{{url('/event-news/push/send')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title">Add Event or News Push </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='User Profile Push Send List') ? 'active' : ''}}">
                        <a href="{{url('/user-profile/push/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">User Profile Push List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='All Notification Push Send List') ? 'active' : ''}}">
                        <a href="{{url('/all-notification/push/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">All Notification List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>



            <li class="{{(isset($page_title) && (strpos($page_title,'Slider')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Slider </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Slider') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Slider Create') ? 'active' : ''}}">
                        <a href="{{url('/slider/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Slider </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Slider List') ? 'active' : ''}}">
                        <a href="{{url('/slider/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Slider List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    
                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'News')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> News </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'News') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='News Create') ? 'active' : ''}}">
                        <a href="{{url('/news/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add News </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='News List') ? 'active' : ''}}">
                        <a href="{{url('/news/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">News List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>

            

            <li class="{{(isset($page_title) && (strpos($page_title,'Mail Page')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Send Mail  </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Mail Page') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Mail Page') ? 'active' : ''}}">
                        <a href="{{url('/mail/page')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Mail Page </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>



            <li class="{{(isset($page_title) && (strpos($page_title,'SMS')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> SMS  </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'SMS Send') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='SMS Send') ? 'active' : ''}}">
                        <a href="{{url('/sms/send')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> SMS Send </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="{{(isset($page_title) && (strpos($page_title,'Report')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Analytics Report </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Partner') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='NPS Report') ? 'active' : ''}}">
                        <a href="{{url('/final/nps/report')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> NPS Report </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='CES Report') ? 'active' : ''}}">
                        <a href="{{url('/final/ces/report')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">CES Report</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='CSAT Report') ? 'active' : ''}}">
                        <a href="{{url('/final/csat/report')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">CSAT Report</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="{{(isset($page_title) && (strpos($page_title,'Partner')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Partner </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Partner') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Partner Create') ? 'active' : ''}}">
                        <a href="{{url('/partner/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Partner </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Partner List') ? 'active' : ''}}">
                        <a href="{{url('/partner/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Partner List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Trafic')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Trafic </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Trafic') !== false) ) ? 'block':'active'}};">

                    <li class="{{isset($page_title) && ($page_title=='Trafic Countdown') ? 'active' : ''}}">
                        <a href="{{url('/admin/trafic/countdown')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Partner Countdown</span>
                            <span class="selected"></span>
                        </a>
                    </li>


                </ul>
            </li>



            <li class="{{(isset($page_title) && (strpos($page_title,'Target')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Target User Panel</span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Target') !== false) ) ? 'block':'active'}};">

                    <li class="{{isset($page_title) && ($page_title=='Target Customer List') ? 'active' : ''}}">
                        <a href="{{url('/target/user/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i> 
                            <span class="title">Target User List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Target Customer Create') ? 'active' : ''}}">
                        <a href="{{url('/target/user/create')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Target User Create</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Subscriber')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Subscriber </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Subscriber') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Subscriber List') ? 'active' : ''}}">
                        <a href="{{url('/subscriber/list')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Subscriber List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="{{(isset($page_title) && (strpos($page_title,'Cpv')!== false )) ? 'active' : ''}}">
                
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Cpv</span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>

                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Cpv') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Cpv Bank List') ? 'active':''}}">
                        <a href="{{url('/cpv/bank/list')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Manage Cpv Bank</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Cpv Customer') ? 'active':''}}">
                        <a href="{{url('/cpv/customer/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i> 
                            <span class="title">Cpv Customer</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Cpv Question Create') ? 'active':''}}">
                        <a href="{{url('/cpv/question/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title">Cpv Question Create</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title == 'Cpv Questions List') ? 'active' : ''}}">
                        <a href="{{url('/cpv/question/list')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title">Cpv Question List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Cpv Requests') ? 'active' : ''}}">
                        <a href="{{url('/cpv/requests/list')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title">Cpv Requests List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>
        
        @elseif(\Auth::user()->user_role == "requester")

            <li class="{{isset($page_title) && ($page_title=='Requester Dashboard') ? 'active' : ''}} ">
                <a href="{{url('requester/dashboard')}}"><i class="clip-home-3"></i>
                    <span class="title"> Dashboard </span>
                    <span class="selected"></span>
                </a>
            </li>
            <li class="{{isset($page_title) && ($page_title=='Requester Profile') ? 'active' : ''}} ">
                <a href="{{url('/requester/profile')}}"><i class="clip-user-2"></i>
                    <span class="title"> My Profile </span>
                    <span class="selected"></span>
                </a>
            </li>



            <li class="{{(isset($page_title) && (strpos($page_title,'Campaign')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Campaign </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Campaign') !== false) ) ? 'block':'active'}};">

                    <li class="{{isset($page_title) && ($page_title=='Campaign Create') ? 'active' : ''}}">
                        <a href="{{url('/requester/campaign/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Campaign </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    
                    <li class="{{isset($page_title) && ($page_title=='Get All Campaign Content') ? 'active' : ''}}">
                        <a href="{{url('/requester/campaign/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Campaign List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Campaign Status') ? 'active' : ''}}">
                        <a href="{{url('/requester/campaign/final/report')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Campaign Status</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <!-- <li class="{{isset($page_title) && ($page_title=='Campaign Participate Countdown') ? 'active' : ''}}">
                        <a href="{{url('/requester/campaign/participate/countdown')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Campaign Countdown</span>
                            <span class="selected"></span>
                        </a>
                    </li> -->


                    <!-- <li class="{{isset($page_title) && ($page_title=='Date Wise Requester Campaign Countdown') ? 'active' : ''}}">
                        <a href="{{url('/requester/date/wise/survey/countdown')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Date Wise Campaign Countdown</span>
                            <span class="selected"></span>
                        </a>
                    </li> -->


                    <!-- <li class="{{isset($page_title) && ($page_title=='Text Answer Campaign Countdown') ? 'active' : ''}}">
                        <a href="{{url('/requester/text/question/answer/participate/countdown')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Text Answer Countdown</span>
                            <span class="selected"></span>
                        </a>
                    </li> -->


                </ul>
            </li>
            

            <li class="{{(isset($page_title) && (strpos($page_title,'Question')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Question </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Question') !== false) ) ? 'block':'active'}};">
                    <li class="{{isset($page_title) && ($page_title=='Requester Question Create') ? 'active' : ''}}">
                        <a href="{{url('/requester/question/create')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> Add Question </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Get All Question Content') ? 'active' : ''}}">
                        <a href="{{url('/requester/question/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Question List</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Report')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Analytics Report </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Partner') !== false) ) ? 'block':'active'}};">
                    <!-- <li class="{{isset($page_title) && ($page_title=='Requester NPS Report') ? 'active' : ''}}">
                        <a href="{{url('/requester/nps/report')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> NPS Report </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Requester CES Report') ? 'active' : ''}}">
                        <a href="{{url('/requester/ces/report')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">CES Report</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='Requester CSAT Report') ? 'active' : ''}}">
                        <a href="{{url('/requester/csat/report')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">CSAT Report</span>
                            <span class="selected"></span>
                        </a>
                    </li> -->
                    <li class="{{isset($page_title) && ($page_title=='NPS Report') ? 'active' : ''}}">
                        <a href="{{url('/requester/final/nps/report')}}">
                            <i class="clip-plus-circle"></i>
                            <span class="title"> NPS Report </span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='CES Report') ? 'active' : ''}}">
                        <a href="{{url('/requester/final/ces/report')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">CES Report</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                    <li class="{{isset($page_title) && ($page_title=='CSAT Report') ? 'active' : ''}}">
                        <a href="{{url('/requester/final/csat/report')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">CSAT Report</span>
                            <span class="selected"></span>
                        </a>
                    </li>
                </ul>
            </li>

            
            <li class="{{(isset($page_title) && (strpos($page_title,'Payment')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Payment </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Payment') !== false) ) ? 'block':'active'}};">


                    <li class="{{isset($page_title) && ($page_title=='Requester Payment List') ? 'active' : ''}}">
                        <a href="{{url('/requester/payment/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Requester Payment History</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                </ul>
            </li>

            <li class="{{isset($page_title) && ($page_title=='Requester Self Learning') ? 'active' : ''}} ">
                <a href="{{url('requester/self/learning')}}"><i class="clip-home-3"></i>
                    <span class="title"> Self Learning </span>
                    <span class="selected"></span>
                </a>
            </li>

        @elseif(\Auth::user()->user_role == "surveyer")

            <li class="{{isset($page_title) && ($page_title=='Surveyer Dashboard') ? 'active' : ''}} ">
                <a href="{{url('surveyer/dashboard')}}"><i class="clip-home-3"></i>
                    <span class="title"> Dashboard </span>
                    <span class="selected"></span>
                </a>
            </li>
            <li class="{{isset($page_title) && ($page_title=='Surveyer Profile') ? 'active' : ''}} ">
                <a href="{{url('surveyer/profile')}}"><i class="clip-user-2"></i>
                    <span class="title"> My Profile </span>
                    <span class="selected"></span>
                </a>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Campaign')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Campaign </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Campaign') !== false) ) ? 'block':'active'}};">

                    <li class="{{isset($page_title) && ($page_title=='Active Campaign List') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/participate/campaign/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Active Campaign List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    <li class="{{isset($page_title) && ($page_title=='Surveyer Campaign Answer List') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/question/answer/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Question Answer List</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                    
                    <li class="{{isset($page_title) && ($page_title=='Surveyer Campaign Participate Countdown') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/participate/countdown')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Surveyor Participate Countdown</span>
                            <span class="selected"></span>
                        </a>
                    </li>


                </ul>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Payment')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Payment </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Payment') !== false) ) ? 'block':'active'}};">


                    <li class="{{isset($page_title) && ($page_title=='Surveyer Payment List') ? 'active' : ''}}">
                        <a href="{{url('/surveyer/payment/list')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Surveyor Payment History</span>
                            <span class="selected"></span>
                        </a>
                    </li>

                </ul>
            </li>


        @elseif(\Auth::user()->user_role == "partner")

            <li class="{{isset($page_title) && ($page_title=='Partner Dashboard') ? 'active' : ''}} ">
                <a href="{{url('partner/dashboard')}}"><i class="clip-home-3"></i>
                    <span class="title"> Dashboard </span>
                    <span class="selected"></span>
                </a>
            </li>
            <li class="{{isset($page_title) && ($page_title=='Partner Profile') ? 'active' : ''}} ">
                <a href="{{url('/partner/profile')}}"><i class="clip-user-2"></i>
                    <span class="title"> My Profile </span>
                    <span class="selected"></span>
                </a>
            </li>


            <li class="{{(isset($page_title) && (strpos($page_title,'Trafic')!== false )) ? 'active' : ''}}">
                <a href="javascript:void (0)">
                    <i class="fa fa-file-text" aria-hidden="true"></i>
                    <span class="title"> Trafic </span><i class="icon-arrow"></i>
                    <span class="selected"></span>
                </a>
                <ul class="sub-menu" style="display: {{( isset($page_title) && (strpos($page_title,'Trafic') !== false) ) ? 'block':'active'}};">

                    <li class="{{isset($page_title) && ($page_title=='Partner Participate Countdown') ? 'active' : ''}}">
                        <a href="{{url('/trafic/countdown')}}">
                            <i class="fa fa-tasks" aria-hidden="true"></i>
                            <span class="title">Partner Countdown</span>
                            <span class="selected"></span>
                        </a>
                    </li>


                </ul>
            </li>

        @else
            <li class="active">
                <a href="{{url('dashboard')}}">
                    <i class="clip-home-3"></i>
                </a>
            </li>
        @endif
    </ul>
    <!-- end: MAIN NAVIGATION MENU -->
</div>