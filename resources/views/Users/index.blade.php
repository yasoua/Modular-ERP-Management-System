@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">الصفحة الرئيسية</a></li>
            <li class="breadcrumb-item " aria-current="page">المستخدمين</li>

        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">جميع المستخدمين</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                            <tr>
                               {{-- <th class="text-start" > </th>--}}
                                <th class="text-start" > </th>

                                <th class="text-start" >اسم المستخدم</th>

                                <th class="text-start" >البريد الالكتروني</th>
                                <th class="text-start" >الصلاحية</th>
                                <th class="text-start" >الحالة</th>
                                <th class="text-start" >المدرسة</th>
                                <th class="text-start" >الباسورد</th>


                            </tr>
                            </thead>
                            <tbody>
                            @if($users -> count() )
                                @foreach($users as $user)
                                    <tr>
                                        {{--<td>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-secondary" style="background-color: #757575; border-color: #757575" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="iconify fs-4 d-flex" data-icon="mi:options-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                   --}}{{-- <li><a class="dropdown-item d-flex" href="{{ route('user.show', $user->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:eye"></i> View</a></li>
                                                    <li><a class="dropdown-item d-flex" href="{{ route('user.edit', $user->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> Edit</a></li>
--}}{{--
                                                    <li><a class="dropdown-item delete-user d-flex" href="#" data-user-id="{{$user->id}}"><i class="iconify me-2 mt-1" data-icon="uil:trash"></i> حذف </a></li> <!-- "delete-user" custom class used for jquery function -->
                                                    </a>
                                                </ul>
                                            </div>
                                        </td>--}}

                                            <td class="dropdown">
                                                <button type="button" class="btn btn-secondary" style="background-color: #757575; border-color: #757575" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="iconify fs-4 d-flex" data-icon="mi:options-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu">
{{--                                                    <li><a class="dropdown-item d-flex" href="{{ route('approver.show', $approver->id) }}"><i class="iconify me-2 mt-1" data-icon="uil:eye"></i>عرض</a></li>--}}

                                                   {{-- <li><a href="#editUserModal" class="m-1 view" data-toggle="modal" onclick=viewUser({{$user->id}})>
                                                            <i class="iconify me-2 mt-1" data-icon="uil:edit"></i>
                                                            تعديل
                                                        </a>
                                                    </li>--}}
                                                    <!-- Button trigger modal -->
                                                    <button type="button" class="btn" id="btn" data-bs-toggle="modal" data-bs-target="#editUserModal" onclick=viewUser({{$user->id}}) data-user-id="{{$user->id}}">
                                                        تعديل
                                                    </button>


