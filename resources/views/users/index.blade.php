@extends('layouts.app')
@section('css')
    <link href="{{url('plugins/parsley.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.18/dist/sweetalert2.min.css" rel="stylesheet">
@endsection
@section('content')
<div class="container mt-4">
    <h2>User Management</h2>
    <button class="btn btn-primary mb-3" onclick="openAddModal()">Add User</button>

    <table class="table table-bordered" id="usersTable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
    </table>
</div>
@endsection
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="userForm" method="post" data-parsley-validate="">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="id" id="user_id">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">User Form</h5></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" id="name" required="">
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" id="email" required="">
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" id="password">
                    </div>
                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" class="form-control" data-equalto="#password" name="password_confirmation" id="password_confirmation">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
@section('scripts')
<!-- DataTables -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="{{url('plugins/parsley.js')}}"></script>

<script>
$(document).ready(function () {
    var uTable = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('users-data') }}",
        columns: [
            { data: 'name' },
            { data: 'email' },
            { data: 'created_at' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    $(document).on('click', '.edit', function(){
        var id = $(this).data('id');
        $.get('{{url("user-get")}}'+ '/' + id, function(user) {
            $('#name').val(user.name);
            $('#email').val(user.email);
            $('#user_id').val(user.id);
            $('#formMethod').val('PUT');
            $('#password').val('').attr('required', false);
            $('#password_confirmation').val('').attr('required', false);
            $('#userModal').modal('show');
        });
    });

    $(document).on('click', '.delete', function () {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "Delete this user?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('user-delete') }}/",
                    type: 'POST',
                    data: {
                        _method: 'POST',
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (res) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: "User has been deleted!",
                            showConfirmButton: false,
                            timer: 3000
                        });
                        uTable.ajax.reload();
                    },
                    error: function () {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: "Something went wrong, please try again later!",
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                });
            }
        });
    });
    $('#userForm').submit(function(e) {
        e.preventDefault();
        let id = $('#user_id').val();
        let method = $('#formMethod').val();
        let url = method === 'POST' ? "{{ route('user-store') }}" : "{{ url('user-update') }}/" + id;
        let formData = $(this).serialize();

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(res) {
                uTable.ajax.reload();
                $('#userModal').modal('hide');
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: "User added/updated successfully!",
                    showConfirmButton: false,
                    timer: 3000
                });
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: Object.values(errors).join('\n'),
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    });
});
function openAddModal() {
    $('#userForm')[0].reset();
    $('#formMethod').val('POST');
    $('#user_id').val('');
    $('#password').attr('required', true);
    $('#userModal').modal('show');
}   

function deleteUser(id) {
    if (confirm("Delete this user?")) {
        $.ajax({
            url: "{{ url('user-delete') }}/" + id,
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: "{{ csrf_token() }}"
            },
            success: function(res) {
                $(`#row-${id}`).remove();
            }
        });
    }
}
</script>
@endsection
