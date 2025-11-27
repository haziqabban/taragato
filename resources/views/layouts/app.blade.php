<!doctype html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Responsive Bootstrap 4 and web Application ui kit.">

    <title>{{ config('app.name', 'PropertyCRM') }}</title>

    <link rel="icon" href="{{ asset('assets/favicon.ico') }}" type="image/x-icon">

    {{-- Theme CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/jvectormap/jquery-jvectormap-2.0.3.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/morrisjs/morris.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/color_skins.css') }}">

<link rel="stylesheet" href="{{ asset('assets/plugins/dropzone/dropzone.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-select/css/bootstrap-select.css') }}">

<link rel="stylesheet" href="{{asset('assets/plugins/footable-bootstrap/css/footable.bootstrap.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/plugins/footable-bootstrap/css/footable.standalone.min.css')}} ">

<style>
/* Universal Placeholder Dark Gray */
::placeholder {
    color: #777 !important;
    opacity: 1 !important;
}

input::-webkit-input-placeholder,
textarea::-webkit-input-placeholder {
    color: #777 !important;
}

input::-moz-placeholder,
textarea::-moz-placeholder {
    color: #777 !important;
}

input:-ms-input-placeholder,
textarea:-ms-input-placeholder {
    color: #777 !important;
}
</style>


</head>
<body class="theme-blue">
<!-- Page Loader -->
<div class="page-loader-wrapper">
    <div class="loader">
        <div class="m-t-30">
            <img class="zmdi-hc-spin" src="{{ asset('assets/images/logo.svg') }}" width="48" height="48" alt="Compass">
        </div>
        <p>Please wait...</p>
    </div>
</div>
<!-- Overlay For Sidebars -->
<div class="overlay"></div>

<!-- Top Bar -->
<nav class="navbar">
    <div class="col-12">
        <div class="navbar-header">
            <a href="javascript:void(0);" class="bars"></a>
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo.svg') }}" width="30" alt="Compass">
                <span class="m-l-10">{{ config('app.name', 'Estate') }}</span>
            </a>
        </div>

        <ul class="nav navbar-nav navbar-left">
            <li>
                <a href="javascript:void(0);" class="ls-toggle-btn" data-close="true">
                    <i class="zmdi zmdi-swap"></i>
                </a>
            </li>
            <li class="hidden-sm-down">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search...">
                    <span class="input-group-addon">
                        <i class="zmdi zmdi-search"></i>
                    </span>
                </div>
            </li>
        </ul>

        <ul class="nav navbar-nav navbar-right">
            {{-- Notifications --}}
            <li class="dropdown">
                <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                    <i class="zmdi zmdi-notifications"></i>
                    <div class="notify"><span class="heartbit"></span><span class="point"></span></div>
                </a>
                <ul class="dropdown-menu dropdown-menu-right slideDown">
                    <li class="header">NOTIFICATIONS</li>
                    <li class="body">
                        <ul class="menu list-unstyled">
                            <li>
                                <a href="javascript:void(0);">
                                    <div class="icon-circle bg-blue"><i class="zmdi zmdi-account"></i></div>
                                    <div class="menu-info">
                                        <h4>8 New Members joined</h4>
                                        <p><i class="zmdi zmdi-time"></i> 14 mins ago</p>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);">
                                    <div class="icon-circle bg-amber"><i class="zmdi zmdi-shopping-cart"></i></div>
                                    <div class="menu-info">
                                        <h4>4 Sales made</h4>
                                        <p><i class="zmdi zmdi-time"></i> 22 mins ago</p>
                                    </div>
                                </a>
                            </li>
                            {{-- … keep or customize … --}}
                        </ul>
                    </li>
                    <li class="footer"><a href="javascript:void(0);">View All Notifications</a></li>
                </ul>
            </li>

            {{-- Tasks --}}
            <li class="dropdown">
                <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                    <i class="zmdi zmdi-flag"></i>
                    <div class="notify"><span class="heartbit"></span><span class="point"></span></div>
                </a>
                <ul class="dropdown-menu dropdown-menu-right slideDown">
                    <li class="header">TASKS</li>
                    <li class="body">
                        <ul class="menu tasks list-unstyled">
                            <li>
                                <a href="javascript:void(0);">
                                    <div class="progress-container progress-primary">
                                        <span class="progress-badge">Footer display issue</span>
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="86" aria-valuemin="0" aria-valuemax="100" style="width:86%;">
                                                <span class="progress-value">86%</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            {{-- … keep or customize … --}}
                        </ul>
                    </li>
                    <li class="footer"><a href="javascript:void(0);">View All</a></li>
                </ul>
            </li>

            {{-- Fullscreen --}}
            <li>
                <a href="javascript:void(0);" class="fullscreen hidden-sm-down" data-provide="fullscreen" data-close="true">
                    <i class="zmdi zmdi-fullscreen"></i>
                </a>
            </li>

            {{-- Logout --}}
            <li>
                <a href="#" class="mega-menu"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="zmdi zmdi-power"></i>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>

            {{-- Settings --}}
            <li class="">
                <a href="javascript:void(0);" class="js-right-sidebar" data-close="true">
                    <i class="zmdi zmdi-settings zmdi-hc-spin"></i>
                </a>
            </li>
        </ul>
    </div>
</nav>
<!-- /Top Bar -->

<!-- Left Sidebar -->
<aside id="leftsidebar" class="sidebar">
    <div class="menu">
        <ul class="list">
            <li>
                <div class="user-info">
                    <div class="image">
                        <a href="#"><img src="{{ asset('assets/images/profile_av.jpg') }}" alt="User"></a>
                    </div>
                    <div class="detail">
                        <h4>{{ Auth::user()->name ?? 'User' }}</h4>
                        <small>{{ Auth::user()->email ?? '' }}</small>
                    </div>
                    <a href="#" title="Calendar"><i class="zmdi zmdi-calendar"></i></a>
                    <a href="#" title="Inbox"><i class="zmdi zmdi-email"></i></a>
                    <a href="#" title="Contacts"><i class="zmdi zmdi-account-box-phone"></i></a>
                    <a href="#" title="Chat App"><i class="zmdi zmdi-comments"></i></a>
                    <a href="#" title="Sign out" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="zmdi zmdi-power"></i>
                    </a>
                </div>
            </li>

            <li class="header">MAIN</li>
            <li class="active open">
                <a href="{{ url('/dashboard') }}"><i class="zmdi zmdi-home"></i><span>Dashboard</span></a>
            </li>

            <li>
                <a href="javascript:void(0);" class="menu-toggle">
                    <i class="zmdi zmdi-city"></i><span>Property</span>
                </a>
                <ul class="ml-menu">
                    <li><a href="{{ route('properties.index') }}">Property List</a></li>
                    <li><a href="{{ route('properties.create') }}">Add Property</a></li>

                </ul>
            </li>

            <li>
                <a href="javascript:void(0);" class="menu-toggle">
                    <i class="zmdi zmdi-accounts-outline"></i>
                    <span>Agents</span>
                </a>
                <ul class="ml-menu">
                    <li><a href="{{ route('agents.index') }}">All Agents</a></li>
                    <li><a href="{{ route('agents.create') }}">Add Agent</a></li>
                    <li><a href="#">Agent Profile</a></li>
                    <li><a href="#">Agent Invoice</a></li>
                </ul>
            </li>
            <li>
                <a href="javascript:void(0);" class="menu-toggle">
                    <i class="zmdi zmdi-nature"></i><span>Plants</span>
                </a>
                <ul class="ml-menu">
                    <li><a href="{{ route('plants.create') }}">Add Plant</a></li>
                    <li><a href="{{ route('plants.index') }}">Plant List</a></li>
                    <li><a href="{{ route('species.index') }}">Species List</a></li>
                </ul>
            </li>
            <!-- <li>
                <a href="javascript:void(0);" class="menu-toggle">
                    <i class="zmdi zmdi-flower"></i><span>Species</span>
                </a>
                <ul class="ml-menu">
                  
                    <li><a href="{{ route('species.create') }}">Add Species</a></li>
                </ul>
            </li> -->
            <li>
                <a href="javascript:void(0);" class="menu-toggle">
                    <i class="zmdi zmdi-assignment"></i><span>Plant Entries</span>
                </a>
                <ul class="ml-menu">
                    <li><a href="{{ route('plant-entries.index') }}">Plant Entries List</a></li>
                    <li><a href="{{ route('plant-entries.create') }}">Add Plant Entry</a></li>
                </ul>
            </li>


            <li><a href="#"><i class="zmdi zmdi-pin"></i><span>Map</span></a></li>
            <li><a href="#"><i class="zmdi zmdi-file-text"></i><span>Reports</span></a></li>

        </ul>
    </div>
</aside>
<!-- /Left Sidebar -->

<!-- Right Sidebar -->
<aside id="rightsidebar" class="right-sidebar">
    <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#setting"><i class="zmdi zmdi-settings zmdi-hc-spin"></i></a></li>
        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#chat"><i class="zmdi zmdi-comments"></i></a></li>
        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#activity">Activity</a></li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane active slideRight" id="setting">
            <div class="slim_scroll">
                <div class="card">
                    <h6>Skins</h6>
                    <ul class="choose-skin list-unstyled">
                        <li data-theme="purple"><div class="purple"></div></li>
                        <li data-theme="blue" class="active"><div class="blue"></div></li>
                        <li data-theme="cyan"><div class="cyan"></div></li>
                        <li data-theme="green"><div class="green"></div></li>
                        <li data-theme="orange"><div class="orange"></div></li>
                        <li data-theme="blush"><div class="blush"></div></li>
                    </ul>
                </div>

                <div class="card">
                    <h6>Left Menu</h6>
                    <ul class="list-unstyled theme-light-dark">
                        <li><div class="t-light btn btn-default btn-simple btn-round">Light</div></li>
                        <li><div class="t-dark btn btn-default btn-round">Dark</div></li>
                    </ul>
                </div>

                <div class="card">
                    <h6>General Settings</h6>
                    <ul class="setting-list list-unstyled">
                        <li>
                            <div class="checkbox">
                                <input id="checkbox3" type="checkbox" checked>
                                <label for="checkbox3">Notifications</label>
                            </div>
                        </li>
                        <li>
                            <div class="checkbox">
                                <input id="checkbox4" type="checkbox" checked>
                                <label for="checkbox4">Auto Updates</label>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="card">
                    <h6>Account Settings</h6>
                    <ul class="setting-list list-unstyled">
                        <li>
                            <div class="checkbox">
                                <input id="checkbox5" type="checkbox" checked>
                                <label for="checkbox5">Offline</label>
                            </div>
                        </li>
                        <li>
                            <div class="checkbox">
                                <input id="checkbox6" type="checkbox" checked>
                                <label for="checkbox6">Location Permission</label>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Chat tab (optional demo content kept) --}}
        <div class="tab-pane right_chat pullUp" id="chat">
            <div class="slim_scroll">
                <div class="card">
                    <div class="search">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search...">
                            <span class="input-group-addon"><i class="zmdi zmdi-search"></i></span>
                        </div>
                    </div>
                </div>
                {{-- … demo items … --}}
            </div>
        </div>

        <div class="tab-pane slideRight" id="activity">
            <div class="slim_scroll">
                <div class="card">
                    <h6>Recent Activity</h6>
                    <ul class="list-unstyled activity">
                        <li>
                            <a href="javascript:void(0)">
                                <i class="zmdi zmdi-cake bg-blue"></i>
                                <div class="info">
                                    <h4>Admin Birthday</h4>
                                    <small>Will be Jan 01</small>
                                </div>
                            </a>
                        </li>
                        {{-- … demo items … --}}
                    </ul>
                </div>
            </div>
        </div>
    </div>