{{--                                                    <li><a class="dropdown-item d-flex" href="--}}{{--{{ route('approver.edit', $approver->id) }}--}}{{--"><i class="iconify me-2 mt-1" data-icon="uil:edit"></i> تعديل</a></li>--}}
{{--                                                        <li><a class="dropdown-item delete-approver d-flex" href="#" data-approver-id="{{$approver->id}}"><i class="iconify me-2 mt-1" data-icon="uil:trash"></i> حذف</a></li> <!-- "delete-approver" custom class used for jquery function -->--}}
{{--                                                        </a>--}}
                                                </ul>
                                            </td>

                                        <td>{{$user->name}}</td>
                                        <td>{{$user->email }}</td>
                                        <td>{{$user->role->name}}</td>
                                        <td>@if( $user->status == 0) <span class="badge bg-danger">غير فعال</span> @else <span class="badge bg-success"> فعال</span>  @endif

                                        </td>
                                        <td>{{$user->school->name}}</td>
                                        <td>{{$user->pass}}</td>



                                    </tr>



                                @endforeach
                            @else
                                <tr><td colspan="8">No users to show</td></tr>
                            @endif

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">تعديل مستخدم</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body edit_user">
                    <div class="form-group">
                        <label>الاسم</label>
                        <input type="text" id="name_input" class="form-control" required>
                    </div>
                    <div class="form-group mt-2">
                        <label>البريد الالكتروني</label>
                        <input type="email" id="email_input" class="form-control" required>
                    </div>
{{--                    <div class="form-group">--}}
{{--                        <label>الباسورد</label>--}}
{{--                        <input type="text" class="form-control" id="password_input" required></input>--}}
{{--                    </div>--}}
                    <div class="form-group mt-2">
                        <label>الصلاحية</label>
                        <div class="row d-flex">
                            <div class="col-4">
                                <div class="form-check mb-2">
                                    <input type="radio" class="form-check-input role_id" id="superadmin" name="role_id" value="1" >
                                    <label class="form-check-label" for="radioDefault">
                                        مدير
                                    </label>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check mb-2">
                                    <input type="radio" class="form-check-input role_id" id="admin" name="role_id" value="2" >
                                    <label class="form-check-label" for="radioDefault">
                                        مسوؤل
                                    </label>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check mb-2">
                                    <input type="radio" class="form-check-input role_id" id="user" name="role_id" value="3" >
                                    <label class="form-check-label" for="radioDefault1">
                                        موظف
                                    </label>
                                </div>
                            </div>


                        </div>


                    </div>
                    <div class="form-group mt-2">
                        <label for="exampleFormControlSelect1">يرجى اختيار اسم المدرسة</label>
                        <select id="select" class="form-select"  >
{{--                            <option value="">-يرجى اختيار اسم المدرسة-</option>--}}
                            <option id="select_input" value=""></option>
                            @php($schools = \App\Models\School::all())
                            @foreach($schools as $index=>$school)
                                @if($index>0)
                                <option  value="{{$school->id}}">{{$school->name}}</option>
                                @endif
                            @endforeach

                        </select>
                    </div>
                    <div class="form-group mt-2">
                        <label>الحالة</label>
                        <div class="form-check mb-2">
                            <input type="radio" class="form-check-input status" id="active" name="status" value="1" >
                            <label class="form-check-label" for="radioDefault">
                                فعال
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input type="radio" class="form-check-input status" id="unactive" name="status" value="0" >
                            <label class="form-check-label" for="radioDefault1">
                                غير فعال
                            </label>
                        </div>
                        <input type="hidden" id="user_id" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
                    <button type="button" class="btn btn-primary" onclick="editUser()" value="Save" >حفظ التغيرات</button>
                </div>
            </div>
        </div>
    </div>

{{--
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>
--}}

{{--
    <div id="editUserModal" class="modal fade">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit User</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body edit_user">
                    <div class="form-group">
                        <label>الاسم</label>
                        <input type="text" id="name_input" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>البريد الالكتروني</label>
                        <input type="email" id="email_input" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>الباسورد</label>
                        <input type="password" class="form-control" id="password_input" required></input>
                    </div>
                    <div class="form-group">
                        <label>الصلاحية</label>
                        <div class="form-check mb-2">
                            <input type="radio" class="form-check-input" id="role_id" name="role_id" value="1" id="radioDefault">
                            <label class="form-check-label" for="radioDefault">
                                مسوؤل
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input type="radio" class="form-check-input" id="role_id" name="role_id" value="2" id="radioDefault1">
                            <label class="form-check-label" for="radioDefault1">
                                مستخدم عادي
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>الحالة</label>
                        <div class="form-check mb-2">
                            <input type="radio" class="form-check-input" id="status" name="status" value="1" id="radioDefault">
                            <label class="form-check-label" for="radioDefault">
                                فعال
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input type="radio" class="form-check-input" id="status" name="status" value="0" id="radioDefault1">
                            <label class="form-check-label" for="radioDefault1">
                                غير فعال
                            </label>
                        </div>
                        <input type="hidden" id="user_id" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="button" class="btn btn-default" data-dismiss="modal" value="Cancel">
                    <input type="submit" class="btn btn-info" onclick="editUser()" value="Save">
                </div>
            </div>
        </div>
    </div>
--}}



@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/datatables-net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.js') }}"></script>
@endpush

