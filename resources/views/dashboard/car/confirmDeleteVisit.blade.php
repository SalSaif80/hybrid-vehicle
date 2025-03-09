<!-- نافذة المودال للتأكيد -->
<div aria-hidden="true" aria-labelledby="deleteModal-{{ $visit->id }}-Label" class="modal fade"
    id="deleteModal-{{ $visit->id }}-Label" role="dialog" tabindex="-1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModal-{{ $visit->id }}-Label">
                    تأكيد الحذف</h5>
                <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                هل أنت متأكد أنك تريد حذف هذه الزيارة؟ هذا الإجراء لا يمكن التراجع عنه.
            </div>
            <div class="modal-footer">
                <!-- زر إلغاء -->
                <button class="btn btn-secondary" data-dismiss="modal" type="button">إلغاء</button>
                <!-- زر الحذف الفعلي -->
                <form action="{{ route('car_visits.destroy', $visit->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">حذف</button>
                </form>
            </div>
        </div>
    </div>
</div>
