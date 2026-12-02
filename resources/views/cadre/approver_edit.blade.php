@extends('layout.master')

@push('plugin-styles')
  <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
@endpush

@section('content')

    <div class="row">
        <div class="col-md-12 stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">تعديل المتعمد</h6>
                    <form id="edit_form" {{--enctype="multipart/form-data"--}} action="{{route('approver.update', $approver->id)}}" method="POST">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">اسم المتعمد</label>
                                    <input type="text" value="{{$approver->approver_name}}" name="approver_name" class="form-control" placeholder="اسم المتعمد" >
                                    @error('approver_name')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى ادخال اسم المعتمد</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div><!-- Row -->

                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">الاب والجد</label>
                                    <input type="text" value="{{$approver->father_and_grand}}" name="father_and_grand" class="form-control" placeholder="الاب والجد">
                                    @error('father_and_grand')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى ادخال اسم الاب والجد</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">الام والجد</label>
                                    <input type="text" value="{{$approver->mother_and_grand}}" name="mother_and_grand" class="form-control" placeholder="الام والجد">
                                    @error('mother_and_grand')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى ادخال اسم الام والجد</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">اسم العائلة</label>
                                    <input type="text" value="{{$approver->family_name}}" name="family_name" class="form-control" placeholder="اسم العائلة">
                                    @error('family_name')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى ادخال اسم العائلة</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div><!-- Row -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">تاريخ الولادة</label>
                                    <input type="date" value="{{$approver->birth_date}}" name="birth_date" class="form-control" placeholder="تاريخ الولادة">
                                    @error('birth_date')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">تاريخ العماد</label>
                                    <input type="date" value="{{$approver->approver_date}}" name="approver_date" class="form-control" autocomplete="off" placeholder="تاريخ العماد">
                                    @error('approver_date')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div><!-- Row -->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">اسم الاشبين</label>
                                    <input type="text" value="{{$approver->bestman_name}}" name="bestman_name" class="form-control" placeholder="اسم الاشبين">
                                    @error('bestman_name')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">اسم الكاهن</label>
                                    <input type="text" value="{{$approver->Priests_name}}" name="Priests_name" class="form-control" placeholder="اسم الكاهن">
                                    @error('Priests_name')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">اسم الكنيسة</label>
                                    <input type="text" value="{{$approver->church}}" name="church" class="form-control" placeholder="اسم الكنيسة">
                                    @error('church')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">هذا الحقل مطلوب</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->

                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">رقم الهاتف</label>
                                    <input type="text" value="{{$approver->phone}}" name="phone" class="form-control" placeholder="رقم الهاتف">
                                    @error('phone')
                                    <p class="text-xs mt-1 mb-3 text-danger py-2">يرجى ادخال رقم هاتف صحيح يحتوي على احد عشر رقما فقط!</p>
                                    @enderror
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">البريد الالكتروني</label>
                                    <input type="email" value="{{$approver->email}}" name="email" class="form-control" placeholder="البريد الالكتروني">
                                </div>
                            </div><!-- Col -->
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">الملاحضات</label>
                                    <input type="text" value="{{$approver->notes}}" name="notes" class="form-control" placeholder="الملاحضات">
                                </div>
                            </div><!-- Col -->
                        </div>
                        <div class="d-flex mt-5" dir="ltr">
                            <div class="col-6 d-flex justify-content-start">
                                <a href="{{ redirect()->back() }}" type="button" class="btn btn-secondary" style="width: 80%">الغاء</a>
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



@endsection

@push('plugin-scripts')
  <script src="{{ asset('assets/plugins/flatpickr/flatpickr.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
@endpush

@push('custom-scripts')
  <script src="{{ asset('assets/js/dashboard.js') }}"></script>

  @if(session()->get('errors'))
      swalMessage("error", "Error Occured");
  @endif

@endpush


