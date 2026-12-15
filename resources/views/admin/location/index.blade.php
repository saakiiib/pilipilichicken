@extends('admin.pages.master')
@section('title', 'Locations')
@section('content')

    <div class="container-fluid" id="newBtnSection">
        <div class="row mb-3">
            <div class="col-auto">
                <button type="button" class="btn btn-primary" id="newBtn">Add New Location</button>
            </div>
        </div>
    </div>

    <div class="container-fluid" id="addThisFormContainer">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1" id="cardTitle">Add New Location</h4>
                    </div>
                    <div class="card-body">
                        <form id="createThisForm">
                            @csrf
                            <input type="hidden" id="codeid" name="codeid">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="e.g. Camden Flagship">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" id="city" name="city">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Postcode</label>
                                    <input type="text" class="form-control" id="postcode" name="postcode">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" id="address" name="address">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="phone" name="phone">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control summernote" id="description" name="description" rows="5"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Opening Hours <small class="text-muted">(one line per day: Monday: 11:00 - 22:00)</small></label>
                                    <textarea class="form-control" id="opening_hours" name="opening_hours" rows="8"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Features <small class="text-muted">(comma separated)</small></label>
                                    <input type="text" class="form-control" id="features" name="features" placeholder="Open late, Walk-ins welcome, Family friendly">
                                    <label class="form-label mt-3">Map URL <small class="text-muted">(Google Maps link if no embed)</small></label>
                                    <input type="text" class="form-control" id="map_url" name="map_url">
                                    <label class="form-label mt-3">Map Embed Code <small class="text-muted">(iframe)</small></label>
                                    <textarea class="form-control" id="map_embed" name="map_embed" rows="3"></textarea>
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
                                <div class="col-md-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" min="0" class="form-control" id="sort_order" name="sort_order" value="0">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_flagship" name="is_flagship">
                                        <label class="form-check-label" for="is_flagship">Flagship</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_halal" name="is_halal">
                                        <label class="form-check-label" for="is_halal">Halal</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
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
            <div class="card-header"><h4 class="card-title mb-0">Restaurant Locations</h4></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="locationTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr><th>Sl</th><th>Image</th><th>Name</th><th>City</th><th>Flagship</th><th>Halal</th><th>Sort</th><th>Status</th><th>Action</th></tr>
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
            $('#locationTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: "{{ route('location.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'image', name: 'image', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'city', name: 'city' },
                    { data: 'flagship', name: 'flagship', orderable: false, searchable: false },
                    { data: 'halal', name: 'halal', orderable: false, searchable: false },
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

            var url = "{{ URL::to('/admin/location') }}";
            var upurl = "{{ URL::to('/admin/location-update') }}";

            function buildFormData(isUpdate) {
                var fd = new FormData();
                fd.append("name", $("#name").val());
                fd.append("city", $("#city").val());
                fd.append("postcode", $("#postcode").val());
                fd.append("address", $("#address").val());
                fd.append("phone", $("#phone").val());
                fd.append("email", $("#email").val());
                fd.append("description", $("#description").summernote('code'));
                fd.append("opening_hours", $("#opening_hours").val());
                fd.append("features", $("#features").val());
                fd.append("map_url", $("#map_url").val());
                fd.append("map_embed", $("#map_embed").val());
                fd.append("image_url", $("#image_url").val());
                fd.append("sort_order", $("#sort_order").val());
                fd.append("is_flagship", $("#is_flagship").is(':checked') ? 1 : 0);
                fd.append("is_halal", $("#is_halal").is(':checked') ? 1 : 0);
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
                        reloadTable('#locationTable');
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
                $("#city").val(data.city);
                $("#postcode").val(data.postcode);
                $("#address").val(data.address);
                $("#phone").val(data.phone);
                $("#email").val(data.email);
                $("#description").summernote('code', data.description || '');
                $("#opening_hours").val(data.opening_hours);
                $("#features").val(data.features);
                $("#map_url").val(data.map_url);
                $("#map_embed").val(data.map_embed);
                $("#sort_order").val(data.sort_order);
                $("#is_flagship").prop('checked', data.is_flagship == 1);
                $("#is_halal").prop('checked', data.is_halal == 1);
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
                $("#description").summernote('code', '');
                $("#addBtn").val('Create').html('Create');
                $('#preview-image').attr('src', '#').hide();
                $("#cardTitle").text('Add New Location');
            }
        });
    </script>
@endsection
