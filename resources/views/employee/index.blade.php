@php
    use Carbon\Carbon;
@endphp
@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
    {{--  <link rel="stylesheet" type="text/css" href="{{ asset('css/print.css') }}" media="print">--}}

@endpush

@section('content')
    <nav class="page-breadcrumb ">
        <ol class="breadcrumb ">
            <li class="breadcrumb-item active"><a href="/">الرئيسية</a></li>
            @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)

            <li class="breadcrumb-item active"><a href="/cadre">المِلاكات</a></li>
            @endif
            <li class="breadcrumb-item " aria-current="page">
                <span>المدرسة</span>
                @if(auth()->user()->role_id != 1 && auth()->user()->role_id != 2)
                    {{auth()->user()->school->name }}
                @endif</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-12 col-xl-12 stretch-card">
            <div class="row flex-grow-1">
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0 fs-5">المدرسة</h6>
                                <div class="dropdown mb-2">
                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                                        <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">عرض</span></a>
                                        <li><a class="dropdown-item d-flex" href="{{ route('cadre.edit', $school->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>

                                        {{-- <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="edit-2" class="icon-sm me-2"></i> <span class="">Edit</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="trash" class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                    <a class="dropdown-item d-flex align-fitems-center" href="javascript:;"><i data-feather="printer" class="icon-sm me-2"></i> <span class="">Print</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="download" class="icon-sm me-2"></i> <span class="">Download</span></a>
                                --}}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-12 col-xl-5">
                                    <h6 class="mb-2 fs-5">{{$school->name}} </h6>
                                    <div class="d-flex align-items-baseline">
                                        <p class="text-success">
                                            <span>+ 2 %</span>
                                            <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-12 col-xl-7">
                                    <div id="customersChart" class="mt-md-3 mt-xl-0"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0 fs-5">المِلاك</h6>
                                {{--@auth()
                                    @if (auth()->user()->role->name == 'admin')--}}
                                <div class="dropdown mb-2">

                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                    </button>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">عرض</span></a>
                                        {{-- <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="edit-2" class="icon-sm me-2"></i> <span class="">Edit</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="trash" class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="printer" class="icon-sm me-2"></i> <span class="">Print</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="download" class="icon-sm me-2"></i> <span class="">Download</span></a>
                                     --}}
                                    </div>

                                </div>
                                {{-- @endif
                             @endauth--}}
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-12 col-xl-5">
                                    <h6 class="mb-2 fs-5">{{$school->cadre->name}} </h6>
                                    <div class="d-flex align-items-baseline">
                                        <p class="text-success">
                                            <span>+ 2 %</span>
                                            <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-12 col-xl-7">
                                    <div id="customersChart" class="mt-md-3 mt-xl-0"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0 fs-5">عدد الموظفين</h6>
                                {{--@auth()
                                    @if (auth()->user()->role->name == 'admin')--}}
                                <div class="dropdown mb-2">

                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                    </button>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('employee.create') }}"><i data-feather="plus" class="icon-sm me-2"></i> <span class="">اضافة</span></a>
                                        {{-- <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="edit-2" class="icon-sm me-2"></i> <span class="">Edit</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="trash" class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="printer" class="icon-sm me-2"></i> <span class="">Print</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="download" class="icon-sm me-2"></i> <span class="">Download</span></a>
                                     --}}
                                    </div>

                                </div>
                                {{-- @endif
                             @endauth--}}
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-12 col-xl-5">
{{--                                    @php($index = \App\Models\Employee::all())--}}
                                    <h6 class="mb-2 fs-5">{{$cadre_employees->count()}}</h6>
                                    <div class="d-flex align-items-baseline">
                                        <p class="text-success">
                                            <span>+ 2 %</span>
                                            <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-12 col-xl-7">
                                    <div id="customersChart" class="mt-md-3 mt-xl-0"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0 fs-5">عدد الطلبة</h6>
                                {{--@auth()
                                    @if (auth()->user()->role->name == 'admin')--}}
                                <div class="dropdown mb-2">

                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                    </button>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">عرض</span></a>
                                        {{-- <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="edit-2" class="icon-sm me-2"></i> <span class="">Edit</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="trash" class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="printer" class="icon-sm me-2"></i> <span class="">Print</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="download" class="icon-sm me-2"></i> <span class="">Download</span></a>
                                     --}}
                                    </div>

                                </div>
                                {{-- @endif
                             @endauth--}}
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-12 col-xl-5">
                                    <h6 class="mb-2 fs-5">{{$school->students_number}} </h6>
                                    <div class="d-flex align-items-baseline">
                                        <p class="text-success">
                                            <span>+ 2 %</span>
                                            <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-12 col-xl-7">
                                    <div id="customersChart" class="mt-md-3 mt-xl-0"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>

    </div>
    <div class="row">
        <div class="col-12 col-xl-12 stretch-card">
            <div class="row flex-grow-1">
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0 fs-5">عدد الشُعب</h6>
                                {{--@auth()
                                    @if (auth()->user()->role->name == 'admin')--}}
                                <div class="dropdown mb-2">

                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                    </button>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">عرض</span></a>
                                        {{-- <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="edit-2" class="icon-sm me-2"></i> <span class="">Edit</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="trash" class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="printer" class="icon-sm me-2"></i> <span class="">Print</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="download" class="icon-sm me-2"></i> <span class="">Download</span></a>
                                     --}}
                                    </div>

                                </div>
                                {{-- @endif
                             @endauth--}}
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-12 col-xl-5">
                                    <h6 class="mb-2 fs-5">{{$school->rows_category_number}} </h6>
                                    <div class="d-flex align-items-baseline">
                                        <p class="text-success">
                                            <span>+ 2 %</span>
                                            <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-12 col-xl-7">
                                    <div id="customersChart" class="mt-md-3 mt-xl-0"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0 fs-5">المدرسة المدمجة</h6>
                                {{--@auth()
                                    @if (auth()->user()->role->name == 'admin')--}}
                                <div class="dropdown mb-2">

                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                    </button>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">عرض</span></a>
                                        {{-- <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="edit-2" class="icon-sm me-2"></i> <span class="">Edit</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="trash" class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="printer" class="icon-sm me-2"></i> <span class="">Print</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="download" class="icon-sm me-2"></i> <span class="">Download</span></a>
                                     --}}
                                    </div>

                                </div>
                                {{-- @endif
                             @endauth--}}
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-12 col-xl-5">
                                    <h6 class="mb-2 fs-5">{{$school->integrated_school}} </h6>
                                    <div class="d-flex align-items-baseline">
                                        <p class="text-success">
                                            <span>+ 2 %</span>
                                            <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-12 col-xl-7">
                                    <div id="customersChart" class="mt-md-3 mt-xl-0"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0 fs-5">عدد الصفوف</h6>
                                {{--@auth()
                                    @if (auth()->user()->role->name == 'admin')--}}
                                <div class="dropdown mb-2">

                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                    </button>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item d-flex align-items-center" href="#"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">عرض</span></a>
                                        {{-- <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="edit-2" class="icon-sm me-2"></i> <span class="">Edit</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="trash" class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="printer" class="icon-sm me-2"></i> <span class="">Print</span></a>
                                         <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="download" class="icon-sm me-2"></i> <span class="">Download</span></a>
                                     --}}
                                    </div>

                                </div>
                                {{-- @endif
                             @endauth--}}
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-12 col-xl-5">
                                    <h6 class="mb-2 fs-5">{{$school->row_student_number}} </h6>
                                    <div class="d-flex align-items-baseline">
                                        <p class="text-success">
                                            <span>+ 2 %</span>
                                            <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6 col-md-12 col-xl-7">
                                    <div id="customersChart" class="mt-md-3 mt-xl-0"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">الموظفين</h6>

