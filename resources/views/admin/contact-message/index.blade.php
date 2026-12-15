@extends('admin.pages.master')
@section('title', 'Contact Messages')
@section('content')

    <div class="container-fluid" id="contentContainer">
        <div class="card">
            <div class="card-header"><h4 class="card-title mb-0">Contact Messages</h4></div>
            <div class="card-body">
                <p class="text-muted small mb-3">Messages from the Contact and Franchising forms. Click <strong>View</strong> to read a message — viewing marks it as read.</p>
                <div class="table-responsive">
                    <table id="contactMessageTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr><th>Sl</th><th>Name</th><th>Email</th><th>Subject</th><th>Location</th><th>Message</th><th>Received</th><th>Read</th><th>Action</th></tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- View Message Modal --}}
    <div class="modal fade" id="viewMessageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewSubject">Message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1"><strong>From:</strong> <span id="viewName"></span> &lt;<span id="viewEmail"></span>&gt;</p>
                    <p class="mb-1" id="viewLocationRow" style="display: none;"><strong>Restaurant:</strong> <span id="viewLocation"></span></p>
                    <p class="text-muted small mb-3" id="viewDate"></p>
                    <p id="viewMessage" style="white-space: pre-wrap; line-height:1.7;"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(function () { initUI(); });

        $(document).ready(function() {
            $('#contactMessageTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                order: [[6, 'desc']],
                ajax: "{{ route('contactMessage.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'subject', name: 'subject' },
                    { data: 'location', name: 'location' },
                    { data: 'message_preview', name: 'message_preview', orderable: false, searchable: false },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            var url = "{{ URL::to('/admin/contact-message') }}";

            $("#contentContainer").on('click', '.viewBtn', function() {
                var codeid = $(this).attr('rid');
                $.get(url + '/' + codeid + '/edit', {}, function(d) {
                    $('#viewSubject').text(d.subject || 'Message');
                    $('#viewName').text(d.name || '');
                    $('#viewEmail').text(d.email || '');
                    if (d.location) {
                        $('#viewLocation').text(d.location);
                        $('#viewLocationRow').show();
                    } else {
                        $('#viewLocation').text('');
                        $('#viewLocationRow').hide();
                    }
                    $('#viewDate').text(d.created_at ? new Date(d.created_at).toLocaleString() : '');
                    $('#viewMessage').text(d.message || '');
                    var modalEl = document.getElementById('viewMessageModal');
                    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();
                    // Refresh the table now the message has been marked read.
                    reloadTable('#contactMessageTable');
                });
            });
        });
    </script>
@endsection
