<h2>Registrants</h2>
<a href="/registrant/create" class="btn btn-primary mb-3">Add Registrant</a>

<table class="table table-striped">
    <thead>
    <tr>
        <th>ID</th>
        <th>Webinar ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Join Url</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php if(isset($registrants) && count($registrants) > 0):
       foreach ($registrants as $r):
    ?>
        <tr>
            <td><?= $r->id ?></td>
            <td><?= $r->webinar_id ?></td>
            <td><?= $r->first_name ?></td>
            <td><?= $r->last_name ?></td>
            <td><?= $r->email ?></td>
            <td><?= $r->join_url ?? 'N/A' ?></td>
            <td>
                <button
                        class="btn btn-sm btn-danger btn-cancel"
                        data-id="<?= $r->id ?>">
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
                <h5 class="modal-title">Remove Registrant</h5>
            </div>

            <div class="modal-body">
                Are you sure you want to remove this registrant?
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
            url: '/registrant/delete/' + deleteId,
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

