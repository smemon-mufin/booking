<div class="row">
  <div class="col-md-10 mx-auto">
    <div class="d-flex justify-content-between mb-3">
      <h4>Events</h4>
      <a href="<?= base_url('admin/create_event'); ?>" class="btn btn-sm btn-success">Create Event</a>
    </div>

    <table class="table table-bordered">
      <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Total Tickets</th><th>Available</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach($events as $ev): ?>
          <tr>
            <td><?= $ev->id; ?></td>
            <td><?= htmlspecialchars($ev->event_name); ?></td>
            <td><?= $ev->price; ?></td>
            <td><?= $ev->total_tickets; ?></td>
            <td><?= $this->Event_model->get_available_tickets($ev->id); ?></td>
            <td>
              <a href="<?= base_url('admin/delete_event/'.$ev->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
