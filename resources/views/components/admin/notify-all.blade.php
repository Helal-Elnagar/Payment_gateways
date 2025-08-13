<div class="modal fade text-left" id="notify" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel160">{{__('admin.Send_notification')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-12">
                    <ul class="nav nav-tabs  mb-3">
                        @foreach (languages() as $lang)
                            <li class="nav-item">
                                <a class="nav-link @if($loop->first) active @endif"  data-toggle="pill" href="#first_{{$lang}}" aria-expanded="true">{{  __('admin.data') }} {{ $lang }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <form action="{{$route}}" method="POST" enctype="multipart/form-data" class="notify-form" id="notify-form-main">
                    @csrf
                    <input type="hidden" name="id" class="notify_id">
                    <input type="hidden" name="notify" class="notify" value="notify">
                    <div class="row">

                        <div class="col-12">
                        <div class="tab-content">
                        @foreach (languages() as $lang)
                        <div role="tabpanel" class="tab-pane fade @if($loop->first) show active @endif " id="first_{{$lang}}" aria-labelledby="first_{{$lang}}" aria-expanded="true">

                            <div class="col-md-12 col-6">
                                <div class="form-group">
                                    <label for="first-name-column">
                                        {{__('admin.the_title')}} {{ $lang }}
                                        @if($lang == 'ar')
                                            <span class="text-danger">*</span>
                                            <small class="text-muted">({{__('admin.required')}})</small>
                                        @else
                                            <small class="text-muted">({{__('admin.optional')}})</small>
                                        @endif
                                    </label>
                                    <div class="controls">
                                        <input type="text" name="title[{{ $lang }}]" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-12">
                                <div class="form-group">
                                    <label for="first-name-column">
                                        {{__('admin.the_message')}} {{ $lang }}
                                        @if($lang == 'ar')
                                            <span class="text-danger">*</span>
                                            <small class="text-muted">({{__('admin.required')}})</small>
                                        @else
                                            <small class="text-muted">({{__('admin.optional')}})</small>
                                        @endif
                                    </label>
                                    <div class="controls">
                                        <textarea name="body[{{ $lang }}]" class="form-control" cols="30" rows="10" ></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                        @endforeach
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="submit" form="notify-form-main" class="btn btn-primary send-notify-button" >{{__('admin.send')}}</button>
                    <button type="button" class="btn btn-primary" data-dismiss="modal">{{__('admin.cancel')}}</button>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
.validation-error {
    font-size: 0.875rem;
    margin-top: 0.25rem;
    display: block;
    color: #dc3545 !important;
    font-weight: 400;
    line-height: 1.4;
}

.border-danger {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
}

.notify-form .form-group {
    margin-bottom: 1.5rem;
}

.notify-form .controls {
    position: relative;
}

.notify-form input.border-danger,
.notify-form textarea.border-danger,
.notify-form select.border-danger {
    border-color: #dc3545 !important;
}

.notify-form .validation-error {
    margin-top: 0.5rem;
    margin-bottom: 0;
    padding-left: 0;
}
</style>

<script>
// Wait for window load to ensure all scripts including jQuery are loaded
window.addEventListener('load', function() {
    // Additional check to ensure jQuery is available
    if (typeof $ !== 'undefined') {
        initNotifyForms();
    } else {
        // Fallback: wait a bit more and try again
        setTimeout(function() {
            if (typeof $ !== 'undefined') {
                initNotifyForms();
            }
        }, 1000);
    }
});

function initNotifyForms() {
    // Handle form submission for all notify forms
    $(document).off('submit', '.notify-form').on('submit', '.notify-form', function(e){
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');

        // Clear previous validation errors
        form.find('.validation-error').remove();
        form.find('.border-danger').removeClass('border-danger');

        // Get form data
        var formData = new FormData(form[0]);
        
        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            beforeSend: function(){
                form.find('.send-notify-button').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>').attr('disabled', true);
            },
            success: function(response){
                // Clear validation errors and reset form
                form.find('.validation-error').remove();
                form.find('.border-danger').removeClass('border-danger');
                form.find('.send-notify-button').html("{{__('admin.send')}}").attr('disabled', false);

                // Show success message
                Swal.fire({
                    position: 'top-start',
                    type: 'success',
                    title: '{{__('admin.send_successfully')}}',
                    showConfirmButton: false,
                    timer: 1500,
                    confirmButtonClass: 'btn btn-primary',
                    buttonsStyling: false,
                });

                // Reset form and close modal
                form[0].reset();
                form.closest('.modal').modal('hide');
            },
            error: function(xhr){
                form.find('.send-notify-button').html("{{__('admin.send')}}").attr('disabled', false);

                // Clear previous validation errors
                form.find('.validation-error').remove();
                form.find('.border-danger').removeClass('border-danger');

                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        var errorMessage = Array.isArray(value) ? value[0] : value;

                        // Handle different field name formats for Laravel validation
                        var field = null;
                        var possibleSelectors = [
                            '[name="' + key + '"]',                                    // Direct match
                            '[name="' + key.replace(/\./g, '[') + ']"]',             // body.ar -> body[ar]
                            '[name="' + key.replace(/\[/g, '\\[').replace(/\]/g, '\\]') + '"]' // Escape brackets
                        ];

                        // Try each selector until we find the field
                        for (var i = 0; i < possibleSelectors.length; i++) {
                            field = form.find(possibleSelectors[i]);
                            if (field.length > 0) {
                                break;
                            }
                        }

                        if (field && field.length > 0) {
                            // Add red border to the input
                            field.addClass('border-danger');

                            // Find the best place to put the error message
                            var targetDiv = null;

                            // Try to find .controls div first
                            targetDiv = field.closest('.controls');

                            // If no .controls, try .form-group
                            if (targetDiv.length === 0) {
                                targetDiv = field.closest('.form-group');
                            }

                            // If no .form-group, use parent
                            if (targetDiv.length === 0) {
                                targetDiv = field.parent();
                            }

                            // Add error message directly after the input field within the controls div
                            var controlsDiv = field.closest('.controls');
                            if (controlsDiv.length > 0) {
                                controlsDiv.append(`<small class="text-danger d-block mt-1 validation-error">${errorMessage}</small>`);
                            } else {
                                field.after(`<small class="text-danger d-block mt-1 validation-error">${errorMessage}</small>`);
                            }

                        } else {
                            // If field not found, show general error at top of modal
                            form.closest('.modal-body').prepend(`<div class="alert alert-danger validation-error mt-2"><strong>${key}:</strong> ${errorMessage}</div>`);
                        }
                    });
                }
            }
        });
    });

    // Clear validation errors when user focuses on input
    $(document).on('focus', '.notify-form input, .notify-form textarea, .notify-form select', function() {
        $(this).removeClass('border-danger');
        // Remove error message that comes directly after this input
        $(this).next('.validation-error').remove();
        // Also remove any validation errors in the parent containers
        $(this).closest('.controls').find('.validation-error').remove();
        $(this).closest('.form-group').find('.validation-error').remove();
        $(this).closest('.modal-body').find('.alert.validation-error').remove();
    });
}
</script>

