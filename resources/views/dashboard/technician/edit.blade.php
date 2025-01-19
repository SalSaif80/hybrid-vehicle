<!-- The Edit Modal -->
<div class="modal fade" id="editTechnicianModal-{{ $technician->id }}" tabindex="-1" aria-labelledby="editTechnicianModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="editTechnicianModalLabel">تعديل بيانات الموظف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form action="{{ route('technicians.update', $technician->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" class="form-control" name="name" value="{{ $technician->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">المنصب</label>
                        <input type="text" class="form-control" name="role" value="{{ $technician->role }}" required>
                    </div>
                    <button type="submit" class="btn btn-success">تحديث</button>
                </form>
            </div>
        </div>
    </div>
</div>
