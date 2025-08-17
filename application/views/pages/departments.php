<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <h3 class="card-title">Departments</h3>
      <button class="btn btn-primary" id="btnAdd"><i class="fas fa-plus"></i> Add</button>
    </div>
    <div class="card-body">
      <table class="table table-bordered" id="tblDept">
        <thead><tr><th>ID</th><th>Name</th><th>Max In</th><th>Max Out</th><th>Action</th></tr></thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalDept"><div class="modal-dialog">
  <div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Department</h5>
      <button type="button" class="close" data-dismiss="modal">&times;</button></div>
    <div class="modal-body">
      <form id="formDept">
        <input type="hidden" id="dept_id">
        <div class="form-group"><label>Name</label><input class="form-control" id="departement_name" required></div>
        <div class="form-group"><label>Max Clock In (HH:MM:SS)</label><input class="form-control" id="max_clock_in_time" value="09:00:00" required></div>
        <div class="form-group"><label>Max Clock Out (HH:MM:SS)</label><input class="form-control" id="max_clock_out_time" value="17:00:00" required></div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      <button class="btn btn-primary" id="btnSave">Save</button>
    </div>
  </div>
</div></div>

<script>
const API = API_BASE + 'api/';
const loadDepts = () => {
  $.getJSON(API+'departments', res => {
    const tb = $('#tblDept tbody').empty();
    res.data.forEach(r=>{
      tb.append(`<tr>
        <td>${r.id}</td>
        <td>${r.departement_name}</td>
        <td>${r.max_clock_in_time}</td>
        <td>${r.max_clock_out_time}</td>
        <td>
          <button class="btn btn-sm btn-warning btnEdit" data-id="${r.id}"><i class="fas fa-edit"></i></button>
          <button class="btn btn-sm btn-danger btnDel" data-id="${r.id}"><i class="fas fa-trash"></i></button>
        </td>
      </tr>`);
    });
    $('#tblDept').DataTable();
  });
};

$('#btnAdd').on('click', () => {
  $('#dept_id').val('');
  $('#formDept')[0].reset();
  $('#modalDept').modal('show');
});

$(document).on('click','.btnEdit', function(){
  const id = $(this).data('id');
  $.getJSON(API+'departments/'+id, res=>{
    const r = res.data;
    $('#dept_id').val(r.id);
    $('#departement_name').val(r.departement_name);
    $('#max_clock_in_time').val(r.max_clock_in_time);
    $('#max_clock_out_time').val(r.max_clock_out_time);
    $('#modalDept').modal('show');
  });
});

$('#btnSave').on('click', ()=>{
  const payload = {
    departement_name: $('#departement_name').val(),
    max_clock_in_time: $('#max_clock_in_time').val(),
    max_clock_out_time: $('#max_clock_out_time').val()
  };
  const id = $('#dept_id').val();
  if (id) {
    $.ajax({url:API+'departments/'+id, method:'PUT', data:JSON.stringify(payload), contentType:'application/json'})
      .done(()=>{ $('#modalDept').modal('hide'); location.reload(); })
      .fail(xhr=>alert(xhr.responseJSON?.error||'Error'));
  } else {
    $.ajax({url:API+'departments', method:'POST', data:JSON.stringify(payload), contentType:'application/json'})
      .done(()=>{ $('#modalDept').modal('hide'); location.reload(); })
      .fail(xhr=>alert(xhr.responseJSON?.error||'Error'));
  }
});

$(document).on('click','.btnDel', function(){
  if(!confirm('Delete this department?')) return;
  const id = $(this).data('id');
  $.ajax({url:API+'departments/'+id, method:'DELETE'})
    .done(()=>location.reload())
    .fail(xhr=>alert(xhr.responseJSON?.error||'Error'));
});

$(function(){ loadDepts(); });
</script>