</aside>
<!-- /Right Sidebar -->

{{-- Chat Launcher (optional) --}}
<div class="chat-launcher"></div>
<div class="chat-wrapper">
    <div class="card">
        <div class="header">
            <ul class="list-unstyled team-info margin-0">
                <li class="m-r-15"><h2>Agent Team</h2></li>
                <li><img src="{{ asset('assets/images/xs/avatar2.jpg') }}" alt="Avatar"></li>
                <li><img src="{{ asset('assets/images/xs/avatar3.jpg') }}" alt="Avatar"></li>
                <li><img src="{{ asset('assets/images/xs/avatar4.jpg') }}" alt="Avatar"></li>
                <li><img src="{{ asset('assets/images/xs/avatar6.jpg') }}" alt="Avatar"></li>
                <li><a href="javascript:void(0);" title="Add Member"><i class="zmdi zmdi-plus-circle"></i></a></li>
            </ul>
        </div>
        <div class="body">
            <div class="chat-widget">
                <ul class="chat-scroll-list clearfix">
                    <li class="left float-left">
                        <img src="{{ asset('assets/images/xs/avatar3.jpg') }}" class="rounded-circle" alt="">
                        <div class="chat-info">
                            <a class="name" href="#">Alexander</a>
                            <span class="datetime">6:12</span>
                            <span class="message">Hello, John</span>
                        </div>
                    </li>
                    <li class="right">
                        <div class="chat-info">
                            <span class="datetime">6:15</span>
                            <span class="message">Hi, Alexander<br> How are you!</span>
                        </div>
                    </li>
                    {{-- … demo lines … --}}
                </ul>
            </div>
            <div class="input-group p-t-15">
                <input type="text" class="form-control" placeholder="Enter text here...">
                <span class="input-group-addon"><i class="zmdi zmdi-mail-send"></i></span>
            </div>
        </div>
    </div>
