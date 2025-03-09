<!-- مودال تنبيه بعدم إمكانية الحذف -->
<div aria-hidden="true" aria-labelledby="alertModalLabel" class="modal fade" id="alertModal{{ $car->id }}"
    tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="alertModalLabel">تنبيه</h5>
                <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
            </div>
            <div class="modal-body">
                لا يمكن حذف هذه السيارة، يوجد زيارات مسجلة مرتبطة بها.
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">حسناً</button>
            </div>
        </div>
    </div>
</div>
