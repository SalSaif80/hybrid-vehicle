<!-- Info Modal -->
<div class="modal fade" id="infoModal-{{ $service->id }}" tabindex="-1" aria-labelledby="infoModalLabel-{{ $service->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="infoModalLabel-{{ $service->id }}">تنبيه</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body text-center">
                <p>لا يمكن حذف هذه الخدمة؛ لأنها مرتبطة بخدمات متعددة، أو سيارة معينة</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
