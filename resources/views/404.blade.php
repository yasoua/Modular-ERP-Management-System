@extends('layout.master2')

@section('content')
<div class="page-content d-flex align-items-center justify-content-center">

  <div class="row w-100 mx-0 auth-page">
    <div class="col-md-8 col-xl-6 mx-auto d-flex flex-column align-items-center">
      <img src="{{ url('assets/images/others/404.svg') }}" class="img-fluid mb-2" alt="404">
      <h1 class="fw-bolder mb-22 mt-2 tx-80 text-muted">404</h1>
      <h4 class="mb-2">عذراً</h4>
      <h6 class="text-muted mb-3 text-center">لا تمتلك صلاحية!! الوصول الى هذه الصفحة</h6>
      <a href="{{ url('/') }}">العودة الى الصفحة الرئيسية</a>
@if(auth()->user()->status == 0)
        <div class="dropdown-item py-2">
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
        </div>
        @endif
    </div>
  </div>

</div>
@endsection
