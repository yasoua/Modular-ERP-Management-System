<style>
    /* Apply styles to the ul element to set a fixed height and enable scrolling */
    ul.custom {
        height: 350px;
        overflow-y: scroll; /* Enable vertical scrolling */
        /*border: 1px solid #ccc; !* Add a border for visual clarity *!*/
        /* Customize scrollbar styles */
        scrollbar-width: thin; /* For Firefox */
        scrollbar-color: #999 transparent; /* For Firefox */
    }

    /* Style for list items (li) */
    li.custom {
        padding: 10px;
        /*border-bottom: 1px solid #ccc; !* Add a separator between list items *!*/
    }

    /* Customize scrollbar styles for WebKit browsers (Chrome, Safari) */
    ul::-webkit-scrollbar {
        width: 10px; /* Set scrollbar width */
    }

    ul::-webkit-scrollbar-thumb {
        background-color: #999; /* Set scrollbar thumb color */
        border-radius: 5px; /* Add rounded corners to the thumb */
    }

    ul::-webkit-scrollbar-track {
        background-color: transparent; /* Set scrollbar track color */
    }
</style>


<nav class="navbar">
  <a href="#" class="sidebar-toggler">
    <i data-feather="menu"></i>
  </a>

    <div class="d-sm-flex d-md-flex d-lg-flex align-items-center">
        {{--<nav class="page-breadcrumb ">
            <ol class="breadcrumb ">
                <li class="breadcrumb-item active"><a href="#">الرئيسية</a></li>
                <li class="breadcrumb-item " aria-current="page">الملاك</li>
            </ol>
        </nav>--}}
{{--        <div class="row">--}}
{{--            <div class="col-12">--}}
               {{-- <a class="nav-link d-flex ms-3 fs-5" href="" >
                    <i data-feather="plus"></i>
                     <span class="mx-1">اضافة </span><span>موظف</span>
--}}{{--                    <div class=""></div>--}}{{--
                </a>--}}
{{--            </div>--}}
{{--        </div>--}}

        <div class="col-sm-1 col-lg-12 offset-sm-0 offset-lg-6 d-flex justify-content-end">
            <span class="fs-4"> وزارة التربية/</span>
            <span class="fs-4 ms-1"> مديرية تربية الحمدانية</span>
        </div>
        <div class="col-sm-1 col-lg-12 pe-0 offset-sm-0 offset-lg-0 justify-content-end">

            <div class="navbar-content">


                {{--<form class="search-form">
                  <div class="input-group">
                    <div class="input-group-text">
                      <i data-feather="search"></i>
                    </div>
                    <input type="text" class="form-control" id="navbarForm" placeholder="Search here...">
                  </div>
                </form>--}}
                <ul class="navbar-nav">
                    {{--<li class="nav-item dropdown">
                      --}}{{--<a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img src="{{ url('assets/images/flags/us.svg') }}" class="wd-20 me-1" title="us" alt="us"> <span class="ms-1 me-1 d-none d-md-inline-block">English</span>
                      </a>--}}{{--
                      <div class="dropdown-menu" aria-labelledby="languageDropdown">
                        <a href="javascript:;" class="dropdown-item py-2"> <img src="{{ url('assets/images/flags/us.svg') }}" class="wd-20 me-1" title="us" alt="us"> <span class="ms-1"> English </span></a>
                        <a href="javascript:;" class="dropdown-item py-2"> <img src="{{ url('assets/images/flags/fr.svg') }}" class="wd-20 me-1" title="fr" alt="fr"> <span class="ms-1"> French </span></a>
                        <a href="javascript:;" class="dropdown-item py-2"> <img src="{{ url('assets/images/flags/de.svg') }}" class="wd-20 me-1" title="de" alt="de"> <span class="ms-1"> German </span></a>
                        <a href="javascript:;" class="dropdown-item py-2"> <img src="{{ url('assets/images/flags/pt.svg') }}" class="wd-20 me-1" title="pt" alt="pt"> <span class="ms-1"> Portuguese </span></a>
                        <a href="javascript:;" class="dropdown-item py-2"> <img src="{{ url('assets/images/flags/es.svg') }}" class="wd-20 me-1" title="es" alt="es"> <span class="ms-1"> Spanish </span></a>
                      </div>
                    </li>--}}
                    {{--  <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="appsDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i data-feather="grid"></i>
                        </a>
                        <div class="dropdown-menu p-0" aria-labelledby="appsDropdown">
                          <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                            <p class="mb-0 fw-bold">Web Apps</p>
                            <a href="javascript:;" class="text-muted">Edit</a>
                          </div>
                          <div class="row g-0 p-1">
                            <div class="col-3 text-center">
                              <a href="{{ url('/apps/chat') }}" class="dropdown-item d-flex flex-column align-items-center justify-content-center wd-70 ht-70"><i data-feather="message-square" class="icon-lg mb-1"></i><p class="tx-12">Chat</p></a>
                            </div>
                            <div class="col-3 text-center">
                              <a href="{{ url('/apps/calendar') }}" class="dropdown-item d-flex flex-column align-items-center justify-content-center wd-70 ht-70"><i data-feather="calendar" class="icon-lg mb-1"></i><p class="tx-12">Calendar</p></a>
                            </div>
                            <div class="col-3 text-center">
                              <a href="{{ url('/email/inbox') }}" class="dropdown-item d-flex flex-column align-items-center justify-content-center wd-70 ht-70"><i data-feather="mail" class="icon-lg mb-1"></i><p class="tx-12">Email</p></a>
                            </div>
                            <div class="col-3 text-center">
                              <a href="{{ url('/general/profile') }}" class="dropdown-item d-flex flex-column align-items-center justify-content-center wd-70 ht-70"><i data-feather="instagram" class="icon-lg mb-1"></i><p class="tx-12">Profile</p></a>
                            </div>
                          </div>
                          <div class="px-3 py-2 d-flex align-items-center justify-content-center border-top">
                            <a href="javascript:;">View all</a>
                          </div>
                        </div>
                      </li>--}}

                    {{-- <li class="nav-item dropdown">
                       <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                         <i data-feather="mail"></i>
                       </a>
                       <div class="dropdown-menu p-0" aria-labelledby="messageDropdown">
                         <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                           <p>9 New Messages</p>
                           <a href="javascript:;" class="text-muted">Clear all</a>
                         </div>
                         <div class="p-1">
                           <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                             <div class="me-3">
                               <img class="wd-30 ht-30 rounded-circle" src="{{ url('https://via.placeholder.com/30x30') }}" alt="userr">
                             </div>
                             <div class="d-flex justify-content-between flex-grow-1">
                               <div class="me-4">
                                 <p>Leonardo Payne</p>
                                 <p class="tx-12 text-muted">Project status</p>
                               </div>
                               <p class="tx-12 text-muted">2 min ago</p>
                             </div>
                           </a>
                           <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                             <div class="me-3">
                               <img class="wd-30 ht-30 rounded-circle" src="{{ url('https://via.placeholder.com/30x30') }}" alt="userr">
                             </div>
                             <div class="d-flex justify-content-between flex-grow-1">
                               <div class="me-4">
                                 <p>Carl Henson</p>
                                 <p class="tx-12 text-muted">Client meeting</p>
                               </div>
                               <p class="tx-12 text-muted">30 min ago</p>
                             </div>
                           </a>
                           <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                             <div class="me-3">
                               <img class="wd-30 ht-30 rounded-circle" src="{{ url('https://via.placeholder.com/30x30') }}" alt="userr">
                             </div>
                             <div class="d-flex justify-content-between flex-grow-1">
                               <div class="me-4">
                                 <p>Jensen Combs</p>
                                 <p class="tx-12 text-muted">Project updates</p>
                               </div>
                               <p class="tx-12 text-muted">1 hrs ago</p>
                             </div>
                           </a>
                           <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                             <div class="me-3">
                               <img class="wd-30 ht-30 rounded-circle" src="{{ url('https://via.placeholder.com/30x30') }}" alt="userr">
                             </div>
                             <div class="d-flex justify-content-between flex-grow-1">
                               <div class="me-4">
                                 <p>Amiah Burton</p>
                                 <p class="tx-12 text-muted">Project deatline</p>
                               </div>
                               <p class="tx-12 text-muted">2 hrs ago</p>
                             </div>
                           </a>
                           <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                             <div class="me-3">
                               <img class="wd-30 ht-30 rounded-circle" src="{{ url('https://via.placeholder.com/30x30') }}" alt="userr">
                             </div>
                             <div class="d-flex justify-content-between flex-grow-1">
                               <div class="me-4">
                                 <p>Yaretzi Mayo</p>
                                 <p class="tx-12 text-muted">New record</p>
                               </div>
                               <p class="tx-12 text-muted">5 hrs ago</p>
                             </div>
                           </a>
                         </div>
                         <div class="px-3 py-2 d-flex align-items-center justify-content-center border-top">
                           <a href="javascript:;">View all</a>
                         </div>
                       </div>
                     </li>--}} <!-- Messages -->

                    <!----------------------------------- Notifications ------------------------------------>
                    {{-- <li class="nav-item dropdown">
                       <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                         <i data-feather="bell"></i>
                           <div class="indicator pe-3 mb-3  customdiv" id="indicator" style="top: -11px; left: 0.5px">
                             @if(auth()->user()->unreadNotifications->count())
                                   <span class="badge bg-danger rounded-circle pt-2" id="Counter">{{auth()->user()->unreadNotifications->count()}}</span>
                             @endif
                         </div>
                       </a>

                         <ul class="dropdown-menu custom" style="height: 350px; overflow-y: scroll">
                             <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom ">
                                 <p class="pe-3">{{auth()->user()->unreadNotifications->count()}} اشعار جديد </p>
                                 @if(auth()->user()->unreadNotifications)
                                 <a href="{{route('read-all')}}" class="text-muted ps-3">حذف الكل</a>
                                 @endif
                             </div>
                             <div class="p-1">
                                 @if(auth()->user()->unreadNotifications)
                                     @foreach (auth()->user()->unreadNotifications as $notification)
                                 <a href="{{route('mark-as-read',['id'=>$notification->id])}}" class="dropdown-item d-flex align-items-center py-2">
                                     <div class="wd-30 ht-30 d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                         <i class="icon-sm text-white" data-feather="gift"></i>
                                     </div>
                                     <div class="flex-grow-1 me-2">
                                         <p>{{$notification->data['data']}}</p>
                                         <p class="tx-12 text-muted">30 min ago</p>
                                     </div>
                                 </a>
                                     @endforeach
                                 @endif
                             </div>
                             --}}{{--@if(auth()->user()->unreadNotifications)
                                 @foreach (auth()->user()->unreadNotifications as $notification)
                                 <li class="customShow custom" >
                                     <a href="{{route('mark-as-read',['id'=>$notification->id])}}"  class="text-success"><li class="p-1 text-success"> {{$notification->data['data']}}</li></a>
                                 </li>
                                 @endforeach
                             @endif--}}{{--
                            --}}{{-- @if(auth()->user()->readNotifications)
                             @foreach (auth()->user()->readNotifications as $notification)
                                 <a href="" class="text-secondary"><li class="p-1 text-secondary"> {{$notification->data['data']}}</li></a>
                             @endforeach
                                 @endif--}}{{--
                                 --}}{{--@if (auth()->user()->unreadNotifications)
                                     <li class="d-flex justify-content-center mx-1 my-2">
                                         <a href="{{route('mark-as-read')}}" class="btn btn-success btn-sm w-100">جعلها مقروئة</a>
                                     </li>
                                 @endif--}}{{--

                         </ul>
                        --}}{{-- @push('custom-scripts')
                             <script>
                                 const notification = document.querySelector('.customShow');
                                 notification.addEventListener('click', function (){
                                     @if(!auth()->user()->unreadNotifications)
                                      = ' ';
                                     @else
                                     @foreach (auth()->user()->unreadNotifications as $notification)
                                         this.innerhtml = `<a href=""  class="text-success"><li class="p-1 text-success"> {{$notification->data['data']}}</li></a>`;
                                     @endforeach
                                     @endif
                                 })
                             </script>
                         @endpush--}}{{--
                     </li>--}}

                    {{--
                            <div class="dropdown-menu p-0" aria-labelledby="notificationDropdown">
                                @if (auth()->user()->unreadNotifications)
                              <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                    --}}
                    {{--            <p>{{auth()->user()->unreadNotifications->count()}}</p>--}}{{--

                                <a href="{{route('mark-as-read')}}" class="text-muted">مسح الكل</a>
                              </div>
                                @endif
                                    @foreach (auth()->user()->unreadNotifications as $notification)
                              <div class="p-1">

                                <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                  <div class="wd-30 ht-30 d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                    <i class="icon-sm text-white" data-feather="gift"></i>
                                  </div>
                                  <div class="flex-grow-1 me-2">
                                    <p>{{$notification->data['data']}}</p>
                    --}}
                    {{--                <p class="tx-12 text-muted">30 min ago</p>--}}{{--

                                  </div>
                                </a>

                              </div>
                                    @endforeach
                                    @foreach (auth()->user()->readNotifications as $notification)
                              <div class="px-3 py-2 d-flex align-items-center justify-content-center border-top">
                                <a href="javascript:;">{{$notification->data['data']}}</a>
                              </div>
                                    @endforeach
                            </div>
                    --}}


                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <div class="text-center pe-2">
                                <p class="tx-16 fw-bolder">{{auth()->user()->name}}</p>
                            </div>
                            <i class="mdi mdi-star"></i>
                            <img class="wd-30 ht-30 rounded-circle" src="{{ asset('assets/images/account-box.png') }}" alt="profile">
                        </a>
                        <div class="dropdown-menu p-0" aria-labelledby="profileDropdown">
                            <div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
                                <div class="mb-3">
                                    <img class="wd-80 ht-80 rounded-circle" src="{{ asset('assets/images/account.png') }}" alt="">

                                </div>
                                <div class="text-center">
                                    <p class="tx-16 fw-bolder">{{auth()->user()->name}} </p>
                                    <p class="tx-12 text-muted">{{auth()->user()->email}} </p>
                                </div>
                            </div>
                            <ul class="list-unstyled p-1">
                                {{--<li class="dropdown-item py-2">
                                  <a href="{{ url('/general/profile') }}" class="text-body ms-0">
                                    <i class="me-2 icon-md" data-feather="user"></i>
                                    <span>Profile</span>
                                  </a>
                                </li>
                                <li class="dropdown-item py-2">
                                  <a href="javascript:;" class="text-body ms-0">
                                    <i class="me-2 icon-md" data-feather="edit"></i>
                                    <span>Edit Profile</span>
                                  </a>
                                </li>
                                <li class="dropdown-item py-2">
                                  <a href="javascript:;" class="text-body ms-0">
                                    <i class="me-2 icon-md" data-feather="repeat"></i>
                                    <span>Switch User</span>
                                  </a>
                                </li>--}}
                                <li class="dropdown-item py-2">
                                    <a  href="{{ route('logout') }}" class="text-body ms-0"
                                        onclick="event.preventDefault();
                   document.getElementById('logout-form').submit();">
                                        <i class="me-2 icon-md" data-feather="log-out"></i>
                                        {{ __('تسجيل الخروج') }}
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

