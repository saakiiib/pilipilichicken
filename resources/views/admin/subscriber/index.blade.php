@extends('admin.pages.master')
@section('title', 'Newsletter Subscribers')
@section('content')

    <div class="container-fluid" id="editThisFormContainer" style="display:none;">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Update Subscriber</h4>
                    </div>
                    <div class="card-body">
                        <form id="updateThisForm">
                            @csrf
                            <input type="hidden" id="codeid" name="codeid">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" id="updateBtn" class="btn btn-primary">Update</button>
                        <button type="button" id="FormCloseBtn" class="btn btn-light">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid" id="contentContainer">
        <div class="card">
            <div class="card-header"><h4 class="card-title mb-0">Newsletter Subscribers</h4></div>
            <div class="card-body">
                <p class="text-muted small mb-3">People who signed up via the newsletter forms on the website. Toggle to activate / deactivate a subscriber, or use Edit to change their email.</p>
                <div class="table-responsive">
                    <table id="subscriberTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr><th>Sl</th><th>Email</th><th>Subscribed On</th><th>Status</th><th>Action</th></tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(function () { initUI(); });

        $(document).ready(function() {
            $('#subscriberTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: "{{ route('subscriber.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'email', name: 'email' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            var url = "{{ URL::to('/admin/subscriber') }}";
            var upurl = "{{ URL::to('/admin/subscriber-update') }}";

            $("#contentContainer").on('click', '.editBtn', function() {
                var codeid = $(this).attr('rid');
                $.get(url + '/' + codeid + '/edit', {}, function(d) {
                    $("#email").val(d.email);
                    $("#status").val(d.status ? '1' : '0');
                    $("#codeid").val(d.id);
                    $("#editThisFormContainer").show(300);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            });

            $("#FormCloseBtn").click(function() {
                $("#editThisFormContainer").hide(200);
                $('#updateThisForm')[0].reset();
            });

            $("#updateBtn").click(function() {
                var fd = new FormData();
                fd.append("email", $("#email").val());
                fd.append("status", $("#status").val());
                fd.append("codeid", $("#codeid").val());

                $.ajax({
                    url: upurl,
                    method: "POST",
                    contentType: false,
                    processData: false,
                    data: fd,
                    success: function(d) {
                        showSuccess(d.message);
                        $("#editThisFormContainer").slideUp(300);
                        reloadTable('#subscriberTable');
                        $('#updateThisForm')[0].reset();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            showError(Object.values(xhr.responseJSON.errors)[0][0]);
                        } else {
                            showError(xhr.responseJSON?.message ?? "Something went wrong!");
                        }
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection
