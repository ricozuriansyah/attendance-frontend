<div class="container-fluid">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Attendance Logs</h3></div>
    <div class="card-body">
      <div class="form-row">
        <div class="col-md-3">
          <label>Tanggal (YYYY-MM-DD)</label>
          <input class="form-control" id="f_date" placeholder="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-md-3">
          <label>From</label>
          <input class="form-control" id="f_from" placeholder="2025-08-01">
        </div>
        <div class="col-md-3">
          <label>To</label>
          <input class="form-control" id="f_to" placeholder="2025-08-31">
        </div>
        <div class="col-md-3">
          <label>Departement</label>
          <select class="form-control" id="f_dept"></select>
        </div>
      </div>
      <button class="btn btn-primary mt-2" id="btnFilter"><i class="fas fa-filter"></i> Apply</button>
      <hr>
      <table class="table table-bordered" id="tblLogs">
        <thead>
          <tr>
            <th>Date</th><th>Employee ID</th><th>Name</th><th>Department</th>
            <th>Clock In</th><th>Status In</th><th>Clock Out</th><th>Status Out</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<script>
const API = API_BASE + 'api/';

const loadDeptFilter = () => $.getJSON(API+'departments', res=>{
  const sel = $('#f_dept').empty().append('<option value="">-- ALL --</option>');
  res.data.forEach(d=> sel.append(`<option value="${d.id}">${d.departement_name}</option>`));
});

const loadLogs = () => {
  const q = [];
  const date = $('#f_date').val().trim();
  const df = $('#f_from').val().trim();
  const dt = $('#f_to').val().trim();
  const dept = $('#f_dept').val();

  if (date) q.push('date='+encodeURIComponent(date));
  if (df) q.push('date_from='+encodeURIComponent(df));
  if (dt) q.push('date_to='+encodeURIComponent(dt));
  if (dept) q.push('departement_id='+encodeURIComponent(dept));

  const url = API+'attendances/logs'+(q.length?('?'+q.join('&')):'');
  $.getJSON(url, res=>{
    const tb = $('#tblLogs tbody').empty();
    res.data.forEach(r=>{
      tb.append(`<tr>
        <td>${r.clock_in ? r.clock_in.substr(0,10) : ''}</td>
        <td>${r.employee_id}</td>
        <td>${r.name}</td>
        <td>${r.departement_name}</td>
        <td>${r.clock_in||''}</td>
        <td><span class="badge ${r.status_in==='Late'?'badge-danger':'badge-success'}">${r.status_in}</span></td>
        <td>${r.clock_out||''}</td>
        <td><span class="badge ${
            r.status_out==='Open'?'badge-secondary':
            r.status_out==='Early'?'badge-warning':'badge-success'
          }">${r.status_out}</span></td>
      </tr>`);
    });
    if ($.fn.DataTable.isDataTable('#tblLogs')) {
      $('#tblLogs').DataTable().destroy();
    }
    $('#tblLogs').DataTable({order:[[0,'desc']]});
  });
};

$('#btnFilter').on('click', loadLogs);
$(function(){ loadDeptFilter().then(loadLogs); });
</script>
