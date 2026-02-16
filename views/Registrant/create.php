<h2>Register</h2>

<div id="message"></div>

<form id="registrantForm" method="POST" class="needs-validation" novalidate>

    <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?>">
    <div class="mb-3">
        <label>Webinar</label>

        <select name="webinar_id" class="form-control" required>
            <option value="">Select Webinar</option>

            <?php foreach ($webinars as $webinar): ?>
                <option value="<?= $webinar->id ?>">
                    <?= htmlspecialchars($webinar->id) ?>
                    <?= htmlspecialchars($webinar->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="invalid-feedback" id="error-webinar_id"></div>

    </div>
    <div class="mb-3">
        <label>First Name</label>
        <input name="first_name" class="form-control" placeholder="First Name" required>
        <div class="invalid-feedback" id="error-first_name"></div>

    </div>

    <div class="mb-3">
        <label>Last Name</label>
        <input name="last_name" class="form-control" placeholder="Last Name" required>
        <div class="invalid-feedback" id="error-last_name"></div>

    </div>

    <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" placeholder="Email" required>
        <div class="invalid-feedback" id="error-email"></div>

    </div>

    <button id="submiBtn" class="btn btn-primary">Register</button>

</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {

        $('#registrantForm').on('submit', function(e) {
            e.preventDefault();

            // clear previous messages/errors
            $('#message').html('');
            $('.invalid-feedback').html('');
            $('input, textarea, select').removeClass('is-invalid');


            let hasError = false;


            if (hasError){
                // $('#submitBtn').prop('enabled', true);
                return ;
            }

            // disable button
            $('#submitBtn').prop('disabled', true).text('Registering...');

            $('#registrantForm').find('[required]').each(function() {

                if (!$(this).val()) {
                    $(this).addClass('is-invalid');
                    $('#error-' + $(this).attr('name')).html('This field is required');
                    hasError = true;
                }

            });

            if (hasError) return;

            $.ajax({
                url: '/registrant/create',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#message').html('<div class="alert alert-success">Registrant created! Redirecting...</div>');

                        // // optionally show GoToWebinar link
                        // if (response.webinar_url) {
                        //     $('#message').append('<p>Join URL: <a href="'+response.webinar_url+'" target="_blank">'+response.webinar_url+'</a></p>');
                        // }

                        setTimeout(function() {
                            window.location.href = '/registrant';
                        }, 1500);
                    } else {
                        $('#message').html('<div class="alert alert-danger">Please fix the errors below.</div>');
                        $.each(response.errors, function(field, msgs) {
                            $('#' + field).addClass('is-invalid');
                            $('#error-' + field).html(
                                Array.isArray(msgs) ? msgs.join(', ') : msgs
                            );
                        });
                        $('#submitBtn').prop('disabled', false).text('Register');
                    }
                },
                error: function(xhr) {
                    $('#message').html('<div class="alert alert-danger">Something went wrong.</div>');
                    $('#submitBtn').prop('disabled', false).text('Create');
                }
            });
        });

    });
</script>