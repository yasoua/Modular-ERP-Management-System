@extends('layout.master')

@push('plugin-styles')
  <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb ">
        <ol class="breadcrumb ">
            <li class="breadcrumb-item active"><a href="#">الرئيسية</a></li>
            <li class="breadcrumb-item active" ><a href="/cadre">المِلاك</a></li>
            <li class="breadcrumb-item " aria-current="page">اضافة مدرسة</li>

        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">اضافة مدرسة</h6>
                    <form id="create_form" {{--enctype="multipart/form-data"--}} action="{{route('cadre.store')}}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">اسم المدرسة</label>
                                    <input type="text" value="{{old('name')}}" name="name" class="form-control" placeholder="اسم المدرسة" >
                                    @error('name')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى ادخال اسم المدرسة</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div><!-- Row -->

                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">نوع المدرسة</label>
                                    <select class="form-select"  name="school_type_id" id="exampleFormControlSelect1">
                                        <option value="">-يرجى اختيار نوع المدرسة-</option>

                                    @foreach($schoolTypes as $schoolType)
                                            <option  value="{{ $schoolType->id }}">{{$schoolType->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('school_type_id')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">ملاك المدرسة</label>
                                    <select class="form-select"  name="cadre_id" id="exampleFormControlSelect1">
                                        <option value="">-يرجى اختيار ملاك المدرسة-</option>

                                        @foreach($cadres as $cadre)
                                            <option  value="{{ $cadre->id }}">{{$cadre->name}}</option>
                                        @endforeach

                                    </select>
                                    @error('cadre_id')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">عدد الطلبة</label>
                                    <input type="text"  value="{{old('students_number')}}" name="students_number" class="form-control" placeholder="يرجى ادخال عدد الطلبة">
                                    @error('students_number')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  "رقما"</p>

                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div><!-- Row -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">العدد الكلي للشُعب</label>
                                    <input type="text" value="{{old('rows_category_number')}}" name="rows_category_number" class="form-control" placeholder="يرجى ادخال العدد الكلي للشُعب">
                                    @error('rows_category_number')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  "رقما"</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">المدرسة المدمجة</label>
                                    <input type="text" value="{{old('integrated_school')}}" name="integrated_school" class="form-control" placeholder="يرجى ادخال المدرسة المدمجة">
                                    @error('integrated_school')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div><!-- Row -->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">عدد الطلبة الكلي</label>
                                    <input type="text" value="{{old('row_student_number')}}" name="row_student_number" class="form-control" placeholder="يرجى ادخال العدد الكلي للطلبة">
                                    @error('row_student_number')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  "رقما"</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div>

                        <div class="d-flex mt-5" dir="ltr">
                            <div class="col-6 d-flex justify-content-start">
                                <a href="{{ url()->previous() }}" type="button" class="btn btn-secondary" style="width: 80%">الغاء</a>
                            </div>
                            <div class="col-6 d-flex justify-content-end">
                                <input type="submit" name="submit_button" id="submit_button"  class="btn btn-primary" style="width: 80%" value="اضافة" />
                            </div>
                        </div>
                    </form>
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
