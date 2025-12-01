<div class="row">
  <div class="col-md-6 mx-auto">
    <h4>Create Event</h4>
    <?= validation_errors('<div class="alert alert-danger">','</div>'); ?>
    <form method="post">
      <div class="mb-3">
        <label>Event Name</label>
        <input type="text" name="event_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Total Tickets</label>
        <input type="number" name="total_tickets" class="form-control" required>
      </div>
      <button class="btn btn-primary">Create</button>
    </form>
  </div>
</div>