{{--
                    <div class="row d-flex align-items-center -center text-center justify-content-between">
                        <div class="col-3 ">
                            <a href="{{route('cadre.index')}}" class="text-black"><span>حذف الفلتر:</span> {{request('name')}} --}}
{{--{{request('father_name')}} {{request('sure_name')}}--}}{{--
</a>
                        </div>
                        <div class="col-6">
                            <form action="#" method="GET" role="search">
                                --}}
{{--{{method('GET')}}
                                {{ csrf_field() }}--}}{{--

                                <div class="input-group ">
                                    <button type="submit" class="btn btn-primary">
                                        <span class="glyphicon glyphicon-search"></span>
                                        <a href="https://www.flaticon.com/free-icons/search-bar" title="search bar icons"></a>
                                        <img src="{{asset('assets/images/search.png')}}" srcset="{{asset('assets/images/search.png')}} 4x"  style="height: 20px; width: 20px; color: white"  alt="">
                                    </button>
                                    <div class="">
                                        <label>
                                            <input type="text" class="form-control border" name="name" placeholder="اسم المدرسة" value="{{request('name')}}">
                                        </label>

                                    </div>
                                    --}}
{{--<div class="mx-1">
                                        <input type="text" class="form-control border" name="father"
                                               placeholder="اسم الاب والجد" value="{{request('father')}}">
                                    </div>
                                    <div class="mx-1">
                                        <label>
                                            <input type="text" class="form-control border" name="family"
                                                   placeholder="اسم العائلة" value="{{request('family')}}">
                                        </label>
                                    </div>--}}{{--






                                    --}}
{{-- <span class="input-group-btn">

                                     </span>--}}{{--

                                </div>
                            </form>
                        </div>
                    </div>
--}}

                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                            <tr>
                                <th class="text-center" > </th>
{{--                                <th class="text-center" >id </th>--}}

                                <th class="text-center" >الاسم</th>
                                <th class="text-center" >الجنس</th>
                                <th class="text-center" >تاريخ التولد</th>
                                <th class="text-center" >السكن</th>
                                {{--<th class="text-center" >الهاتف</th>
                                <th class="text-center" >الحالة الاجتماعية</th>
                                <th class="text-center" >عنوان الوظيفة</th>
                                <th class="text-center" >الاختصاص</th>
                                <th class="text-center" >الشهادة الدراسية</th>--}}
                                <th class="text-center" >تاريخ المباشرة الاول</th>
                                <th class="text-center" >تاريخ المباشرة بلمدرسة الحالية</th>
                                <th class="text-center" >المدرسة السابقة</th>
                                <th class="text-center" >الحالة</th>
                                <th class="text-center" >المدرسة الحالية</th>
                                <th class="text-center" >ايام الدوام</th>
                                <th class="text-center" >تكملة نصاب</th>
                                <th class="text-center" >ايام تكملة النصاب</th>

                            </tr>
                            </thead>

                            <tbody>
                            @if($nisab_school_employees->isNotEmpty())
                                @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2 )
                                @foreach($nisab_school_employees as $nisab_employee)
                                    @php(auth()->user()->school_id = $nisab_employee->nisab_school_complement_id)
                                    @if(auth()->user()->school_id == $nisab_employee->nisab_school_complement_id)
                                        <tr>
                                            <td>
                                                @auth()
                                                    <div class="dropdown">
                                                        <button type="button" class="btn btn-secondary" style="background-color: #757575; border-color: #757575" data-bs-toggle="dropdown" aria-expanded="true">
                                                            <i class="iconify fs-4 d-flex" data-icon="mi:options-vertical"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">{{-- @php(import_request_variables(Carbon\Carbon) )--}}

                                                            <li><a class="dropdown-item d-flex" href="{{ route('employee.show',$nisab_employee->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:eye"></i>عرض</a></li>

                                                                                                                @if (auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل')
                                                            <li><a class="dropdown-item d-flex" href="{{ route('employee.edit', $nisab_employee->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>
                                                            <li><a class="dropdown-item delete-employee d-flex" href="#" data-employee-id="{{$nisab_employee->id}}"><i class="iconify me-2 mt-1" data-icon="uil:trash"></i> حذف</a></li> <!-- "delete-approver" custom class used for jquery function -->
                                                            @else
{{--                                                                @if ($nisab_employee->status_id)--}}

                                                                <li><a class="dropdown-item d-flex" href="{{ route('employee.edit', $nisab_employee->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>

                                                            @endif

                                                        </ul>
                                                    </div>
                                                @endauth
                                            </td>
                                            {{--                                        <td>{{$employee->id }}</td>--}}

                                            <td>{{$nisab_employee->first_name }} {{$nisab_employee->father_name }} {{$nisab_employee->sure_name }}</td>
                                            <td>@if($nisab_employee->gender == 1)ذكر@else   انثى
                                                @endif
                                            </td>
                                            <td>{{$nisab_employee->birth_date }}</td>
                                            <td>{{$nisab_employee->address }}</td>
                                            <td>{{$nisab_employee->first_employment_date }}</td>
                                            <td>{{$nisab_employee->current_school_employment_date }}</td>
                                            @php($lastSchool = \App\Models\School::findOrfail($nisab_employee->last_school_employment_id))
                                            <td>{{$lastSchool->name }}</td>
                                            <td><span class="badge {{$nisab_employee->status->color}}"> {{$nisab_employee->status->name }} </span></td>
                                            <td>{{$school->name }}</td>
                                            <td>{{$nisab_employee->nisab_school_working_days }}</td>
                                            {{--                                            @php($nisabSchool = \App\Models\School::findOrfail($nisab_employee->nisab_school_complement_id))--}}
                                            <td>{{$nisab_employee->school->name }}</td>
                                            <td>{{$nisab_employee->school_working_days }}</td>


                                        </tr>
                                    @endif

                                @endforeach
                                @else
                                    @foreach($nisab_school_employees as $nisab_employee)
                                        @if(auth()->user()->school_id == $nisab_employee->nisab_school_complement_id)
                                            <tr>
                                                <td class="text-center" >
                                                    @auth()
                                                        <div class="dropdown">
                                                            <button type="button" class="btn btn-secondary" style="background-color: #757575; border-color: #757575" data-bs-toggle="dropdown" aria-expanded="true">
                                                                <i class="iconify fs-4 d-flex" data-icon="mi:options-vertical"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item d-flex" href="{{ route('employee.show', $nisab_employee->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:eye"></i>عرض</a></li>

                                                                                                                    @if (auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل')
                                                                <li><a class="dropdown-item d-flex" href="{{ route('employee.edit', $nisab_employee->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>
                                                                <li><a class="dropdown-item delete-employee d-flex" href="#" data-employee-id="{{$nisab_employee->id}}"><i class="iconify me-2 mt-1" data-icon="uil:trash"></i> حذف</a></li> <!-- "delete-approver" custom class used for jquery function -->

                                                                @else
                                                                    <li><a class="dropdown-item d-flex" href="{{ route('employee.edit', $nisab_employee->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>

                                                                @endif

                                                            </ul>
                                                        </div>
                                                    @endauth
                                                </td>
                                                {{--                                        <td>{{$employee->id }}</td>--}}

                                                <td class="text-center" >{{$nisab_employee->first_name }} {{$nisab_employee->father_name }} {{$nisab_employee->sure_name }}</td>
                                                <td class="text-center" >@if($nisab_employee->gender == 1)ذكر@else   انثى
                                                    @endif
                                                </td>
                                                <td class="text-center" >{{$nisab_employee->birth_date }}</td>
                                                <td class="text-center" >{{$nisab_employee->address }}</td>
                                                <td class="text-center" >{{$nisab_employee->first_employment_date }}</td>
                                                <td class="text-center" >{{$nisab_employee->current_school_employment_date }}</td>
                                                @php($lastSchool = \App\Models\School::findOrfail($nisab_employee->last_school_employment_id))
                                                <td class="text-center" >{{$lastSchool->name }}</td>
                                                <td class="text-center" ><span class="badge {{$nisab_employee->status->color}}"> {{$nisab_employee->status->name }} </span></td>
                                                <td class="text-center" >{{$school->name }}</td>
                                                <td class="text-center" >{{$nisab_employee->nisab_school_working_days }}</td>
                                                {{--                                            @php($nisabSchool = \App\Models\School::findOrfail($nisab_employee->nisab_school_complement_id))--}}
                                                <td class="text-center" >{{$nisab_employee->school->name }}</td>
                                                <td class="text-center" >{{$nisab_employee->school_working_days }}</td>


                                            </tr>
                                        @endif

                                    @endforeach
                                @endif
                            @endif

                            @if($cadre_employees->count())
                                @foreach($cadre_employees as $employee)

                                    <tr >
                                        <td class="text-center mt-1" >
                                            @auth()
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-secondary" style="background-color: #757575; border-color: #757575" data-bs-toggle="dropdown" aria-expanded="true">
                                                    <i class="iconify fs-4 d-flex" data-icon="mi:options-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item d-flex" href="{{ route('employee.show', $employee->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:eye"></i>عرض</a></li>

                                                    @if (auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل')
                                                        <li><a class="dropdown-item d-flex" href="{{ route('employee.edit', $employee->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>
                                                        <li><a class="dropdown-item delete-employee d-flex" href="#" data-employee-id="{{$employee->id}}"><i class="iconify me-2 mt-1" data-icon="uil:trash"></i> حذف</a></li> <!-- "delete-approver" custom class used for jquery function -->
                                                    @else
                                                        <li><a class="dropdown-item d-flex" href="{{ route('employee.edit', $employee->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>

                                                    @endif

                                                </ul>
                                            </div>
                                            @endauth
                                        </td>
{{--                                        <td>{{$employee->id }}</td>--}}

                                        <td class="text-center" >{{$employee->first_name }} {{$employee->father_name }} {{$employee->sure_name }}</td>
                                        <td class="text-center" >@if($employee->gender == 1)ذكر@else   انثى
                                            @endif
                                        </td>
                                        <td class="text-center" >{{$employee->birth_date }}</td>
                                        <td class="text-center" >{{$employee->address }}</td>
                                        <td class="text-center" >{{$employee->first_employment_date }}</td>
                                        <td class="text-center" >{{$employee->current_school_employment_date }}</td>
                                        @php($lastSchool = \App\Models\School::findOrfail($employee->last_school_employment_id))
                                        <td class="text-center" >{{$lastSchool->name }}</td>
                                        <td class="text-center" ><span class="badge {{$employee->status->color}}"> {{$employee->status->name }} </span></td>
                                        <td class="text-center" >{{$school->name }}</td>
                                        <td class="text-center" >{{$employee->school_working_days }}</td>
                                        @php($nisabSchool = \App\Models\School::findOrfail($employee->nisab_school_complement_id))
                                        <td class="text-center" >{{$nisabSchool->name }}</td>
                                        <td class="text-center" >{{$employee->nisab_school_working_days }}</td>


                                    </tr>

                                @endforeach
                            @else
                                <tr>
                                    <td colspan="12">
                                        <div class="d-flex align-items-center justify-content-center">
                                            لا يوجد كوادر لاظهارهم
                                        </div>
                                    </td>
                                </tr>
                            @endif


                            {{-- @else
                                 <tr>
                                     <td colspan="12">
                                         <div class="d-flex align-items-center justify-content-center">
                                             لا يوجد كوادر تكملة نصاب
                                         </div>
                                     </td>
                                 </tr>
                             @endif--}}

                            </tbody>
                        </table>


                    </div>

                </div>
                {{--<ul class="pagination justify-content-center">
                    <div class="mx-3"> {{ $cadres->links() }} </div>
                </ul>--}}
                {{--<div class="d-flex align-items-center justify-content-center">
                <!-- a Tag for previous page -->
                <a href="{{$cadres->previousPageUrl()}}">
                    السابق
                </a>
                @for($i=1;$i<$cadres->lastPage();$i++)
                    <!-- a Tag for another page -->
                    <a href="{{$cadres->url($i)}}">{{$i}}</a>
                @endfor
                <!-- a Tag for next page -->
                <a href="{{$cadres->nextPageUrl()}}">
                    التالي
                </a>
                </div>--}}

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
    <!-- sweet alert -->
    <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>
    <!-- iconify -->
    <script src="{{ asset('assets/js/iconify.min.js') }}"></script>

    <script>
        function swalMessage (ntficon,messagetoshow) // used to show the notification messages --- "ntficon" receives the icon that needed to show with the message --- "messagetoshow" receives the message itself.
        {
            Swal.fire({
                icon: ntficon,
                text: messagetoshow,
                toast: true,
                position: 'top-end',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false,
                customClass: {
                    confirmButton: 'btn btn-primary',
                },
                showClass: {
                    popup: 'swal2-noanimation',
                    backdrop: 'swal2-noanimation'
                },

            })
        }

        @if(session()->has('flash_icon') && session()->has('flash_message'))
        swalMessage("{{ session('flash_icon') }}", "{{ session('flash_message') }}");
        {{ session()->forget('flash_icon') }}
        {{ session()->forget('flash_message') }}
        @endif

    </script>

    @if(session()->get('errors'))
        swalMessage("error", "Error Occured");
    @endif

    <script>
        //alert('its wok ');
        $('.delete-employee').click(function (){
            var id = $(this).data('employee-id');
            var url = "{{route('employee.destroy' , ':id')}}";
            url = url.replace(':id' , id);
            var token = "{{ csrf_token() }}";
            Swal.fire({
                title: "هل انت متاكد?",
                text: "سوف يتم مسح الموظف ولا يمكن التراجع!",
                icon: 'warning',
                showCancelButton: true,
                focusConfirm: false,
                confirmButtonText: "نعم, قم بلمسح!",
                cancelButtonText: "الغاء",
                customClass: {
                    confirmButton: 'btn btn-sm btn-primary mr-3 /*rounded-pill*/ mx-2',
                    cancelButton: 'btn btn-sm btn-secondary /*rounded-pill*/ mx-2'
                },
                showClass: {
                    popup: 'swal2-noanimation',
                    backdrop: 'swal2-noanimation'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'POST',
                        url: url,
                        data: {
                            '_token': token,
                            '_method': 'DELETE'
                        },
                        success: function(data) {
                            if (data.status == 'success') {
                                location.reload();
                            }
                        },
                    });
                }
            });


        });
    </script>

    {{--  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>--}}

    {{--
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    --}}
    {{--  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>--}}
    {{--<script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-html2canvas@latest/dist/jspdf-html2canvas.min.js"></script>
  --}}
    {{-- <script>
         document.getElementById("generate_PDF").addEventListener("click", function () {
             // Capture the HTML content as an image using html2canvas
             html2canvas(document.getElementById("htmlContent")).then(function (canvas) {
                 // Create a new jsPDF instance
                 var doc = new jsPDF();

                 // Add the captured image (HTML content) to the PDF
                 var imgData = canvas.toDataURL("image/jpeg");
                 doc.addImage(imgData, "JPEG", 10, 10);

                 // Save the PDF with a filename
                 doc.save("generated.pdf");
             });
         });
     </script>--}}

    <script>
        let btn = document.getElementById('generate_PDF');
        let page = document.getElementById('htmlContent');

        btn.addEventListener('click', function(){
            html2PDF(page, {
                jsPDF: {
                    format: 'a4',
                },
                /*imageType: 'image/jpeg',
                output: './pdf/generate.pdf'*/
                html2canvas: {
                    scrollX: 0,
                    scrollY: -window.scrollY,
                },
            });
        });


    </script>

    <script>

        const print = document.querySelector(".print")
        $(print).click(function () {

            console.log(a.attr("href").open())

            //window.document.close();
            //window.close();
        })
        /*print.addEventListener("click",async function() {
            // Get the <body> element
            const htmlContent = document.querySelector("#htmlContent")
            //var bodyElement =await document.body;

            // Create a new window for printing
            //var printWindow = window.open('', '', 'width=600,height=600');

            // Write the body content to the new window
            //window.document.write('<html><head><title>Print</title></head><body>');
            window.document.url = "";
          //window.document.write(htmlContent.innerHTML);
          //window.document.write('</body></html>');

          // Close the new window after printing
          window.document.close();
          window.print();
          window.close();
      });*/
        /* $(print).click(function (){
             $(htmlContent).print();
         })*/
        /*function PrintElem(elm)
        {
            window.open('', 'PRINT', 'height=400,width=600');

            window.document.write('<html><head><title></title>');
            window.document.write('</head><body >');
            window.document.write('<h1>' + document.title  + '</h1>');
            window.document.write(document.getElementById(elm));
            window.document.write('</body></html>');

            window.document.close(); // necessary for IE >= 10
            window.focus(); // necessary for IE >= 10*!/

            window.print();
            window.close();

            return true;
        }

        print.addEventListener('click', PrintElem(htmlContent))*/

        /*print.addEventListener('click', function (){
            /!*const htmlContent = document.querySelector("#htmlContent")
            window.addEventListener('select', function (){
                window.innerHeight = 100;
                window.innerWidth = 100;
            })*!/
            //$().printElement();
            /!*$("#htmlContent").click(function(){
                window.;
                window.innerWidth;*!/
                //const mywind = window.open('', '', 'height=1000,width=1000');
            var mywindow = window/!*.open('', 'PRINT', 'height=400,width=600')*!/;
            window.document.url = "";
          //xmywindow.screen.width = 100;
          window.print();
              //return false;
          //});
          //window.print();
      })
*/

    </script>


@endpush


