<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <h3 class="card-title">Employees</h3>
      <button class="btn btn-primary" id="btnAddEmp"><i class="fas fa-plus"></i> Add</button>
    </div>
    <div class="card-body">
      <table class="table table-bordered" id="tblEmp">
        <thead><tr><th>ID</th><th>Employee ID</th><th>Name</th><th>Departement</th><th>Address</th><th>Action</th></tr></thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEmp"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Employee</h5><button class="close" data-dismiss="modal">&times;</button></div>
  <div class="modal-body">
    <form id="formEmp">
      <input type="hidden" id="emp_id">
      <div class="form-group"><label>Employee ID</label><input class="form-control" id="employee_id" required></div>
      <div class="form-group"><label>Name</label><input class="form-control" id="name" required></div>
      <div class="form-group"><label>Departement</label>
        <select class="form-control" id="departement_id"></select>
      </div>
      <div class="form-group"><label>Address</label><textarea class="form-control" id="address"></textarea></div>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
    <button class="btn btn-primary" id="btnSaveEmp">Save</button>
  </div>
</div></div></div>

<script>
const API = API_BASE + 'api/';

const loadDeptOptions = () => $.getJSON(API+'departments', res=>{
  const sel = $('#departement_id').empty();
  res.data.forEach(d => sel.append(`<option value="${d.id}">${d.departement_name}</option>`));
});

const loadEmployees = () => $.getJSON(API+'employees', res=>{
  const tb = $('#tblEmp tbody').empty();
  res.data.forEach(r=>{
    tb.append(`<tr>
      <td>${r.id}</td>
      <td>${r.employee_id}</td>
      <td>${r.name}</td>
      <td>${r.departement_name}</td>
      <td>${r.address||''}</td>
      <td>
        <button class="btn btn-sm btn-warning btnEditEmp" data-id="${r.id}" data-empid="${r.employee_id}"><i class="fas fa-edit"></i></button>
        <button class="btn btn-sm btn-danger btnDelEmp" data-id="${r.id}"><i class="fas fa-trash"></i></button>
      </td>
    </tr>`);
  });
  $('#tblEmp').DataTable();
});

$('#btnAddEmp').on('click', async ()=>{
  $('#emp_id').val('');
  $('#formEmp')[0].reset();
  await loadDeptOptions();
  $('#employee_id').prop('disabled', false);
  $('#modalEmp').modal('show');
});

$(document).on('click','.btnEditEmp', async function(){
  const id = $(this).data('id');
  const empid = $(this).data('empid');
  await loadDeptOptions();
  $.getJSON(API+'employees/'+id, res=>{
    const r = res.data;
    $('#emp_id').val(r.id);
    $('#employee_id').val(r.employee_id).prop('disabled', true);
    $('#name').val(r.name);
    $('#departement_id').val(r.departement_id);
    $('#address').val(r.address);
    $('#modalEmp').modal('show');
  });
});

$('#btnSaveEmp').on('click', ()=>{
  const id = $('#emp_id').val();
  const payload = {
    employee_id: $('#employee_id').val(),
    name: $('#name').val(),
    departement_id: $('#departement_id').val(),
    address: $('#address').val()
  };
  if (id) {
    $.ajax({url:API+'employees/'+id, method:'PUT', data:JSON.stringify(payload), contentType:'application/json'})
      .done(()=>{ $('#modalEmp').modal('hide'); location.reload(); })
      .fail(xhr=>alert(xhr.responseJSON?.error||'Error'));
  } else {
    $.ajax({url:API+'employees', method:'POST', data:JSON.stringify(payload), contentType:'application/json'})
      .done(()=>{ $('#modalEmp').modal('hide'); location.reload(); })
      .fail(xhr=>alert(xhr.responseJSON?.error||'Error'));
  }
});

$(document).on('click','.btnDelEmp', function(){
  if(!confirm('Delete employee?')) return;
  const id = $(this).data('id');
  $.ajax({url:API+'employees/'+id, method:'DELETE'})
    .done(()=>location.reload())
    .fail(xhr=>alert(xhr.responseJSON?.error||'Error'));
});

$(function(){ loadEmployees(); });
</script>
