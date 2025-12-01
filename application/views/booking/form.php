<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body p-3">
                <h5 class="card-title text-center mb-3">Event Booking</h5>

                <div id="loader" style="display:none; text-align:center; margin-bottom:10px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <form id="bookingForm" class="row g-2">

                    <div id="alertArea" class="col-12"></div>

                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="Email" required>
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone" required>
                    </div>
                    <div class="col-md-6">
                        <select name="citizenship" class="form-select form-select-sm" required>
                            <option value="">Citizenship</option>
                            <?php foreach($countries as $c): ?>
                                <option value="<?= htmlspecialchars($c->name); ?>"><?= htmlspecialchars($c->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <select name="event_id" id="event_id" class="form-select form-select-sm" required>
                            <option value="">Select Event</option>
                            <?php foreach($events as $e): ?>
                                <option value="<?= $e->id; ?>"><?= htmlspecialchars($e->event_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6" id="event_box" style="display:none">
                        <small>Price: <span id="ev_price"></span></small><br>
                        <small>Available: <span id="ev_available"></span></small>
                    </div>

                    <div class="col-md-6">
                        <input type="date" id="booking_date" name="booking_date" class="form-control form-control-sm" required>

                    </div>
                    <div class="col-md-6">
                        <input type="time" id="booking_time" name="booking_time" class="form-control form-control-sm" required>

                    </div>

                    <div class="col-md-6">
                        <input type="number" name="tickets" class="form-control form-control-sm" min="1" max="4" placeholder="No. of Tickets" required>
                    </div>

                    <div class="col-12 text-center">
                        <button class="btn btn-primary btn-sm w-50" id="submitBtn" type="submit">Book Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
document.getElementById('event_id').addEventListener('change', function(){
    var id = this.value;
    if (!id) {
        document.getElementById('event_box').style.display = 'none';
        return;
    }
    axios.get('<?= base_url('booking/event_details/'); ?>'+id)
    .then(function(resp){
        if (resp.data.status) {
            document.getElementById('ev_price').innerText = resp.data.event.price;
            document.getElementById('ev_available').innerText = resp.data.available;
            document.getElementById('event_box').style.display = 'block';
        }
    });
});

var bookingInput = document.getElementById('booking_date');
var nextYear = new Date().getFullYear() + 1;
var minDate = new Date(nextYear, 1, 1); // Feb 1
var maxDate = new Date(nextYear, 1, 29); // Feb 29 max

bookingInput.addEventListener('focus', function() {
    bookingInput.min = minDate.toISOString().split('T')[0];
    bookingInput.max = maxDate.toISOString().split('T')[0];
});

var timeInput = document.getElementById('booking_time');
timeInput.addEventListener('focus', function(){
    timeInput.min = "10:00";
    timeInput.max = "16:00";
});


var form = document.getElementById('bookingForm');
form.addEventListener('submit', function(e){
    e.preventDefault();
    var formData = new FormData(form);
    document.getElementById('alertArea').innerHTML = '';
    
    // Show loader
    document.getElementById('loader').style.display = 'block';
    document.getElementById('submitBtn').disabled = true;

    axios.post('<?= base_url('booking/ajax_validate'); ?>', formData)
    .then(function(resp){
        if (resp.data.status) {
            axios.post('<?= base_url('booking/submit'); ?>', formData)
            .then(function(r){
                // Hide loader
                document.getElementById('loader').style.display = 'none';
                document.getElementById('submitBtn').disabled = false;

                if (r.data.status) {
                    document.getElementById('alertArea').innerHTML = '<div class="alert alert-success">'+r.data.message+'</div>';
                    
                    // Redirect to booking list after 2 seconds
                    setTimeout(function(){
                        window.location.href = '<?= base_url("booking/list"); ?>';
                    }, 2000);
                } else {
                    showErrors(r.data.errors);
                }
            }).catch(function(err){
                document.getElementById('loader').style.display = 'none';
                document.getElementById('submitBtn').disabled = false;
                document.getElementById('alertArea').innerHTML = '<div class="alert alert-danger">Submission failed</div>';
            });
        } else {
            // Hide loader
            document.getElementById('loader').style.display = 'none';
            document.getElementById('submitBtn').disabled = false;
            showErrors(resp.data.errors);
        }
    })
    .catch(function(){
        document.getElementById('loader').style.display = 'none';
        document.getElementById('submitBtn').disabled = false;
        document.getElementById('alertArea').innerHTML = '<div class="alert alert-danger">Validation failed</div>';
    });
});

function showErrors(errors) {
    var html = '<div class="alert alert-danger"><ul>';
    for (var k in errors) {
        html += '<li>'+errors[k]+'</li>';
    }
    html += '</ul></div>';
    document.getElementById('alertArea').innerHTML = html;
}
</script>
