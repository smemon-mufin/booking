<div class="container mt-4">
    <h2>All Bookings</h2>
    <table class="table table-bordered table-striped mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Citizenship</th>
                <th>Event</th>
                <th>Tickets</th>
                <th>Date</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($bookings)): ?>
                <?php $i=1; foreach($bookings as $b): ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $b->user_name; ?></td>
                        <td><?= $b->email; ?></td>
                        <td><?= $b->phone; ?></td>
                        <td><?= $b->citizenship; ?></td>
                        <td><?= $b->event_name; ?></td>
                        <td><?= $b->tickets; ?></td>
                        <td><?= $b->booking_date; ?></td>
                        <td><?= $b->booking_time; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center">No bookings found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
