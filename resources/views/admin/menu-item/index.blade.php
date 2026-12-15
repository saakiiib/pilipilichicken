@extends('admin.pages.master')
@section('title', 'Menu Items')
@section('content')

    <div class="container-fluid" id="newBtnSection">
        <div class="row mb-3">
            <div class="col-auto">
                <button type="button" class="btn btn-primary" id="newBtn">Add New Menu Item</button>
            </div>
        </div>
    </div>

    <div class="container-fluid" id="addThisFormContainer">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1" id="cardTitle">Add New Menu Item</h4>
                    </div>
                    <div class="card-body">
                        <form id="createThisForm">
                            @csrf
                            <input type="hidden" id="codeid" name="codeid">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Item Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="category_id" name="category_id">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->parent?->name ? $cat->parent->name . ' — ' : '' }}{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control summernote" id="description" name="description" rows="4"></textarea>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Price (£)</label>
                                    <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" placeholder="9.99">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Spice Level</label>
                                    <select class="form-control" id="spice_level" name="spice_level">
                                        @foreach ([0 => '0 — No heat', 1 => '1 — Mild', 2 => '2 — Medium', 3 => '3 — Hot', 4 => '4 — Extra hot', 5 => '5 — Inferno'] as $v => $l)
                                            <option value="{{ $v }}" {{ $v === 1 ? 'selected' : '' }}>{{ $l }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Badge</label>
                                    <input type="text" class="form-control" id="badge" name="badge" placeholder="Bestseller / New">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" min="0" class="form-control" id="sort_order" name="sort_order" value="0">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Allergens</label>
                                    <input type="text" class="form-control" id="allergens" name="allergens" placeholder="e.g. Gluten, Dairy, Nuts">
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
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured">
                                        <label class="form-check-label" for="is_featured">Homepage featured</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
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
            <div class="card-header"><h4 class="card-title mb-0">Menu Items <small class="text-muted">(showcase only — no online ordering)</small></h4></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="menuItemTable" class="table table-bordered table-striped">
                        <thead>
                            <tr><th>Sl</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Spice</th><th>Featured</th><th>Status</th><th>Action</th></tr>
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
            $('#menuItemTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: "{{ route('menuItem.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'image', name: 'image', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'category', name: 'category', orderable: false, searchable: false },
                    { data: 'price', name: 'price' },
                    { data: 'spice', name: 'spice', orderable: false, searchable: false },
                    { data: 'featured', name: 'featured', orderable: false, searchable: false },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            $("#addThisFormContainer").hide();
            $("#newBtn").click(function() {
                clearform();
                $("#newBtn").hide(100);
                $("#addThisFormContainer").show(300);
                $('#category_id').select2({ placeholder: "Select Category", allowClear: true, width: '100%' });
            });

            $("#FormCloseBtn").click(function() {
                $("#addThisFormContainer").hide(200);
                $("#newBtn").show(100);
                clearform();
            });

            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            var url = "{{ URL::to('/admin/menu-item') }}";
            var upurl = "{{ URL::to('/admin/menu-item-update') }}";

            function buildFormData(isUpdate) {
                var fd = new FormData();
                fd.append("name", $("#name").val());
                fd.append("category_id", $("#category_id").val() || '');
                fd.append("description", $("#description").summernote('code'));
                fd.append("price", $("#price").val());
                fd.append("spice_level", $("#spice_level").val());
                fd.append("badge", $("#badge").val());
                fd.append("allergens", $("#allergens").val());
                fd.append("image_url", $("#image_url").val());
                fd.append("sort_order", $("#sort_order").val());
                fd.append("is_featured", $("#is_featured").is(':checked') ? 1 : 0);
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
                        reloadTable('#menuItemTable');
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
                $("#name").val(data.name);
                $("#description").summernote('code', data.description || '');
                $("#price").val(data.price);
                $("#spice_level").val(data.spice_level ?? 1);
                $("#badge").val(data.badge);
                $("#allergens").val(data.allergens);
                $("#sort_order").val(data.sort_order);
                $("#is_featured").prop('checked', data.is_featured == 1);
                $("#status").prop('checked', data.status == 1);
                $('#category_id').val(data.category_id || '').trigger('change');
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
                $("#description").summernote('code', '');
                $("#addBtn").val('Create').html('Create');
                $('#preview-image').attr('src', '#').hide();
                $("#cardTitle").text('Add New Menu Item');
                $('#category_id').val(null).trigger('change');
            }
        });
    </script>
@endsection
