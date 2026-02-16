<h2>Update Webinar</h2>

<div id="message"></div>

<form id="webinarUpdateForm" method="POST" class="needs-validation" novalidate>

    <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?>">

    <div class="mb-3">
        <label>Name</label>
        <input id="name" name="name" class="form-control" value="<?= $webinar['name'] ?>" required>
        <div class="invalid-feedback" id="error-name"></div>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea id="description" name="description" class="form-control"><?= $webinar['description'] ?></textarea>
        <div class="invalid-feedback" id="error-description"></div>
    </div>

    <div class="mb-3">
        <label>Start Time</label>
        <input type="datetime-local" id="start_time" name="start_time" class="form-control" value="<?= $webinar['start_time'] ?>" required>
        <div class="invalid-feedback" id="error-start_time"></div>
    </div>

    <div class="mb-3">
        <label>End Time</label>
        <input type="datetime-local" id="end_time" name="end_time" class="form-control" value="<?= $webinar['end_time'] ?>" required>
        <div class="invalid-feedback" id="error-end_time"></div>
    </div>

    <button type="submit" id="submitBtn" class="btn btn-warning">Update</button>
</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {

        $('#webinarUpdateForm').on('submit', function(e) {
            e.preventDefault();

            // clear previous messages/errors
            $('#message').html('');
            $('.invalid-feedback').html('');
            $('input, textarea').removeClass('is-invalid');

            // client-side datetime validation
            let start = new Date($('#start_time').val());
            let end   = new Date($('#end_time').val());
            let now   = new Date();

            let hasError = false;

            if (start < now) {
                $('#start_time').addClass('is-invalid');
                $('#error-start_time').html('Start time must be now or in the future.');
                hasError = true;
            }

            if (end <= start) {
                $('#end_time').addClass('is-invalid');
                $('#error-end_time').html('End time must be after start time.');
                hasError = true;
            }

            if (hasError){
                // $('#submitBtn').prop('enabled', true);
                return ;
            }

            // disable button
            $('#submitBtn').prop('disabled', true).text('Updating...');

            $.ajax({
                url: '/webinar/update/<?= $webinar['id'] ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#message').html('<div class="alert alert-success">Webinar created! Redirecting...</div>');


                        setTimeout(function() {
                            window.location.href = '/';
                        }, 1500);
                    } else {
                        $('#message').html('<div class="alert alert-danger">Please fix the errors below.</div>');
                        $.each(response.errors, function(field, msgs) {
                            $('#' + field).addClass('is-invalid');
                            $('#error-' + field).html(msgs.join(', '));
                        });
                        $('#submitBtn').prop('disabled', false).text('Update');
                    }
                },
                error: function(xhr) {
                    $('#message').html('<div class="alert alert-danger">Something went wrong.</div>');
                    $('#submitBtn').prop('disabled', false).text('Update');
                }
            });
        });

    });
</script>