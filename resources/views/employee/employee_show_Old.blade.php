@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb ">
        <ol class="breadcrumb ">
            <li class="breadcrumb-item active"><a href="/">الرئيسية</a></li>
            @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)

                <li class="breadcrumb-item active"><a href="/cadre">الملاكات</a></li>
            @endif
            <li class="breadcrumb-item " aria-current="page">
                <span>المدرسة</span>
                @if(auth()->user()->role_id != 1 && auth()->user()->role_id != 2)
                    {{auth()->user()->school->name }}
                @endif</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12 stretch-card">
            <div class="card">
                <a class="pt-1 pb-2 ms-4 border-1 border-bottom" href="{{route('employee.edit',$employee->id)}}">تعديل</a>
                <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3 d-flex">
                                    <label class="form-label">الاسم الرباعي واللقب: </label>
                                    <div class="mx-2">
                                        {{$employee->first_name}}
                                    </div>
                                </div>
                            </div><!-- Col -->

                        </div><!-- Row -->

                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3 d-flex">
                                    <label for="exampleFormControlSelect1" class="form-label">المدرسة الحالية: </label>
                                    <div>{{$employee->school->name}}</div>
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    @php($school = \App\Models\School::findOrfail($employee->last_school_employment_id))
                                    <label for="exampleFormControlSelect1" class="form-label">المدرسة الحالية</label>
                                    <div>{{$school->name}}</div>
                                </div>
                            </div><!-- Col -->

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">الحالة</label>
                                    {{--                                    @php(dd($status))--}}
                                    <select disabled class="form-select"  name="status_id" id="exampleFormControlSelect1">
                                        {{--                                        <option value="">-يرجى اختيار ملاك المدرسة-</option>--}}

                                        {{--                                        @foreach($status as $staut)--}}
                                        <option selected value="{{$employee->status_id}}">{{$employee->status->name}}</option>
                                        {{--                                        @endforeach--}}

                                    </select>
                                </div>
                            </div><!-- Col -->
                        </div><!-- Row -->
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">الجنس</label>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="col-md-3 ">
                                            <div class="form-check mb-2">
                                                <input type="radio" class="form-check-input" name="gender" value="1" id="radioDefault">
                                                <label class="form-check-label" for="radioDefault">
                                                    ذكر
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-check mb-2">
                                                <input type="radio" class="form-check-input" name="gender" value="0" id="radioDefault1">
                                                <label class="form-check-label" for="radioDefault1">
                                                    انثى
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    @error('gender')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">تاريخ التولد</label>
                                    <input type="date" value="{{old('birth_date')}}" name="birth_date" class="form-control" placeholder="يرجى ادخال تاريخ التولد">
                                    @error('birth_date')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  "رقما"</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">عنوان السكن</label>
                                    <input type="text" value="{{old('address')}}" name="address" class="form-control" placeholder="يرجى ادخال عنوان السكن">
                                    @error('address')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div><!-- Row -->
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">رقم الهاتف</label>
                                    <input type="text" value="{{old('phone')}}" name="phone" class="form-control" placeholder="يرجى ادخال رقم الهاتف">
                                    @error('phone')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  "رقما"</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">الحالة الاجتماعية</label>
                                    <select  class="form-select"  name="marital_status" id="exampleFormControlSelect1">
                                        <option value="">-يرجى اختيار الحالة الاجتماعية-</option>

                                        {{--                                        @foreach($status as $staut)--}}
                                        <option  value="1">متزوج/ة</option>
                                        <option  value="2">اعزب/عزباء</option>
                                        <option  value="3">مطلق/ة</option>
                                        <option  value="4">ارمل/ة</option>

                                        {{--                                        @endforeach--}}

                                    </select>
                                    @error('marital_status')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  ""</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">العنوان الوظيفي</label>
                                    <select  class="form-select"  name="career_title_id" id="exampleFormControlSelect1">
{{--                                        <option value="">العنوان الوظيفي</option>--}}
                                            @php($carrertittle = \App\Models\Career_title::findOrfail($employee->career_title_id))

                                            <option selected value="{{ $carrertittle->id }}">{{$carrertittle->name}}</option>


                                    </select>

                                </div>
                            </div><!-- Col -->
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">الاختصاص الوظيفي</label>
                                    <select  class="form-select"  name="specialist_id" id="exampleFormControlSelect1">
{{--                                        <option value="">- الاختصاص الوظيفي-</option>--}}
                                        @php($spichalist = \App\Models\Specialist::findOrfail($employee->specialist_id))

                                            <option  value="{{ $spichalist->id }}">{{$spichalist->name}}</option>


                                    </select>

                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">الشهادة</label>
                                    <select  class="form-select"  name="educational_certificate" id="exampleFormControlSelect1">
{{--                                        <option value="">-يرجى اختيار الشهادة-</option>--}}

                                        {{--                                        @foreach($status as $staut)--}}
                                        <option @if($employee->educational_certificate == 1)selected @endif  value="1">بكالوريوس</option>
                                        <option @if($employee->educational_certificate == 2)selected @endif value="2">دبلوم عالي</option>
                                        <option @if($employee->educational_certificate == 3)selected @endif value="3">ماجستير</option>
                                        <option @if($employee->educational_certificate == 4)selected @endif value="4">دكتوراه</option>

                                        {{--                                        @endforeach--}}

                                    </select>

                                </div>
                            </div><!-- Col -->

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">تاريخ التوظيف الاول</label>
                                    <input type="date" value="{{$employee->first_employment_date}}" name="first_employment_date" class="form-control" placeholder="يرجى ادخال تاريخ التوظيف الاول">
                                </div>
                            </div><!-- Col -->


                        </div>

                        <div class="row">

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">تاريخ التوظيف في المدرسة الحالية</label>
                                    <input type="date" value="{{$employee->current_school_employment_date}}" name="current_school_employment_date" class="form-control" placeholder="يرجى ادخال تاريخ التوظيف في المدرسة الحالية">

                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">الايميل</label>
                                    <input type="email" value="{{$employee->email}}" name="email" class="form-control" placeholder="الايميل">

                                </div>
                            </div><!-- Col -->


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

@endpush
