<div class="container-fluid">
  <div class="row">
    <div class="col-md-6">
      <div class="card card-success">
        <div class="card-header"><h3 class="card-title">Clock In</h3></div>
        <div class="card-body">
          <div class="form-group">
            <label>Employee ID</label>
            <input class="form-control" id="ci_employee_id" placeholder="EMP-001">
          </div>
          <button class="btn btn-success" id="btnClockIn"><i class="fas fa-sign-in-alt"></i> Clock In</button>
          <div class="mt-3" id="ci_result"></div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card card-warning">
        <div class="card-header"><h3 class="card-title">Clock Out</h3></div>
        <div class="card-body">
          <div class="form-group">
            <label>Employee ID</label>
            <input class="form-control" id="co_employee_id" placeholder="EMP-001">
          </div>
          <div class="form-group">
            <label>Attendance ID</label>
            <input class="form-control" id="co_attendance_id" placeholder="ATT-...">
            <small class="form-text text-muted">Tersimpan otomatis di LocalStorage saat Clock In.</small>
          </div>
          <button class="btn btn-warning" id="btnClockOut"><i class="fas fa-sign-out-alt"></i> Clock Out</button>
          <div class="mt-3" id="co_result"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const API = API_BASE + 'api/';

const saveOpenAttendance = (empid, attid) => {
  const map = JSON.parse(localStorage.getItem('open_att')||'{}');
  map[empid] = attid;
  localStorage.setItem('open_att', JSON.stringify(map));
  $('#co_attendance_id').val(attid);
}

const loadOpenAttendance = (empid) => {
  const map = JSON.parse(localStorage.getItem('open_att')||'{}');
  return map[empid] || '';
}

$('#btnClockIn').on('click', ()=>{
  const empid = $('#ci_employee_id').val().trim();
  if(!empid) return alert('Isi Employee ID');
  $.ajax({
    url: API+'attendances/clock-in',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({employee_id:empid})
  }).done(res=>{
    const data = res.data;
    $('#ci_result').html(`<div class="alert alert-success">
      Clock In OK<br>Attendance ID: <b>${data.attendance_id}</b><br>Clock In: ${data.clock_in}
    </div>`);
    saveOpenAttendance(empid, data.attendance_id);
    $('#co_employee_id').val(empid);
    $('#co_attendance_id').val(data.attendance_id);
  }).fail(xhr=>{
    $('#ci_result').html(`<div class="alert alert-danger">${xhr.responseJSON?.error||'Error'}</div>`);
  });
});

$('#co_employee_id').on('blur', function(){
  const empid = $(this).val().trim();
  if (empid) $('#co_attendance_id').val(loadOpenAttendance(empid));
});

$('#btnClockOut').on('click', ()=>{
  const empid = $('#co_employee_id').val().trim();
  const attid = $('#co_attendance_id').val().trim();
  if(!empid || !attid) return alert('Isi Employee ID & Attendance ID');
  $.ajax({
    url: API+'attendances/clock-out',
    method: 'PUT',
    contentType: 'application/json',
    data: JSON.stringify({employee_id:empid, attendance_id:attid})
  }).done(res=>{
    $('#co_result').html(`<div class="alert alert-success">Clock Out OK<br>Clock Out: ${res.data.clock_out}</div>`);
    // bersihkan open_att
    const map = JSON.parse(localStorage.getItem('open_att')||'{}'); delete map[empid];
    localStorage.setItem('open_att', JSON.stringify(map));
  }).fail(xhr=>{
    $('#co_result').html(`<div class="alert alert-danger">${xhr.responseJSON?.error||'Error'}</div>`);
  });
});
</script>
