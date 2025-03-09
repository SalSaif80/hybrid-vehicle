<!-- مودال التأكيد -->
<div aria-hidden="true" aria-labelledby="confirmDeleteModalLabel" class="modal fade"
    id="confirmDeleteModal{{ $car->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalLabel">تأكيد الحذف</h5>
                <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
            </div>
            <div class="modal-body">
                هل أنت متأكد أنك تريد حذف هذه السيارة؟ لا يمكن التراجع عن هذا الإجراء.
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">إلغاء</button>

                <!-- نموذج الحذف داخل المودال -->
                <form action="{{ route('cars.destroy', $car->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">حذف</button>
                </form>
            </div>
        </div>
    </div>
</div>
