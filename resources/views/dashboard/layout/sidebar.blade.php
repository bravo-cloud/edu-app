<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from demo.plainadmin.com/ by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 06 Oct 2025 10:08:03 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="{{ asset('dash') }}/images/favicon.svg" type="image/x-icon" />
  <title>PlainAdmin Demo | Bootstrap 5 Admin Template</title>

  <!-- ========== All CSS files linkup ========= -->
  <link rel="stylesheet" href="{{ asset('dash') }}/css/bootstrap.min.css" />
  <link rel="stylesheet" href="{{ asset('dash') }}/css/lineicons.css" />
  <link rel="stylesheet" href="{{ asset('dash') }}/css/quill/bubble.css" />
  <link rel="stylesheet" href="{{ asset('dash') }}/css/quill/snow.css" />
  <link rel="stylesheet" href="{{ asset('dash') }}/css/fullcalendar.css" />
  <link rel="stylesheet" href="{{ asset('dash') }}/css/morris.css" />
  <link rel="stylesheet" href="{{ asset('dash') }}/css/datatable.css" />
  <link rel="stylesheet" href="{{ asset('dash') }}/css/main.css" />
</head>

<body>
  <!-- ======== Preloader =========== -->
  <div id="preloader">
    <div class="spinner"></div>
  </div>
  <!-- ======== Preloader =========== -->

  <!-- ======== sidebar-nav start =========== -->
  <aside class="sidebar-nav-wrapper">
    <div class="navbar-logo">
      <a href="index.html">
       <h1> Education App </h1>
      </a>
    </div>
    <nav class="sidebar-nav">
      <ul>
        <li class="nav-item nav-item-has-children">
          <a href="#0" data-bs-toggle="collapse" data-bs-target="#ddmenu_1" aria-controls="ddmenu_1"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="icon">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M8.74999 18.3333C12.2376 18.3333 15.1364 15.8128 15.7244 12.4941C15.8448 11.8143 15.2737 11.25 14.5833 11.25H9.99999C9.30966 11.25 8.74999 10.6903 8.74999 10V5.41666C8.74999 4.7263 8.18563 4.15512 7.50586 4.27556C4.18711 4.86357 1.66666 7.76243 1.66666 11.25C1.66666 15.162 4.83797 18.3333 8.74999 18.3333Z" />
                <path
                  d="M17.0833 10C17.7737 10 18.3432 9.43708 18.2408 8.75433C17.7005 5.14918 14.8508 2.29947 11.2457 1.75912C10.5629 1.6568 10 2.2263 10 2.91665V9.16666C10 9.62691 10.3731 10 10.8333 10H17.0833Z" />
              </svg>
            </span>
            <span class="text">Dashboard</span>
          </a>
          <ul id="ddmenu_1" class="collapse show dropdown-nav">
            <li>
              <a href="{{ route("dash.index") }}" class="active"> Dashboard </a>
            </li>


            @if (Auth::guard('manage')->check())


                        <li>
              <a href="{{ route('year.index') }}" class="active"> Years </a>
            </li>
                        <li>
              <a href="{{ route("sub.index") }}" class="active"> subjects </a>
            </li>





                        <li>
              <a href="{{ route("manager.index") }}" class="active"> Managers </a>
            </li>



                        <li>
              <a href="{{ route("message.index") }}" class="active"> Messags </a>
            </li>




             <li>
              <a href="{{ route("teacher.index") }}" class="active"> Teachers </a>
            </li>

            <li>
              <a href="marketing-dashboard.html">
                <span class="text">
                  Marketing <span class="pro-badge">Pro</span>
                </span>
              </a>
            </li>
               @endif



               @if (Auth::guard('tech')->check())
            <li>
              <a href="{{ route('course.index') }}">
                <span class="text">
                  Courses <span class="pro-badge">Pro</span>
                </span>
              </a>
            </li>
               @endif
          </ul>
        </li>





        <li class="nav-item nav-item-has-children">
         <a href="{{  route("manager.auth.logout")  }}" class="btn btn-outline-danger">logout</a>
        </li>







        <li class="nav-item nav-item-has-children">
          <a href="#0" class="collapsed" data-bs-toggle="collapse" data-bs-target="#ddmenu_77" aria-controls="ddmenu_77"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="icon">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M13.125 3.33337C13.125 2.9882 12.8452 2.70837 12.5 2.70837C12.1548 2.70837 11.875 2.9882 11.875 3.33337V5.83337H8.125V3.33337C8.125 2.9882 7.84518 2.70837 7.5 2.70837C7.15482 2.70837 6.875 2.9882 6.875 3.33337V5.83337H6.66667C5.74619 5.83337 5 6.57957 5 7.50004V10C5 12.3012 6.86548 14.1667 9.16667 14.1667H9.375V18.3334C9.375 18.6785 9.65483 18.9584 10 18.9584C10.3452 18.9584 10.625 18.6785 10.625 18.3334V14.1667H10.8333C13.1345 14.1667 15 12.3012 15 10V7.50004C15 6.57957 14.2538 5.83337 13.3333 5.83337H13.125V3.33337Z" />
              </svg>
            </span>
            <span class="text"> Form Plugins </span>
          </a>
          <ul id="ddmenu_77" class="collapse dropdown-nav">
            <li>
              <a href="form-edit.html">
                <span class="text">
                  QuillJs <span class="pro-badge">Pro</span>
                </span>
              </a>
            </li>
            <li>
              <a href="form-validation.html">
                <span class="text">
                  Form Validation <span class="pro-badge">Pro</span>
                </span>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item nav-item-has-children">
          <a href="#0" class="collapsed" data-bs-toggle="collapse" data-bs-target="#ddmenu_7" aria-controls="ddmenu_7"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="icon">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M4.16666 4.16675C4.16666 2.78604 6.77833 1.66675 9.99999 1.66675C13.2217 1.66675 15.8333 2.78604 15.8333 4.16675V4.57073C15.8027 4.60316 15.7678 4.637 15.7282 4.6722C15.4683 4.90251 15.0568 5.13848 14.4946 5.34931C13.3747 5.76924 11.7858 6.04175 9.99999 6.04175C8.21415 6.04175 6.62521 5.76924 5.5054 5.34931C4.94318 5.13848 4.53162 4.90251 4.27185 4.6722C4.23215 4.637 4.19726 4.60316 4.16666 4.57073V4.16675Z" />
                <path
                  d="M4.16666 6.10992V8.73742C4.19726 8.76983 4.23215 8.80367 4.27185 8.83883C4.53162 9.06917 4.94318 9.30517 5.5054 9.516C6.62521 9.93592 8.21415 10.2084 9.99999 10.2084C11.7858 10.2084 13.3747 9.93592 14.4946 9.516C15.0568 9.30517 15.4683 9.06917 15.7282 8.83883C15.7678 8.80367 15.8027 8.76983 15.8333 8.73742V6.10992C15.5592 6.26222 15.2563 6.39865 14.9335 6.51972C13.6404 7.00462 11.8961 7.29175 9.99999 7.29175C8.10394 7.29175 6.35954 7.00462 5.06649 6.51972C4.74364 6.39865 4.44074 6.26222 4.16666 6.10992Z" />
                <path
                  d="M15.8333 10.2766C15.5592 10.4289 15.2563 10.5653 14.9335 10.6864C13.6404 11.1712 11.8961 11.4584 9.99999 11.4584C8.10394 11.4584 6.35954 11.1712 5.06649 10.6864C4.74364 10.5653 4.44074 10.4289 4.16666 10.2766V12.904C4.19726 12.9365 4.23215 12.9703 4.27185 13.0055C4.53162 13.2358 4.94318 13.4718 5.5054 13.6826C6.62521 14.1025 8.21415 14.375 9.99999 14.375C11.7858 14.375 13.3747 14.1025 14.4946 13.6826C15.0568 13.4718 15.4683 13.2358 15.7282 13.0055C15.7678 12.9703 15.8027 12.9365 15.8333 12.904V10.2766Z" />
                <path
                  d="M15.8333 14.4432C15.5592 14.5956 15.2563 14.732 14.9335 14.8531C13.6404 15.3379 11.8961 15.6251 9.99999 15.6251C8.10394 15.6251 6.35954 15.3379 5.06649 14.8531C4.74364 14.732 4.44074 14.5956 4.16666 14.4432V15.8334C4.16666 17.2142 6.77833 18.3334 9.99999 18.3334C13.2217 18.3334 15.8333 17.2142 15.8333 15.8334V14.4432Z" />
              </svg>
            </span>
            <span class="text"> Data Tables </span>
          </a>
          <ul id="ddmenu_7" class="collapse dropdown-nav">
            <li>
              <a href="basic-table.html">
                <span class="text">
                  Basic Table <span class="pro-badge">Pro</span>
                </span>
              </a>
            </li>
            <li>
              <a href="tables-responsive.html">
                <span class="text">
                  Responsive Table <span class="pro-badge">Pro</span>
                </span>
              </a>
            </li>
            <li>
              <a href="datatables.html">
                <span class="text">
                  Data Table <span class="pro-badge">Pro</span>
                </span>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item nav-item-has-children">
          <a href="#0" class="collapsed" data-bs-toggle="collapse" data-bs-target="#ddmenu_8" aria-controls="ddmenu_8"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="icon">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M1.66666 1.04175C2.01183 1.04175 2.29166 1.32157 2.29166 1.66675V16.6667C2.29166 17.2421 2.75802 17.7084 3.33332 17.7084H18.3333C18.6785 17.7084 18.9583 17.9882 18.9583 18.3334C18.9583 18.6786 18.6785 18.9584 18.3333 18.9584H3.33332C2.06767 18.9584 1.04166 17.9324 1.04166 16.6667V1.66675C1.04166 1.32157 1.32148 1.04175 1.66666 1.04175Z" />
                <path
                  d="M4.16666 5.00008C4.16666 4.53985 4.53976 4.16675 4.99999 4.16675H8.33332C8.79357 4.16675 9.16666 4.53985 9.16666 5.00008V15.0001C9.16666 15.4603 8.79357 15.8334 8.33332 15.8334H4.99999C4.53976 15.8334 4.16666 15.4603 4.16666 15.0001V5.00008Z" />
                <path
                  d="M11.6667 8.33337C11.2064 8.33337 10.8333 8.70646 10.8333 9.16671V15C10.8333 15.4603 11.2064 15.8334 11.6667 15.8334H15C15.4603 15.8334 15.8333 15.4603 15.8333 15V9.16671C15.8333 8.70646 15.4603 8.33337 15 8.33337H11.6667Z" />
              </svg>
            </span>
            <span class="text"> Charts </span>
          </a>
          <ul id="ddmenu_8" class="collapse dropdown-nav">
            <li>
              <a href="chart-js.html">
                <span class="text">
                  ChartJs <span class="pro-badge">Pro</span>
                </span>
              </a>
            </li>
            <li>
              <a href="apex-chart.html">
                <span class="text">
                  Apex Chart <span class="pro-badge">Pro</span>
                </span>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="notification.html">
            <span class="icon">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M10.8333 2.50008C10.8333 2.03984 10.4602 1.66675 9.99999 1.66675C9.53975 1.66675 9.16666 2.03984 9.16666 2.50008C9.16666 2.96032 9.53975 3.33341 9.99999 3.33341C10.4602 3.33341 10.8333 2.96032 10.8333 2.50008Z" />
                <path
                  d="M17.5 5.41673C17.5 7.02756 16.1942 8.33339 14.5833 8.33339C12.9725 8.33339 11.6667 7.02756 11.6667 5.41673C11.6667 3.80589 12.9725 2.50006 14.5833 2.50006C16.1942 2.50006 17.5 3.80589 17.5 5.41673Z" />
                <path
                  d="M11.4272 2.69637C10.9734 2.56848 10.4947 2.50006 10 2.50006C7.10054 2.50006 4.75003 4.85057 4.75003 7.75006V9.20873C4.75003 9.72814 4.62082 10.2393 4.37404 10.6963L3.36705 12.5611C2.89938 13.4272 3.26806 14.5081 4.16749 14.9078C7.88074 16.5581 12.1193 16.5581 15.8326 14.9078C16.732 14.5081 17.1007 13.4272 16.633 12.5611L15.626 10.6963C15.43 10.3333 15.3081 9.93606 15.2663 9.52773C15.0441 9.56431 14.8159 9.58339 14.5833 9.58339C12.2822 9.58339 10.4167 7.71791 10.4167 5.41673C10.4167 4.37705 10.7975 3.42631 11.4272 2.69637Z" />
                <path
                  d="M7.48901 17.1925C8.10004 17.8918 8.99841 18.3335 10 18.3335C11.0016 18.3335 11.9 17.8918 12.511 17.1925C10.8482 17.4634 9.15183 17.4634 7.48901 17.1925Z" />
              </svg>
            </span>
            <span class="text">Notifications</span>
          </a>
        </li>
      </ul>
    </nav>
