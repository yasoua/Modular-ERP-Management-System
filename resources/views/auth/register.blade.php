@extends('layout.master')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">تسجيل مستخدم جديد</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-start">الاسم</label>

                            <div class="col-md-8 ">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-start">البريد الالكتروني</label>

                            <div class="col-md-8">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-strat">كلمة السر</label>

                            <div class="col-md-8">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-start">تاكيد كلمة السر</label>

                            <div class="col-md-8">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>
                        <input id="pass" type="hidden" class="form-control" name="pass" required autocomplete="new-password">

                        <div class="row mb-3">
                            <label for="" class="col-md-4 col-form-label text-md-start">صلاحية المستخدم</label>
                            @if(auth()->user()->role_id == 1)
                            <div class="col-md-3 ">
                                <div class="form-check mb-2">
                                    <input type="radio" class="myCheckbox form-check-input" name="role_id" value="1" id="superadmin">
                                    <label class="form-check-label" for="radioDefault">
                                        تربية الحمدانية
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check mb-2">
                                    <input type="radio" class="myCheckbox form-check-input" name="role_id" value="2" id="superadmin">
                                    <label class="form-check-label" for="radioDefault1">
                                        مسوؤل
                                    </label>
                                </div>
                            </div>
                            @endif
                            <div class="col-md-2">
                                <div class="form-check mb-2">
                                    <input type="radio" class="form-check-input" name="role_id" value="3" id="user">
                                    <label class="form-check-label" for="radioDefault1">
                                        موظف
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label  class="col-md-4 col-form-label text-md-start">اسم المدرسة</label>

                            <div class="col-md-8">
                                <div class="mb-3">
                                    @php($schools = \App\Models\School::all())

                                    <label for="exampleFormControlSelect1"></label>
                                    <select class="form-select" name="school_id" id="School_selection">
                                        <option value="">-يرجى اختيار اسم المدرسة-</option>

                                        @foreach($schools as $school)
                                            @if($school->id > 1)
                                            <option  value="{{ $school->id }}">{{$school->name}}</option>
                                            @endif
                                        @endforeach

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-md-4 col-form-label text-md-start">حالة المستخدم</label>

                            <div class="col-md-3 ">
                                <div class="form-check mb-2">
                                    <input type="radio" class="form-check-input" name="status" value="1" id="radioDefault">
                                    <label class="form-check-label" for="radioDefault">
                                        فعال
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-check mb-2">
                                    <input type="radio" class="form-check-input" name="status" value="0" id="radioDefault1">
                                    <label class="form-check-label" for="radioDefault1">
                                        غير فعال
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    تسجيل
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>

<script>
    $('#superadmin').on('change',function () {
        if (this.value == 1  || this.value == 2) {
            $('#School_selection option:selected').val(1);
            $('#School_selection option:selected').text('لا يوجد');
            $('#School_selection').prop("disabled" , true)
        }else {
            $('#School_selection').prop("disabled" , false)
        }
    });
    $('#user').on('change',function () {
        if (this.value == 3 ) {
            $('#School_selection').prop("disabled" , false)

        }else {

            $('#School_selection').prop("disabled" , true)
        }
    });
    /*$('#user').on('change',function () {
        if (this.value == 3 ) {

            $('#School_selection option:selected').val(1);
            $('#School_selection option:selected').text('لا يوجد');
            $('#School_selection').prop("disabled" , false);
        }else {
            $('#School_selection').prop("disabled" , true);

        }
    });*/
    /*$('.myCheckbox').each(function() {
        if ($(this).is(':checked')) {
            alert('Checkbox is checked');
        } else {
            console.log('Checkbox is not checked');
        }
    });*/
</script>
{{--
<script>
    // Add an event listener to each radio button
    const radioButtons = document.querySelectorAll('input[name="role_id"]');
    const selectElement = document.getElementById('exampleFormControlSelect1');

    radioButtons.forEach(radioButton => {
        radioButton.addEventListener('change', function () {
            // Enable or disable the select based on the selected radio button
            if ( this.value === '1' || this.value === '2'){
                selectElement.disabled ;
            } else {
                selectElement ;

            }
        });
    });
</script>
--}}
@endsection
