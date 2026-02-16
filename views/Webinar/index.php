<h2>Webinars</h2>
<a href="/webinar/create" class="btn btn-primary mb-3">Create Webinar</a>

<table class="table table-striped">
    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Start Time</th>
        <th>End Time</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php if(isset($webinars) && count($webinars) > 0):
       foreach ($webinars as $w):
    ?>
        <tr>
            <td><?= $w->id ?></td>
            <td><?= $w->name ?></td>
            <td><?= $w->description ?></td>
            <td><?= $w->start_time ?></td>
            <td><?= $w->end_time ?></td>
            <td>
                <a href="/webinar/update/<?= $w->id ?>" class="btn btn-sm btn-warning">
                    Edit
                </a>

                <button
                        class="btn btn-sm btn-danger btn-cancel"
                        data-id="<?= $w->id ?>">
                    Cancel
                </button>
            </td>
        </tr>
    <?php
        endforeach;
        endif;
    ?>
    </tbody>
</table>

<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Cancel Webinar</h5>
            </div>

            <div class="modal-body">
                Are you sure you want to cancel this webinar?
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    No
                </button>
                <button type="button" class="btn btn-danger" id="confirmDelete">
                    Yes
                </button>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    let deleteId = null;

    $(document).on('click', '.btn-cancel', function() {
        deleteId = $(this).data('id');
        $('#confirmModal').modal('show');
    });

    $('#confirmDelete').on('click', function() {

        if (!deleteId) return;

        $(this).prop('disabled', true).text('Deleting...');

        $.ajax({
            url: '/webinar/delete/' + deleteId,
            type: 'POST',
            data: {
                _token: "<?= $_SESSION['csrf_token'] ?>"
            },
            success: function() {

                $('#confirmModal').modal('hide');

                // alert('Webinar cancelled successfully');

                location.reload();
            },
            error: function() {
                alert('Delete failed');
            }
        });
    });
</script>