</div>

{{-- ======= MAIN CONTENT INJECTION POINT ======= --}}
<section class="content home">
    @yield('content')
</section>
{{-- ============================================ --}}

{{-- Theme JS --}}
<script src="{{ asset('assets/bundles/libscripts.bundle.js') }}"></script>
<script src="{{ asset('assets/bundles/vendorscripts.bundle.js') }}"></script>

<script src="{{ asset('assets/bundles/morrisscripts.bundle.js') }}"></script>
<script src="{{ asset('assets/bundles/jvectormap.bundle.js') }}"></script>
<script src="{{ asset('assets/bundles/knob.bundle.js') }}"></script>
<script src="{{ asset('assets/bundles/countTo.bundle.js') }}"></script>
<script src="{{ asset('assets/bundles/sparkline.bundle.js') }}"></script>

<script src="{{ asset('assets/bundles/mainscripts.bundle.js') }}"></script>
{{-- If your dashboard needs the demo page js --}}
<script src="{{ asset('assets/js/pages/index.js') }}"></script>
<script src="{{ asset('assets/plugins/dropzone/dropzone.js') }}"></script>
<script src="{{asset('assets/bundles/footable.bundle.js')}} "></script> <!-- Lib Scripts Plugin Js -->
<script src="{{asset('assets/js/pages/tables/footable.js')}} "></script><!-- Custom Js -->

</body>
</html>
