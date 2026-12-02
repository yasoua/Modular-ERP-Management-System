<nav class="sidebar">
  <div class="sidebar-header">
    <a href="#" class="sidebar-brand fs-5">
{{--        <img class="wd-50 ht-50 rounded-circle" src="{{ asset('assets/images/churgo_min.png') }}" alt="profile">--}}
    تربية الحمدنية
    </a>
    <div class="sidebar-toggler not-active">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
{{--    @guest()--}}
  <div class="sidebar-body">
    <ul class="nav pt-1">
{{--        @if(request()->path() == '/')--}}
      <li class="nav-item nav-category mt-1">الرئيسية</li>
      <li class="nav-item ps-2">
        <a href="{{ url('/') }}" class="nav-link">
          <i class="link-icon" data-feather="home"></i>
          <span class="link-title">الصفحة الرئيسية</span>
        </a>
      </li>
{{--        @endif--}}
@if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
        <li class="nav-item nav-category mt-1">المِلاك</li>
        <li class="nav-item ps-2">
            <a href="{{ route('cadre.index') }}" class="nav-link">
                <i class="link-icon" data-feather="box"></i>
                <span class="link-title">جميع المِلاكات</span>
            </a>
        </li>

        <li class="nav-item ps-2">
            <a href="{{ route('cadreAlhamdaniya') }}" class="nav-link">
                <i class="link-icon" data-feather="chevron-left"></i>
                <span class="link-title">الحمدانية</span>
            </a>
        </li>
        <li class="nav-item ps-2">
            <a href="{{ route('cadreBartillah') }}" class="nav-link">
                <i class="link-icon" data-feather="chevron-left"></i>
                <span class="link-title">برطلة</span>
            </a>
        </li>
        <li class="nav-item ps-2">
            <a href="{{ route('cadreQueer') }}" class="nav-link">
                <i class="link-icon" data-feather="chevron-left"></i>
                <span class="link-title">كوير</span>
            </a>
        </li>
            <li class="nav-item ps-2">
                {{--  @if (Route::has('register'))--}}
                <a href="{{ route('cadre.create') }}" class="nav-link">
                    <i class="link-icon" data-feather="plus-square"></i>
                    <span class="link-title">اضافة مدرسة</span>
                </a>
                {{-- @else

                     @endif--}}
            </li>
        @endif
{{--        @if (auth()->user()->role->name == 'admin')--}}
        {{--<li class="nav-item ps-2">
            <a href="--}}{{--{{ route('approver.create') }}--}}{{--" class="nav-link">
                <i class="link-icon" data-feather="plus"></i>
                <span class="link-title">اضافة معتمد</span>
            </a>
        </li>--}}
        <li class="nav-item nav-category mt-1">الكادر</li>
        @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
        <li class="nav-item ps-2">
            <a href="{{ route('employee.index') }}" class="nav-link">
                <i class="link-icon" data-feather="users"></i>
                <span class="link-title">الكادر التعليمي</span>
            </a>
        </li>
        @endif
        <li class="nav-item ps-2">
            <a href="{{ route('employee.create') }}" class="nav-link">
                <i class="link-icon" data-feather="plus-circle"></i>
                <span class="link-title">اِضافة مدرس</span>
            </a>
        </li>
        @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
        <li class="nav-item nav-category mt-1">الحسابات</li>
        <li class="nav-item ps-2">
            <a href="{{--{{ route('ShowUsers') }}--}}" class="nav-link">
                <i class="link-icon" data-feather="chevron-left"></i>
                <span class="link-title">الحسابات</span>
            </a>
        </li>
        {{--<li class="nav-item ps-2">
            @if (Route::has('login'))
                @if (Route::has('register'))
                @guest
                    <a href="--}}{{--{{ route('register') }}--}}{{--" class="nav-link">
                        <i class="link-icon" data-feather="user-plus"></i>
                        <span class="link-title">حسابات</span>
                    </a>
                @else

                    @endif
                @endguest
            @endif
        </li>--}}
        {{--<li class="nav-item ps-2">
            <a href="--}}{{--{{ route('session.index') }}--}}{{--#" class="nav-link">
                <i class="link-icon" data-feather="archive"></i>
                <span class="link-title">الحسابات</span>
            </a>
        </li>--}}
            <li class="nav-item nav-category mt-1">الموارد البشرية</li>
            <li class="nav-item ps-2">
                <a href="{{--{{ route('cadre.index') }}--}}" class="nav-link">
                    <i class="link-icon" data-feather="chevron-left"></i>
                    <span class="link-title">الموارد البشرية</span>
                </a>
            </li>

            <li class="nav-item nav-category mt-1">التخطيط</li>
            <li class="nav-item ps-2">
                <a href="{{--{{ route('cadre.index') }}--}}" class="nav-link">
                    <i class="link-icon" data-feather="chevron-left"></i>
                    <span class="link-title">التخطيط</span>
                </a>
            </li>

            <li class="nav-item nav-category mt-1">الطلبة</li>
            <li class="nav-item ps-2">
                <a href="{{--{{ route('cadre.index') }}--}}" class="nav-link">
                    <i class="link-icon" data-feather="chevron-left"></i>
                    <span class="link-title">الطلبة</span>
                </a>
            </li>
        @endif
        @php($id = auth()->user()->school_id)
        <li class="nav-item nav-category mt-1">الموافقات</li>
        <li class="nav-item ps-2">

            @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
            <a href="{{route('approval.index')}}" class="nav-link">
                <i class="link-icon" data-feather="codesandbox"></i>
                <span class="link-title">جميع الموافقات</span>
            </a>
            @else
            <a href="{{route('approval.all', $id )}}" class="nav-link">
                <i class="link-icon" data-feather="users"></i>
                <span class="link-title">جميع الموافقات</span>
            </a>
            @endif
        </li>
        @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
        <li class="nav-item nav-category mt-1">المستخدمين</li>
        <li class="nav-item ps-2">
            <a href="{{ route('ShowUsers') }}" class="nav-link">
                <i class="link-icon" data-feather="users"></i>
                <span class="link-title">جميع المستخدمين</span>
            </a>
        </li>
        <li class="nav-item ps-2">
            @if (Route::has('login'))
                {{--  @if (Route::has('register'))--}}
                @auth
                    <a href="{{ route('register') }}" class="nav-link">
                        <i class="link-icon" data-feather="user-plus"></i>
                        <span class="link-title">اِضافة مستخدم</span>
                    </a>
                    {{-- @else

                         @endif--}}
                @endauth
            @endif
        </li>
        @endif
        <li class="nav-item nav-category mt-1">النظام</li>
        <li class="nav-item ps-2">
            <a  href="{{ route('logout') }}" class="nav-link"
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
{{--        @endif--}}
      {{--<li class="nav-item nav-category mt-1">web apps</li>
      <li class="nav-item ps-2">
        <a class="nav-link" data-bs-toggle="collapse" href="#email" role="button" aria-expanded="" aria-controls="email">
          <i class="link-icon" data-feather="mail"></i>
          <span class="link-title">Email</span>
          <i class="link-arrow" data-feather="chevron-down"></i>
        </a>
        <div class="collapse " id="email">
          <ul class="nav sub-menu">
            <li class="nav-item">
              <a href="{{ url('/email/inbox') }}" class="nav-link ">Inbox</a>
            </li>
            <li class="nav-item">
              <a href="{{ url('/email/read') }}" class="nav-link ">Read</a>
            </li>
            <li class="nav-item">
              <a href="{{ url('/email/compose') }}" class="nav-link ">Compose</a>
            </li>
          </ul>
        </div>
      </li>--}}
    </ul>
  </div>
{{--    @endguest--}}
</nav>
<nav class="settings-sidebar">
  <div class="sidebar-body">
    {{--<a href="#" class="settings-sidebar-toggler">
      <i data-feather="settings"></i>
    </a>
    <h6 class="text-muted mb-2">Sidebar:</h6>
    <div class="mb-3 pb-3 border-bottom">
      <div class="form-check form-check-inline">
        <label class="form-check-label">
          <input type="radio" class="form-check-input" name="sidebarThemeSettings" id="sidebarLight" value="sidebar-light" checked>
          Light
        </label>
      </div>
      <div class="form-check form-check-inline">
        <label class="form-check-label">
          <input type="radio" class="form-check-input" name="sidebarThemeSettings" id="sidebarDark" value="sidebar-dark">
          Dark
        </label>
      </div>
    </div>--}}
    <div class="theme-wrapper">
      <h6 class="text-muted mb-2">Light Version:</h6>
      <a class="theme-item active" href="https://www.nobleui.com/laravel/template/demo1/">
        <img src="{{--{{ url('assets/images/screenshots/light.jpg') }}--}}" alt="light version">
      </a>
      <h6 class="text-muted mb-2">Dark Version:</h6>
      <a class="theme-item" href="https://www.nobleui.com/laravel/template/demo2/">
        <img src="{{--{{ url('assets/images/screenshots/dark.jpg') }}--}}" alt="light version">
      </a>
    </div>
  </div>
</nav>
