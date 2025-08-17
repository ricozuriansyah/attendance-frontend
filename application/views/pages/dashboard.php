<div class="container-fluid">
  <div class="row">
    <div class="col-12 mb-3">
      <h4 class="mb-0">Attendance Dashboard</h4>
      <small class="text-muted">Ringkasan cepat per hari ini</small>
    </div>

    <!-- Small boxes -->
    <div class="col-lg-3 col-6">
      <div class="small-box bg-info">
        <div class="inner">
          <h3 id="boxDepartments">0</h3>
          <p>Departments</p>
        </div>
        <div class="icon"><i class="fas fa-sitemap"></i></div>
        <a href="<?= site_url('departments') ?>" class="small-box-footer">Kelola <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box bg-success">
        <div class="inner">
          <h3 id="boxEmployees">0</h3>
          <p>Employees</p>
        </div>
        <div class="icon"><i class="fas fa-users"></i></div>
        <a href="<?= site_url('employees') ?>" class="small-box-footer">Kelola <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box bg-warning">
        <div class="inner">
          <h3 id="boxClockedIn">0</h3>
          <p>Clocked In (hari ini)</p>
        </div>
        <div class="icon"><i class="fas fa-sign-in-alt"></i></div>
        <a href="<?= site_url('attendance') ?>" class="small-box-footer">Absensi <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box bg-danger">
        <div class="inner">
          <h3 id="boxOpen">0</h3>
          <p>Open (belum Clock Out)</p>
        </div>
        <div class="icon"><i class="fas fa-hourglass-half"></i></div>
        <a href="<?= site_url('logs') ?>" class="small-box-footer">Lihat Logs <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
  </div>

  <!-- Tabel singkat keterlambatan hari ini -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Keterlambatan Hari Ini</h3>
    </div>
    <div class="card-body">
      <table class="table table-bordered" id="tblLateToday">
        <thead><tr>
          <th>Employee ID</th><th>Nama</th><th>Departement</th>
          <th>Clock In</th><th>Status In</th><th>Status Out</th>
        </tr></thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<script>
const API = API_BASE + 'api/';
const today = new Date().toISOString().slice(0,10);

function loadCounts() {
  $.getJSON(API+'departments', res => $('#boxDepartments').text(res.data.length));
  $.getJSON(API+'employees',   res => $('#boxEmployees').text(res.data.length));

  $.getJSON(API+'attendances/logs?date='+today, res => {
    const rows = res.data || [];
    $('#boxClockedIn').text(rows.length);
    const open = rows.filter(r => r.status_out === 'Open').length;
    $('#boxOpen').text(open);

    // isi tabel keterlambatan
    const tb = $('#tblLateToday tbody').empty();
    rows.filter(r => r.status_in === 'Late').forEach(r => {
      tb.append(`<tr>
        <td>${r.employee_id}</td>
        <td>${r.name}</td>
        <td>${r.departement_name}</td>
        <td>${r.clock_in||''}</td>
        <td><span class="badge badge-danger">${r.status_in}</span></td>
        <td><span class="badge ${
          r.status_out==='Open'?'badge-secondary':
          r.status_out==='Early'?'badge-warning':'badge-success'
        }">${r.status_out}</span></td>
      </tr>`);
    });

    if ($.fn.DataTable.isDataTable('#tblLateToday')) {
      $('#tblLateToday').DataTable().destroy();
    }
    $('#tblLateToday').DataTable({order:[[3,'desc']]});
  });
}

$(function(){ loadCounts(); });
</script>
