@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb ">
        <ol class="breadcrumb ">
            <ol class="breadcrumb ">
                <li class="breadcrumb-item active"><a href="/">الرئيسية</a></li>

                @if(auth()->user()->role->name != 'مدير' || auth()->user()->role->name != 'مسوؤل')
                    @php($id = auth()->user()->school_id)
                    {{--            @dd($id)--}}
                    <li class="breadcrumb-item " aria-current="page">{{auth()->user()->school->name}}</li>

                    {{--                <li class="breadcrumb-item active"><a href="{{route('cadre.employee',$id)}}">المدرسة</a></li>--}}
                @else
                    <li class="breadcrumb-item active"><a href="/cadre">الملاكات</a></li>

                @endif
            </ol>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12 stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">تعديل موظف</h6>
                    <form id="create_form" {{--enctype="multipart/form-data"--}} action="{{route('employee.update', $employee->id)}}" method="POST">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">الاسم</label>
                                    <input @if(auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل') @else disabled @endif type="text" value="{{$employee->first_name}}" name="first_name" class="form-control" placeholder="الاسم" >
                                    @error('first_name')
                                    <div class="d-flex fw-light">

                                        <p class="text-xs fs-6 text-danger ">يرجى ادخال الاسم/ </p>
                                        <p class="text-xs  text-danger mx-1"> لا يمكن ادخال اسم مكرر</p>
                                    </div>

                                    @enderror
                                </div>
                            </div><!-- Col -->
                           {{-- <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">اسم الاب والجد</label>
                                    <input @if(auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل') @else disabled @endif type="text" value="{{$employee->father_name}}" name="father_name" class="form-control" placeholder="يرجى ادخال اسم الاب والجد" >
                                    @error('father_name')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى ادخال اسم الاب والجد</p>
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">لا يمكن ادخال اسم مكرر</p>

                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">اللقب</label>
                                    <input @if(auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل') @else disabled @endif type="text" value="{{$employee->sure_name}}" name="sure_name" class="form-control" placeholder="يرجى ادخال اللقب" >
                                    @error('sure_name')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى ادخال اللقب</p>
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">لا يمكن ادخال اسم مكرر</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->--}}
                        </div><!-- Row -->

                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">الحالة</label>
                                    @if($employee->status_id == 2 || $employee->status_id == 5 || $employee->status_id == 6) {{--في انتظار الموافقة--}}

                                        <label for="exampleFormControlSelect1" id="approval" class="form-label ms-1">({{$approval}})</label>
                                    @endif

                                    {{--                                    @php(dd($status))--}}
                                    <select  class="form-select"  name="status_id" id="status">
                                        <option value="{{$employee->status_id}}">{{$employee->status->name}}</option>

                                        @foreach($statuses as $status)
                                            <option value="{{ $status->id }}" >
                                                {{ $status->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status_id')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى ادخال الحالة</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <input type="hidden" name="last_nisab_school_id" id="last_nisab_school_id">

                        @if($employee->status_id == 2)
                                @php($last_last_last_school = \App\Models\School::findOrfail($employee->last_school_employment_id))
                                <input type="hidden" value="{{$employee->last_school_employment_id}}" name="last_last_school_id" id="last_last_school">
                                <input type="hidden" value="{{$last_last_last_school->name}}" name="" id="last_last_last_school">

                            @else

                                <input type="hidden" name="last_last_school_id" id="last_last_school">
                            @endif

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">المدرسة السابقة
                                    </label>
                                    @if($employee->status_id == 2 && $approval == 'تنسيب')
                                        <input type="text" class="form-control" id="last_school_text" value="{{$employee->school->name}}" />
                                        <input type="hidden" name="last_school_employment_id" id="last_school_id" value="{{$employee->school_id}}" />


                                    @else
                                        <select class="form-select"  name="last_school_employment_id" id="last_school">
                                            @php($lastSchool = \App\Models\School::findOrfail($employee->last_school_employment_id))
                                            <option value="{{$employee->last_school_employment_id}}">{{$lastSchool->name}}</option>

                                            @foreach($schools as $index => $school)
                                                @if($index > 0)
                                                    <option value="{{ $school->id }}" >
                                                        {{ $school->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    @endif


                                    @error('last_school_employment_id')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
{{--{{dd($employee)}}--}}

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">المدرسة الحالية</label>
{{--                                    @if(auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل')--}}
                                        <select  class="form-select"  name="school_id" id="current_school">
                                            @if($employee->status_id == 2 && $approval == 'تنسيب')
                                                <option value="{{$employee->last_last_school_id}}">{{$last_last_school}}</option>

                                            @else

                                                <option value="{{$employee->school_id}}">{{$employee->school->name}}</option>
                                            @endif
                                            @foreach($schools as $index => $school)
                                                @if($index > 0)
                                                    <option value="{{ $school->id }}" >
                                                        {{ $school->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>

{{--                                    @else--}}

{{--                                    @endif--}}
                                    @error('school_id')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى اختيار المدرسة الحالية</p>
                                    @enderror

                                </div>
                            </div><!-- Col -->



                        </div><!-- Row -->
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">ايام الدوام في المدرسة الحالية</label>
                                    <label for="school_working_days"></label>
                                    <select class="form-select" name="school_working_days" id="school_working_days">
                                        <option value="{{$employee->school_working_days}}">{{$employee->school_working_days}}</option>

                                        @foreach([1, 2, 3, 4] as $count)
                                            <option value="{{ $count }}" >
                                                {{ $count }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('school_working_days')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                    @if(session('error_count'))
                                        <p class="text-xs mt-1 mb-3 text-danger py-2">{{ session('error_count') }}</p>
                                    @endif
                                </div>
                            </div><!-- Col -->

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">تكملة النصاب</label>
                                    {{--                                    @if(auth()->user()->role->name == 'مدير' || auth()->user()->role->name == 'مسوؤل')--}}
                                    <label for="nisab_school_complement"></label>
                                    <select class="form-select" name="nisab_school_complement_id" id="nisab_school_complement">
                                        @php($nisabSchools = \App\Models\School::findOrfail($employee->nisab_school_complement_id))

                                        <option value="{{$employee->nisab_school_complement_id}}">{{$nisabSchools->name}}</option>
                                        @foreach($schools as $index => $school)
                                            @if($index > 0)
                                                <option value="{{ $school->id }}">
                                                    {{ $school->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    {{--                                    @endif--}}
                                    @error('nisab_school_complement_id')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى الاختيار</p>
                                    @enderror

                                </div>
                            </div><!-- Col -->

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">عدد ايام تكملة النصاب</label>
                                    {{--                                    @php(dd($status))--}}
                                    <label for="nisab_school_working_days"></label>
                                    <select class="form-select" name="nisab_school_working_days" id="nisab_school_working_days">
                                        <option value="{{$employee->nisab_school_working_days}}">{{$employee->nisab_school_working_days}}</option>

                                        @foreach([1, 2, 3, 4] as $count)
                                            <option value="{{ $count }}">
                                                {{ $count }}
                                            </option>
                                        @endforeach

                                    </select>
                                    @error('nisab_school_working_days')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يجب ان يكون مجموع هذا الاختيار مع عدد ايام الدوام في المدرسة الحالية = 5</p>
                                    @enderror
                                    @if(session('error_count'))
                                        <p class="text-xs mt-1 mb-3 text-danger py-2">{{ session('error_count') }}</p>
                                    @endif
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
                                                <input type="radio" class="form-check-input" name="gender" value="1" id="radioDefault" {{ (old('gender') ?? $employee->gender) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="radioDefault">
                                                    ذكر
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-check mb-2">
                                                <input type="radio" class="form-check-input" name="gender" value="0" id="radioDefault1" {{ (old('gender') ?? $employee->gender) == '0' ? 'checked' : '' }}>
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
                                    <input type="date" value="{{$employee->birth_date}}" name="birth_date" class="form-control" placeholder="يرجى ادخال تاريخ التولد">
                                    @error('birth_date')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  ""</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">عنوان السكن</label>
                                    <input type="text" value="{{$employee->address}}" name="address" class="form-control" placeholder="يرجى ادخال عنوان السكن">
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
                                    <input type="text" value="{{$employee->phone}}" name="phone" class="form-control" placeholder="يرجى ادخال رقم الهاتف">
                                    @error('phone')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  "رقما"</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">الحالة الاجتماعية</label>
                                    <select  class="form-select"  name="marital_status" id="exampleFormControlSelect1">
                                        <option value="{{$employee->marital_status}}">{{$marital_status}}</option>

                                        {{--                                        @foreach($status as $staut)--}}
                                        <option value="1" {{ old('marital_status') == '1' ? 'selected' : '' }}>متزوج/ة</option>
                                        <option value="2" {{ old('marital_status') == '2' ? 'selected' : '' }}>اعزب/عزباء</option>
                                        <option value="3" {{ old('marital_status') == '3' ? 'selected' : '' }}>مطلق/ة</option>
                                        <option value="4" {{ old('marital_status') == '4' ? 'selected' : '' }}>ارمل/ة</option>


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
                                        @php($careertitle = \App\Models\Career_title::findOrfail($employee->career_title_id))

                                        <option value="{{$employee->career_title_id}}">{{$careertitle->name}}</option>

                                        @foreach($caderTitles as $title)
                                            <option value="{{ $title->id }}" >
                                                {{ $title->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                    @error('career_title_id')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  ""</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    {{--                                    @php(dd(request()))--}}
                                    <label for="exampleFormControlSelect1" class="form-label">الاختصاص الوظيفي</label>
                                    <select  class="form-select"  name="specialist_id" id="exampleFormControlSelect1">
                                        @php($spichalistes = \App\Models\Specialist::findOrfail($employee->specialist_id))

                                        <option value="{{$employee->specialist_id}}">{{$spichalistes->name}}</option>

                                        @foreach($spichalistesAll as $spichalist)
                                            <option value="{{ $spichalist->id }}" >
                                                {{ $spichalist->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                    @error('specialist_id')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  ""</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">الشهادة</label>
                                    <select  class="form-select"  name="educational_certificate" id="exampleFormControlSelect1">
                                        <option value="{{$employee->educational_certificate}}">{{$educational_certificate}}</option>

                                        {{--                                        @foreach($status as $staut)--}}
                                        <option value="1" {{ old('educational_certificate') == '1' ? 'selected' : '' }}>بكالوريوس</option>
                                        <option value="2" {{ old('educational_certificate') == '2' ? 'selected' : '' }}>دبلوم عالي</option>
                                        <option value="3" {{ old('educational_certificate') == '3' ? 'selected' : '' }}>ماجستير</option>
                                        <option value="4" {{ old('educational_certificate') == '4' ? 'selected' : '' }}>دكتوراه</option>


                                        {{--                                        @endforeach--}}

                                    </select>
                                    @error('educational_certificate')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  ""</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">تاريخ التوظيف الاول</label>
                                    <input type="date" value="{{$employee->first_employment_date}}" name="first_employment_date" class="form-control" placeholder="يرجى ادخال تاريخ التوظيف الاول">
                                    @error('first_employment_date')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  </p>
                                    @enderror
                                </div>
                            </div><!-- Col -->


                        </div>

                        <div class="row">

                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">تاريخ التوظيف في المدرسة الحالية</label>
                                    <input type="date" value="{{$employee->current_school_employment_date}}" name="current_school_employment_date" class="form-control" placeholder="يرجى ادخال تاريخ التوظيف في المدرسة الحالية">
                                    @error('current_school_employment_date')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  </p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">الايميل</label>
                                    <input type="email" value="{{$employee->email}}" name="email" class="form-control" placeholder="يرجى ادخال الايميل">
                                    @error('email')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب  </p>
                                    @enderror
                                </div>
                            </div><!-- Col -->


                        </div>


                        <div class="d-flex mt-5" dir="ltr">
                            <div class="col-6 d-flex justify-content-start">
                                <a href="{{ url('/cadre') }}" type="button" class="btn btn-secondary" style="width: 80%">الغاء</a>
                            </div>
                            <div class="col-6 d-flex justify-content-end">
                                <input type="submit" name="submit_button" id="submit_button"  class="btn btn-primary" style="width: 80%" value="تعديل" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
{{--    {{dd($employee->last_school_employment_id)}}--}}
    <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    @if(auth()->user()->role->name != 'مدير' && auth()->user()->role->name != 'مسوؤل')

    <script>
        $(document).ready(function() {
            var initial = $('#status option:selected').val() != 4 || $('#status').val() != 3;
            if( initial ) {
                $('#last_school').prop("disabled", true);
                $('#current_school').prop("disabled", true);
                $('#nisab_school_complement option:selected').val(1);
                $('#nisab_school_complement option:selected').text('لا يوجد');
                $('#nisab_school_complement').prop("disabled", true)

                $('#nisab_school_working_days option:selected').val(0);
                $('#nisab_school_working_days option:selected').text('لا يوجد');
                $('#nisab_school_working_days').prop("disabled", true)

                $('#school_working_days option:selected').val(5);
                $('#school_working_days option:selected').text(5);
                $('#school_working_days').prop("disabled", true)
            }
            $('#status').on('change', function () {
                if ($('#status option:selected').val() == 4) {
                    $('#nisab_school_complement option:selected').val(1);
                    $('#nisab_school_complement option:selected').text('لا يوجد');
                    $('#nisab_school_complement').prop("disabled", false)

                    $('#nisab_school_working_days option:selected').val(0);
                    $('#nisab_school_working_days option:selected').text('يرجى اختيار عدد ايام تكملة النصاب');
                    $('#nisab_school_working_days').prop("disabled", false)


                    $('#school_working_days option:selected').val(0);
                    $('#school_working_days option:selected').text('يرجى اختيار عدد ايام الدوام في المدرسة الحالية');
                    $('#school_working_days').prop("disabled", false)

                }
            });
        });
    </script>
    @endif



    <script>
        $(document).ready(function() {


            @if($employee->status_id == 2 && $approval == 'تنسيب')
            if ($('#status').val() == 2 ) {
                // Change the label for last_school
                $('#last_school').prev('label').text('التنسيب القديم (الحالية)');
                $('#current_school').prev('label').text('التنسيب الجديد');
            }
            @endif
            var school_working_day = $('#school_working_days option:selected').val();
            localStorage.setItem('school_working_day', school_working_day);

            var nisab_school_working_days = $('#nisab_school_working_days option:selected').val();
            localStorage.setItem('nisab_school_working_days', nisab_school_working_days);

            var nisab_school_complement = $('#nisab_school_complement option:selected').val();
            localStorage.setItem('nisab_school_complement', nisab_school_complement);

            var lastSchool = $('#last_school').val();
            localStorage.setItem('lastSchool', lastSchool);

            var currentSchool = $('#current_school').val();
            localStorage.setItem('currentSchool', currentSchool);
//alert();
            $('#status').on('change', function () {


                     if (this.value == 6 && $('#approval').text() == '(تكملة نصاب)') {
                            //alert($('#nisab_school_complement').val());
                         //$('#nisab_school_complement option:selected').val(1);
                         $('#last_nisab_school_id').val($('#nisab_school_complement').val());
                         //alert($('#last_nisab_school_id').val());
                         $('#nisab_school_complement option:selected').val(1);
                         $('#nisab_school_complement option:selected').text('لا يوجد');
                         $('#nisab_school_complement').prop("disabled", true)

                         $('#nisab_school_working_days option:selected').val(0);
                         $('#nisab_school_working_days option:selected').text('لا يوجد');
                         $('#nisab_school_working_days').prop("disabled", true)

                         $('#school_working_days option:selected').val(5);
                         $('#school_working_days option:selected').text(5);
                         $('#school_working_days').prop("disabled", true)


                     }

                if (this.value != 4 && $('#approval').text() != '(تكملة نصاب)' ) {  // لا يوجد


                        $('#nisab_school_complement option:selected').val(1);
                        $('#nisab_school_complement option:selected').text('لا يوجد');
                        $('#nisab_school_complement').prop("disabled", true)

                        $('#nisab_school_working_days option:selected').val(0);
                        $('#nisab_school_working_days option:selected').text('لا يوجد');
                        $('#nisab_school_working_days').prop("disabled", true)

                        $('#school_working_days option:selected').val(5);
                        $('#school_working_days option:selected').text(5);
                        $('#school_working_days').prop("disabled", true)


                }

                    if($('#approval').val() == 'تنسيب') {
                        if (this.value == 5) {
                            $('#nisab_school_complement').prop("disabled", true)
                            $('#nisab_school_working_days').prop("disabled", true)
                            $('#school_working_days').prop("disabled", true)
                            $('#school_working_days').val(5);
                            $('#nisab_school_working_days').val(0);
                            $('#nisab_school_complement').val(1);
                        }
                    }
                // if($('#approval').val() == 'تنسيب') {
                    if(this.value == 6 && $('#approval').text() != '(تكملة نصاب)'){
                        {{--<input type="hidden" value="{{$employee->last_school_employment_id}}" name="last_last_school_id" id="last_last_school">--}}

                        // console.log($('#last_last_last_school').val())
                        /*var lastSchool = localStorage.getItem('lastSchool');
                        //var last_last_school = localStorage.getItem('')


                        $('#last_school option:eq(0)').val($('#last_last_school').val());
                        $('#last_school option:eq(1)').text($('#last_last_last_school').val()); // text*/
                        $('#current_school').val($('#last_school_id').val());
                        $('#current_school option:first').text($('#last_school_text').val());

                        $('#last_school_id').val($('#last_last_school').val());
                        $('#last_school_text').val($('#last_last_last_school').val());


                                $('#nisab_school_complement').prop("disabled", false)

                                $('#nisab_school_working_days').prop("disabled", false)

                                $('#school_working_days').prop("disabled", false)
                        /*var school_working_day = localStorage.getItem('school_working_day');
                                if(school_working_day){
*/
                                    $('#school_working_days').val(school_working_day);

                                // }
                                $('#nisab_school_working_days').val(nisab_school_working_days);
                                $('#nisab_school_complement').val(nisab_school_complement);
                        }
                    // }
                        if (this.value == 3) {
                            $('#last_school').prev('label').text('التنسيب القديم (الحالية)');
                            $('#current_school').prev('label').text('التنسيب الجديد');
                            //$('#current_school').prev('label').css('color', 'red');
                            $('#last_last_school').val($('#last_school').val());

                            // Set the value of current_school to the selected value in last_school


                            $('#current_school').prop("disabled", false);

                            var currentSchool = localStorage.getItem('currentSchool');

                            $('#last_school').val(currentSchool);
                            $('#last_school').prop("disabled", false);


                            $('#current_school').on('change', function () {
                                $('#current_school').val($(this).val());
                            })


                        } else{
                            $('#last_school').prev('label').text('المدرسة السابقة');
                            $('#current_school').prev('label').text('المدرسة الحالية');
                            //$('#current_school').prev('label').css('color', '');

                            //$('#current_school').val($('#last_school').val());

                            //$('#current_school').val($('#last_school').val()); // TODO employee curent school
                            var lastSchool = localStorage.getItem('lastSchool');
                            if (lastSchool) {
                                $('#last_school').val(lastSchool);
                            }

                            var currentSchool = localStorage.getItem('currentSchool');
                            if (currentSchool) {
                                $('#current_school').val(currentSchool);
                            }
                            @if(auth()->user()->role->name != 'مدير' && auth()->user()->role->name != 'مسوؤل')
                            $('#last_school').prop("disabled", true);
                            $('#current_school').prop("disabled", true);
                            @endif
                        }
            })

        });

    </script>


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

    {{--@if(session()->get('errors'))
        swalMessage("error", "Error Occured");
    @endif--}}


@endpush