@push('custom-scripts')
    <script>
        // $(document).ready(function() {
        //     $("#btn").click(function () {
                        function viewUser(id = 2) {

                const id_user = $(this).data("user-id")
                //console.log(id_user);
{{--                            {{\App\Models\User::findOrfail()}}--}}
                $.ajax({
                    type: 'get',
                    data: {
                        id: id,
                    },
                    url: "{{ url("user_show")}}",
                    success: function (response) {
                        //console.log(response[1][0].id);
                        $('.edit_user #user_id').val(response[0].id);
                        $('.edit_user #name_input').val(response[0].name);
                        $('.edit_user #email_input').val(response[0].email);
                        $('.edit_user #select_input').val(response[1][0].id);
                        $('.edit_user #select_input').text(response[1][0].name);
                        //var school_id = $('.edit_user #select:selected').val();
                        //console.log(school_id);


                        //$('.edit_user #password_input').val(response.password);
                        //$('.edit_user #role_id').val(response.role_id);
                        if (response[0].role_id === 1 ) {
                            $("#superadmin").prop("checked", true);
                            $('.edit_user #role_id').val(response.role_id);
                            //console.log($('.edit_user #role_id').val(response.role_id));
                        } else if (response[0].role_id === 2 ) {
                            $("#admin").prop("checked", true);
                            $('.edit_user #role_id').val(response.role_id);
                        }
                        else if (response[0].role_id === 3 ) {
                            $("#user").prop("checked", true);
                            $('.edit_user #role_id').val(response.role_id);
                        }
                        //$('.edit_user #status').val(response.status);

                        if (response[0].status === 1 ) {
                            $("#active").prop("checked", true);
                            $('.edit_user #status').val(response.status);
                        } else if (response[0].status === 0 ) {
                            $("#unactive").prop("checked", true);
                            $('.edit_user #status').val(response.status);
                        }

                    }
                // })
            })
        }



        function editUser() {
            var id = $('.edit_user #user_id').val();
            var name = $('.edit_user #name_input').val();
            var email = $('.edit_user #email_input').val();
            //var password = $('.edit_user #password_input').val();
            var role_id = $('.edit_user .role_id:checked').val();
            var status = $('.edit_user .status:checked').val();
            var school_id = $('.edit_user #select option:selected').val();
            //co
            //console.log(school_id);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: 'post',
                data: {
                    id: id,
                    name: name,
                    email: email,
                    //password: password,
                    role_id: role_id,
                    status: status,
                    school_id: school_id,
                    _token: "{{ csrf_token() }}"
                },

                url: "{{ url('user-edit') }}",


                success: function(response) {
                    //alert(response);
                    $('#editEmployeeModal').modal('hide');
                    //employeeList();
                    //alert(response.message);
                    location.reload()
                }

            })
        }


    </script>
    <script src="{{ asset('assets/js/data-table.js') }}"></script>


{{--    <script>--}}
{{--        //alert('its wok ');--}}
{{--        $('.delete-user').click(function (){--}}
{{--            var id = $(this).data('user-id');--}}

{{--            var url ="{{route('session.DestroyUser' , ':id')}}";--}}
{{--            url = url.replace(':id' , id);--}}
{{--            var token = "{{ csrf_token() }}";--}}
{{--            Swal.fire({--}}
{{--                title: "هل انت متاكد?",--}}
{{--                text: "سوف يتم مسح المستخدم ولا يمكن التراجع!",--}}
{{--                icon: 'warning',--}}
{{--                showCancelButton: true,--}}
{{--                focusConfirm: false,--}}
{{--                confirmButtonText: "نعم, قم بلمسح!",--}}
{{--                cancelButtonText: "الغاء",--}}
{{--                customClass: {--}}
{{--                    confirmButton: 'btn btn-sm btn-primary mr-3 /*rounded-pill*/ mx-2',--}}
{{--                    cancelButton: 'btn btn-sm btn-secondary /*rounded-pill*/ mx-2'--}}
{{--                },--}}
{{--                showClass: {--}}
{{--                    popup: 'swal2-noanimation',--}}
{{--                    backdrop: 'swal2-noanimation'--}}
{{--                },--}}
{{--                buttonsStyling: false--}}
{{--            }).then((result) => {--}}
{{--                if (result.isConfirmed) {--}}
{{--                    $.ajax({--}}
{{--                        type: 'POST',--}}
{{--                        url: url,--}}
{{--                        data: {--}}
{{--                            '_token': token,--}}
{{--                            '_method': 'DELETE'--}}
{{--                        },--}}
{{--                        success: function(data) {--}}
{{--                            if (data.status == 'success') {--}}
{{--                                location.reload();--}}
{{--                            }--}}
{{--                        },--}}
{{--                    });--}}
{{--                }--}}
{{--            });--}}


{{--        });--}}
{{--    </script>--}}
@endpush