{{--
<script>

    var counter = document.querySelector('#Counter')
    var indicator = document.querySelector('.customdiv')
    var notificationDropdown = document.querySelector('#notificationDropdown')
    // Enable pusher logging - don't include this in production
    //Pusher.logToConsole = true;

    var pusher = new Pusher('303cabb1bb0915286776', {
        cluster: 'ap2'
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('my-event', function(data) {
        //var N = JSON.stringify(data);
        //console.log(data.number);
        //counter.innerHTML = data.number;
        console.log(data);
        @if(auth()->user()->unreadNotifications->count() == 0)
        --}}
{{-- const div = document.createElement('div');
         //link.href = ''; // Set your notification link here
         div.classList.add('indicator pe-3 mb-3 customdiv');
         div.innerHTML = '<span class="badge bg-danger rounded-circle" id="Counter">{{auth()->user()->unreadNotifications->count()}}</span> ' ;
         notificationDropdown.appendChild(div);
     location.reload();
         counter.innerHTML = data.number;--}}{{--

        location.reload();
        counter.innerHTML = Number(data.message);
        @else
        //console.log()
        counter.innerHTML = Number(data.message);

        //indicator.innerHTML = `<span class="badge bg-danger rounded-circle" id="Counter"></span>`
        @endif

    });
</script>
--}}

