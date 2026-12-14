$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function showSuccess(msg) {
    $('#flash-msg').html('<div class="alert alert-success alert-dismissible">' + msg +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
    setTimeout(function () {
        $('#flash-msg .alert').fadeOut(400, function () {
            $(this).remove();
        });
    }, 3500);
}

function showError(msg) {
    $('#flash-msg').html('<div class="alert alert-danger alert-dismissible">' + msg +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
    setTimeout(function () {
        $('#flash-msg .alert').fadeOut(400, function () {
            $(this).remove();
        });
    }, 4000);
}

// Shared AJAX handler for .pili-form (newsletter, contact) — same pattern as friesnbuns .fnb-form
$(document).on('submit', '.pili-form, .fnb-form', function (e) {
    e.preventDefault();

    var form = $(this);
    var btn = form.find('button[type="submit"]');
    var original = btn.html();
    btn.prop('disabled', true).html('Sending...');

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function (res) {
            showSuccess(res.message || 'Done!');
            form.trigger('reset');
        },
        error: function (xhr) {
            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                var first = Object.values(xhr.responseJSON.errors)[0][0];
                showError(first);
            } else {
                showError((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong. Please try again.');
            }
        },
        complete: function () {
            btn.prop('disabled', false).html(original);
        }
    });
});