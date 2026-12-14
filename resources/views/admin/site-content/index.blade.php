@extends('admin.pages.master')
@section('title', 'Homepage Content')
@section('content')

    <div class="container-fluid" id="newBtnSection">
        <div class="row mb-3">
            <div class="col-auto">
                <button type="button" class="btn btn-primary" id="newBtn">Add New Content Block</button>
            </div>
        </div>
    </div>

    <div class="container-fluid" id="addThisFormContainer">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1" id="cardTitle">Add New Content Block</h4>
                    </div>
                    <div class="card-body">
                        <form id="createThisForm">
                            @csrf
                            <input type="hidden" id="codeid" name="codeid">
                            <p class="text-muted small mb-3">Keys used by the site: <code>home_story</code>, <code>home_cta</code>, <code>about_story</code>.</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Key <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="key" name="key" placeholder="home_story">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Label</label>
                                    <input type="text" class="form-control" id="label" name="label">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" id="title" name="title">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Subtitle / Eyebrow</label>
                                    <input type="text" class="form-control" id="subtitle" name="subtitle">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Content</label>
                                    <textarea class="form-control summernote" id="content" name="content" rows="6"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" class="form-control" id="button_text" name="button_text">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Button URL</label>
                                    <input type="text" class="form-control" id="button_url" name="button_url">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Image (upload)</label>
                                    <input type="file" class="form-control" id="image" accept="image/*" onchange="previewImage(event, '#preview-image')">
                                    <img id="preview-image" src="#" alt="" class="img-thumbnail rounded mt-3" style="max-width: 300px; display: none;">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Or Image URL</label>
                                    <input type="text" class="form-control" id="image_url" name="image_url" placeholder="https://...">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" min="0" class="form-control" id="sort_order" name="sort_order" value="0">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="status" name="status" checked>
                                        <label class="form-check-label" for="status">Active</label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" id="addBtn" class="btn btn-primary" value="Create">Create</button>
                        <button type="button" id="FormCloseBtn" class="btn btn-light">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid" id="contentContainer">
        <div class="card">
            <div class="card-header"><h4 class="card-title mb-0">Homepage &amp; Page Content Blocks</h4></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="siteContentTable" class="table table-bordered table-striped">
                        <thead>
                            <tr><th>Sl</th><th>Image</th><th>Key</th><th>Label</th><th>Title</th><th>Sort</th><th>Status</th><th>Action</th></tr>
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
            $('#siteContentTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: "{{ route('siteContent.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'image', name: 'image', orderable: false, searchable: false },
                    { data: 'key', name: 'key' },
                    { data: 'label', name: 'label' },
                    { data: 'title', name: 'title' },
                    { data: 'sort_order', name: 'sort_order' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            $("#addThisFormContainer").hide();
            $("#newBtn").click(function() {
                clearform();
                $("#newBtn").hide(100);
                $("#addThisFormContainer").show(300);
            });

            $("#FormCloseBtn").click(function() {
                $("#addThisFormContainer").hide(200);
                $("#newBtn").show(100);
                clearform();
            });

            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            var url = "{{ URL::to('/admin/site-content') }}";
            var upurl = "{{ URL::to('/admin/site-content-update') }}";

            function buildFormData(isUpdate) {
                var fd = new FormData();
                fd.append("key", $("#key").val());
                fd.append("label", $("#label").val());
                fd.append("title", $("#title").val());
                fd.append("subtitle", $("#subtitle").val());
                fd.append("content", $("#content").summernote('code'));
                fd.append("button_text", $("#button_text").val());
                fd.append("button_url", $("#button_url").val());
                fd.append("image_url", $("#image_url").val());
                fd.append("sort_order", $("#sort_order").val());
                fd.append("status", $("#status").is(':checked') ? 1 : 0);
                var img = document.getElementById('image');
                if (img.files && img.files[0]) fd.append("image", img.files[0]);
                if (isUpdate) fd.append("codeid", $("#codeid").val());
                return fd;
            }

            function submitForm(isUpdate) {
                $.ajax({
                    url: isUpdate ? upurl : url,
                    method: "POST",
                    contentType: false,
                    processData: false,
                    data: buildFormData(isUpdate),
                    success: function(d) {
                        showSuccess(d.message);
                        $("#addThisFormContainer").slideUp(300);
                        setTimeout(() => { $("#newBtn").show(200); }, 300);
                        reloadTable('#siteContentTable');
                        clearform();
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
            }

            $("#addBtn").click(function() {
                if ($(this).val() == 'Create') submitForm(false);
                if ($(this).val() == 'Update') submitForm(true);
            });

            $("#contentContainer").on('click', '.editBtn', function() {
                $("#cardTitle").text('Update this data');
                var codeid = $(this).attr('rid');
                $.get(url + '/' + codeid + '/edit', {}, function(d) { populateForm(d); });
            });

            function populateForm(data) {
                $("#key").val(data.key);
                $("#label").val(data.label);
                $("#title").val(data.title);
                $("#subtitle").val(data.subtitle);
                $("#content").summernote('code', data.content || '');
                $("#button_text").val(data.button_text);
                $("#button_url").val(data.button_url);
                $("#sort_order").val(data.sort_order);
                $("#status").prop('checked', data.status == 1);
                $("#codeid").val(data.id);
                $("#addBtn").val('Update').html('Update');
                $("#addThisFormContainer").show(300);
                $("#newBtn").hide(100);

                var preview = document.getElementById('preview-image');
                if (data.image) {
                    preview.src = data.image.indexOf('http') === 0 ? data.image : "{{ url('/') }}" + data.image;
                    preview.style.display = 'block';
                    $("#image_url").val(data.image.indexOf('http') === 0 ? data.image : '');
                } else {
                    preview.src = "#"; preview.style.display = 'none'; $("#image_url").val('');
                }
            }

            function clearform() {
                $('#createThisForm')[0].reset();
                $("#content").summernote('code', '');
                $("#addBtn").val('Create').html('Create');
                $('#preview-image').attr('src', '#').hide();
                $("#cardTitle").text('Add New Content Block');
            }
        });
    </script>
@endsection
