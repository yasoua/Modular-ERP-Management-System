@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
{{--<link href="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.css') }}" rel="stylesheet" />--}}

@endpush

@section('content')
    <nav class="page-breadcrumb ">
        <ol class="breadcrumb ">
            <li class="breadcrumb-item active"><a href="#">الرئيسية</a></li>
            <li class="breadcrumb-item " aria-current="page">المِلاك</li>
        </ol>
    </nav>
    <div class="{{--d-flex justify-content-between align-items-center flex-wrap grid-margin--}}">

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

    <div class="row">
        <div class="col-12 col-xl-12 stretch-card">
            <div class="row flex-grow-1">
                <div class="col-md-4 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div  class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0">الحمدانية</h6>
                                <div class="dropdown mb-2">
                                    <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                                        <a class="dropdown-item d-flex align-items-center" href="{{route('cadreAlhamdaniya')}}"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">عرض</span></a>

                                        {{-- <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="edit-2" class="icon-sm me-2"></i> <span class="">Edit</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="trash" class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="printer" class="icon-sm me-2"></i> <span class="">Print</span></a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="download" class="icon-sm me-2"></i> <span class="">Download</span></a>
                                --}}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6 col-md-12 col-xl-5">
                                    <h6 class="mb-2">{{$al_hamdaniya}} <span>عدد المِلاكات </span> </h6>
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

                <div class="col-md-4 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0">برطلة</h6>
                                {{--@auth()
                                    @if (auth()->user()->role->name == 'admin')--}}
                                        <div class="dropdown mb-2">

                                            <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                            </button>

                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item d-flex align-items-center" href="{{route('cadreBartillah')}}"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">عرض</span></a>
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
                                    <h6 class="mb-2">{{$bartillah}} <span>عدد المِلاكات </span> </h6>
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
                <div class="col-md-4 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <h6 class="card-title mb-0">كوير</h6>
                                {{--@auth()
                                    @if (auth()->user()->role->name == 'admin')--}}
                                        <div class="dropdown mb-2">

                                            <button class="btn btn-link p-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                            </button>

                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item d-flex align-items-center" href="{{route('cadreQueer')}}"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">عرض</span></a>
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
                                    <h6 class="mb-2">{{$queer}} <span>عدد المِلاكات </span> </h6>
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
                    <div class="d-flex justify-content-between">
                        <h6 class="card-title mt-1">المِلاكات</h6>
                        @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                        <div class="me-2 mt-0 pt-0 ">

                            <a href="{{route('cadrebackup')}}" id="generate_PDF" type="button" class="delete-approval  p-1 m-1 mt-0 btn btn-light btn-icon-text mb-2 mb-md-0">
                                <i class="btn-icon-prepend" data-feather="download-cloud"></i>
                                تصدير المِلاكات
                            </a>
                        </div>
                        @endif
                    </div>


                    <div class="row d-flex align-items-center  text-center justify-content-between">
                        <div class="col-3 ">
                            <a href="{{route('cadre.index')}}" class="text-black"><span>حذف الفلتر:</span> {{request('name')}} {{--{{request('father_name')}} {{request('sure_name')}}--}}</a>
                        </div>
                        <div class="col-6">
                            <form action="#" method="GET" role="search">
                                                            {{--{{method('GET')}}
                                                            {{ csrf_field() }}--}}
                                <div class="input-group ">
                                    <button type="submit" class="btn btn-primary">
                                                                                                <span class="glyphicon glyphicon-search"></span>
                                                                                                <a href="https://www.flaticon.com/free-icons/search-bar" title="search bar icons"></a>
                                        <img src="{{asset('assets/images/search.png')}}" srcset="{{asset('assets/images/search.png')}} 4x"  style="height: 20px; width: 20px; color: white"  alt="">
                                    </button>
                                    <div class="">
                                        <label>
                                            <input type="text" class="form-control border" name="name"  placeholder="اسم المدرسة" value="{{request('name')}}">
                                        </label>


                                    </div>

                                    {{--<div class="mx-1">
                                        <input type="text" class="form-control border" name="father"
                                               placeholder="اسم الاب والجد" value="{{request('father')}}">
                                    </div>
                                    <div class="mx-1">
                                        <label>
                                            <input type="text" class="form-control border" name="family"
                                                   placeholder="اسم العائلة" value="{{request('family')}}">
                                        </label>
                                    </div>--}}





                                                                                   {{-- <span class="input-group-btn">

                                                                                    </span>--}}
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                            <tr>
                                <th class="text-center" > </th>
                                <th class="text-center" >ت </th>

                                <th class="text-center" >المدرسة</th>
                                <th class="text-center" >النوع</th>
                                <th class="text-center" >الملاك</th>
                                <th class="text-center" >عدد الطلاب</th>
                                <th class="text-center" >عدد الشعب</th>
                                <th class="text-center" >المدرسة المدمجة</th>
                                <th class="text-center" >عدد الصفوف</th>
                            </tr>
                            </thead>
                            <tbody>
{{--                            @php(dd($cadres))--}}
                            @if($cadres->count() > 0)
                                @foreach($cadres as $index =>  $cadre)
                                    @if($cadre->id != 1)

                                    <tr >
                                        <td class="text-center" >
{{--                                            @auth()--}}
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-secondary" style="background-color: #757575; border-color: #757575" data-bs-toggle="dropdown" aria-expanded="true">
                                                        <i class="iconify fs-4 d-flex" data-icon="mi:options-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item d-flex" href="{{ route('cadre.employee', $cadre->id ) }}"><i class="iconify me-2 mt-1" data-icon="uil:eye"></i>عرض</a></li>

                                                        @if (auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل')
                                                            <li><a class="dropdown-item d-flex" href="{{ route('cadre.edit', $cadre->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>
                                                            <li><a class="dropdown-item delete-cadre d-flex" href="#" data-cadre-id="{{$cadre->id}}"><i class="iconify me-2 mt-1" data-icon="uil:trash"></i> حذف</a></li> <!-- "delete-approver" custom class used for jquery function -->
                                                            @endif

                                                    </ul>
                                                </div>
{{--                                            @endauth--}}
                                        </td>
                                        <td class="text-center" >{{$count++ }}</td>
{{--                                        <td >{{$cadre->name }}</td>--}}

                                        <td class="text-center"  ><a class="text-center" href="{{ route('cadre.employee', $cadre->id ) }}"><div class="text-center">{{$cadre->name }}</div></a></td>
                                        <td class="text-center" >{{$cadre->schooltype->name }}</td>
                                        <td class="text-center" >{{$cadre->cadre->name }}</td>
                                        <td class="text-center" >{{$cadre->students_number }}</td>
                                        <td class="text-center" >{{$cadre->rows_category_number }}</td>
                                        <td class="text-center" >{{$cadre->integrated_school }}</td>
                                        <td class="text-center" >{{$cadre->row_student_number }}</td>
                                    </tr>
                                    @endif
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

                            </tbody>
                        </table>


                    </div>

                </div>
                <ul class="pagination justify-content-center">
                    <div class="mx-3"> {{ $cadres->links() }} </div>
                </ul>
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
            {{--<script src="{{ asset('assets/plugins/datatables-net/jquery.dataTables.js') }}"></script>
            <script src="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.js') }}"></script>--}}
            <script src="{{ asset('assets/plugins/flatpickr/flatpickr.min.js') }}"></script>
            <script src="{{ asset('assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
        @endpush

        @push('custom-scripts')
{{--            <script src="{{ asset('assets/js/data-table.js') }}"></script>--}}
            <script src="{{ asset('assets/js/dashboard.js') }}"></script>
<script>
    //alert('its wok ');
    $('.delete-cadre').click(function (){
        var id = $(this).data('cadre-id');
        var url = "{{route('cadre.destroy' , ':id')}}";
        url = url.replace(':id' , id);
        var token = "{{ csrf_token() }}";
        Swal.fire({
            title: "هل انت متاكد?",
            text: "سوف يتم مسح الكادر ولا يمكن التراجع!",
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


        @endpush
