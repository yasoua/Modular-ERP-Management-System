@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb ">
        <ol class="breadcrumb ">
            <li class="breadcrumb-item active"><a href="#">الرئيسية</a></li>
            <li class="breadcrumb-item active" ><a href="/cadre">المِلاك</a></li>
            <li class="breadcrumb-item " aria-current="page">الموافقات</li>

        </ol>
    </nav>

    <div class="row">

        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6 class="card-title">الموافقات</h6>
                        @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2 )
                        <div class="me-2 mt-0 pt-0">

                            <a href="#" id="generate_PDF" type="button" class="delete-approval  p-1 m-1 mt-0 btn btn-info btn-icon-text mb-2 mb-md-0">
                                <i class="btn-icon-prepend" data-feather="trash"></i>
                                حذف الموافقات
                            </a>
                        </div>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                            <tr>
                                @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2 )
                                    <th class="text-center" > </th>
                                @endif
                                <th class="text-center" >اسم المستخدم</th>
                                <th class="text-center" >الاجراء</th>

                                <th class="text-center" >اسم الموظف</th>

                                <th class="text-center" >التاريخ</th>

                            </tr>
                            </thead>
                            <tbody>
                            @if($approvals -> count() )
                                @foreach($approvals as $approval)
                                    <tr>
                                    @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2 )
                                        <td class="text-center" >
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-secondary" style="background-color: #757575; border-color: #757575" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="iconify fs-4 d-flex" data-icon="mi:options-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu">
{{--                                                    <li><a class="dropdown-item d-flex" href="{{ route('employee.show', $approval->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:eye"></i> عرض</a></li>--}}
                                                    <li><a class="dropdown-item d-flex" href="{{ route('employee.edit', $approval->employee_id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>
{{--                                                    <li><a class="dropdown-item delete-approver d-flex" href="#" data-approver-id="{{$approval->id}}"><i class="iconify me-2 mt-1" data-icon="uil:trash"></i> Delete</a></li> <!-- "delete-approver" custom class used for jquery function -->--}}
{{--                                                    </a>--}}
                                                </ul>
                                            </div>
                                        </td>
                                        @endif
                                        <td class="text-center" >{{$approval->user->name }}</td>
                                        <td class="text-center" >{{$approval->action}}</td>
                                        <td class="text-center" >
{{--                                            @if($approval->approver_id != null)--}}
                                            @php($employee = \App\Models\Employee::findOrfail($approval->employee_id))
{{--                                            {{dd($employee)}}--}}
                                            {{$approval->employee->first_name}}
{{--                                            @endif--}}

                                        </td>

                                        <td class="text-center" >{{$approval->created_at}}</td>

                                    </tr>
                                @endforeach

                            @else
                                <tr><td colspan="8">لا يوجد</td></tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <ul class="pagination justify-content-between">
                    <div class="mx-3" {{ $approvals->links() }} </div>
                </ul>

            </div>
        </div>
    </div>





@endsection

{{--@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/datatables-net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.js') }}"></script>
@endpush--}}

@push('custom-scripts')
    <script src="{{ asset('assets/js/data-table.js') }}"></script>

    <script>
        //alert('its wok ');
        $('.delete-approval').click(function (){
            // var id = $(this).data('employee-id');
            var url = "{{ route('delete.old.records') }}";
            // url = url.replace(':id' , id);
            var token = "{{ csrf_token() }}";
            Swal.fire({
                title: "هل انت متاكد؟ ",
                text: "سوف يتم حذف الموافقات ولا يمكن التراجع!!  سيتم حذف الموافقات التي مر اسبوعان من تاريخ انشائها",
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
                        type: 'PUT',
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

