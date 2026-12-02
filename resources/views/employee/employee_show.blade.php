@extends('layout.master')

@push('plugin-styles')
  <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
{{--  <link rel="stylesheet" type="text/css" href="{{ asset('css/print.css') }}" media="print">--}}

@endpush

@section('content')

    <div class="row">

        <div class="col-md-12 grid-margin stretch-card">
            <div class="card" id="htmlContent">

                <div class="card-body">
                   {{-- <h5 class="card-title fs-4 d-flex justify-content-center">

                    </h5>--}}

                    <h6 class="card-title fs-4 d-flex justify-content-center">معلومات الموظف</h6>
<div class="d-flex justify-content-center ">
    <div class="row offset-4">
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الاسم الرباعي واللقب:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$employee->first_name}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">المدرسة الحالية:</label>
            <div class="col-sm-9 d-flex">
                <div class="py-2">{{$employee->school->name}}</div>
                @if($employee->nisab_school_complement_id != 1)
                    @php($nisab_school = \App\Models\School::findOrfail($employee->nisab_school_complement_id))
                    <div class="py-2 ms-1"><span> و تكملة النصاب في </span> {{$nisab_school->name}}</div>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">المدرسة السابقة:</label>
            <div class="col-sm-9">
                @php($last_school = \App\Models\School::findOrfail($employee->last_school_employment_id))
                <div class="py-2">{{$last_school->name}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">حالة الموظف:</label>
            <div class="col-sm-9">
                @php($status = \App\Models\Status::findOrfail($employee->status_id))

                <div class="badge py-2 {{$status->color}}">{{$status->name}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الجنس:</label>
            <div class="col-sm-9">
                <div class="py-2">@if($employee->gender == 1)ذكر @elseانثى @endif</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">تاريخ التولد:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$employee->birth_date}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">عنوان السكن:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$employee->address}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">رقم الهاتف:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$employee->phone}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الايميل:</label>
            <div class="col-sm-9">
                <div class="py-2">@if($employee->email != null){{$employee->email}} @elseلا يوجد @endif</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الحالة الاجتماعية:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$marital_status[0]}}</div>
            </div>
        </div>
        <div class="row mb-3">
            @php($carrertittle = \App\Models\Career_title::findOrfail($employee->career_title_id))

            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">العنوان الوظيفي:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$carrertittle->name}}</div>
            </div>
        </div>
        <div class="row mb-3">
            @php($spichalist = \App\Models\Specialist::findOrfail($employee->specialist_id))

            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الاختصاص الوظيفي:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$spichalist->name}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الشهادة:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$educational_certificate[0]}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">تاريخ التوظيف الاول:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$employee->first_employment_date}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">تاريخ التوظيف في المدرسة الحالية:</label>
            <div class="col-sm-9">
                <div class="py-2">{{$employee->current_school_employment_date}}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">ايام الدوام:</label>
            <div class="col-sm-9">
                <div class="py-2"> {{$employee->school_working_days}} يوم</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">ايام تكملة النصاب:</label>
            <div class="col-sm-9">
                <div class="py-2"> {{$employee->nisab_school_working_days}} يوم </div>
            </div>
        </div>



    </div>
    <div class="row ">

    </div>

</div>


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



@endpush


