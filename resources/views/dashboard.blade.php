@extends('layout.master')

@push('plugin-styles')
  <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        {{--<div>
            <h4 class="mb-3 mb-md-0">مرحبا بك</h4>
        </div>--}}
        {{--<div class="d-flex align-items-center flex-wrap text-nowrap">
            <div class="input-group flatpickr wd-200 me-2 mb-2 mb-md-0" id="dashboardDate">
                <span class="input-group-text input-group-addon bg-transparent border-primary" data-toggle><i data-feather="calendar" class="text-primary"></i></span>
                <input type="text" class="form-control bg-transparent border-primary" placeholder="Select date" data-input>
            </div>
            <button type="button" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="printer"></i>
                Print
            </button>
            <button type="button" class="btn btn-primary btn-icon-text mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="download-cloud"></i>
                تحميل التقرير
            </button>
        </div>--}}
    </div>

    <div class="row ">
        <div class="col-12 col-xl-12 stretch-card">
            <div class="row flex-grow-1">
                <div class="col-md-3 grid-margin stretch-card ">
                    <a href="{{route('cadre.index')}}" class="card text-dark">
                        <div class="card-body d-flex justify-content-center align-items-center">
                            <div class="fw-bold fs-4">المِلاك
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 grid-margin stretch-card ">
                    <a href="#" class="card text-dark">
                        <div class="card-body d-flex justify-content-center align-items-center">
                            <div class="fw-bold fs-4">الحسابات
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 grid-margin stretch-card ">
                    <a href="#" class="card text-dark">
                        <div class="card-body d-flex justify-content-center align-items-center">
                            <div class="fw-bold fs-4">الموارد البشرية
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 grid-margin stretch-card ">
                    <a href="#" class="card text-dark">
                        <div class="card-body d-flex justify-content-center align-items-center">
                            <div class="fw-bold fs-4">التخطيط
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>

    </div>
    <div class="row ">
        <div class="col-12  col-xl-12 stretch-card ">
            <div class="row flex-grow-1">
                <div class="col-md-3 grid-margin stretch-card ">
                    <a href="#" class="card text-dark">
                        <div class="card-body d-flex justify-content-center align-items-center">
                            <div class="fw-bold fs-4"> الطلبة
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    </div>



@endsection

@push('plugin-scripts')
  <script src="{{ asset('assets/plugins/flatpickr/flatpickr.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
@endpush

@push('custom-scripts')
  <script src="{{ asset('assets/js/dashboard.js') }}"></script>
@endpush
