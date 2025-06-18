<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteMediaModal-{{ $item->id }}" tabindex="-1" aria-labelledby="deleteMediaModalLabel-{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteMediaModalLabel-{{ $item->id }}">تأكيد حذف الملف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف هذا الملف؟</p>
                @if($item->title)
                    <p><strong>اسم الملف:</strong> {{ $item->title }}</p>
                @endif
                <p><strong>نوع الملف:</strong> {{ $item->type == 'image' ? 'صورة' : 'فيديو' }}</p>
                <div class="alert alert-warning">
                    <small>تحذير: لا يمكن التراجع عن هذا الإجراء</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form action="{{ route('media.destroy', $item->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف الملف</button>
                </form>
            </div>
        </div>
    </div>
</div>