<div class="modal fade text-left" id="mail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel160" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary white">
                <h5 class="modal-title" id="myModalLabel160">{{__('admin.Send_email')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{$route}}" method="POST" enctype="multipart/form-data" class="notify-form" id="notify-form-email">
                    @csrf
                    <input type="hidden" name="id" class="notify_id">
                    <input type="hidden" name="notify" class="email" value="email">
                    <div class="col-md-12 col-12">
                        <div class="form-group">
                            <label for="first-name-column">{{__('admin.the_written_text_of_the_email')}}</label>
                            <div class="controls">
                                <textarea name="message" class="form-control" cols="30" rows="10"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="submit" form="notify-form-email" class="btn btn-primary send-notify-button" >{{__('admin.send')}}</button>
                    <button type="button" class="btn btn-primary" data-dismiss="modal">{{__('admin.cancel')}}</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade text-left" id="sms" tabindex="-1" role="dialog" aria-labelledby="myModalLabel160" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary white">
                <h5 class="modal-title" id="myModalLabel160">{{__('admin.send_sms')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{$route}}" method="POST" enctype="multipart/form-data" class="notify-form" id="notify-form-sms">
                    @csrf
                    <input type="hidden" name="id" class="notify_id">
                    <input type="hidden" name="notify" value="sms" class="sms">
                    <div class="col-md-12 col-12">
                        <div class="form-group">
                            <label for="first-name-column">{{__('admin.the_written_text_of_the_sms')}}</label>
                            <div class="controls">
                                <textarea name="body" class="form-control" cols="30" rows="10"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="submit" form="notify-form-sms" class="btn btn-primary send-notify-button" >{{__('admin.send')}}</button>
                    <button type="button" class="btn btn-primary" data-dismiss="modal">{{__('admin.cancel')}}</button>
                </div>
            </div>
        </div>
    </div>
</div>