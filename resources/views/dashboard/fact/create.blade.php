<!-- Create Fact Modal -->
<div class="modal fade" id="createFactModal" tabindex="-1" aria-labelledby="createFactModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createFactModalLabel">إضافة احصائية</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('facts.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">العنوان</label>
                        <input type="text" class="form-control" name="title" id="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="count" class="form-label">العدد</label>
                        <input type="number" class="form-control" name="count" id="count" required>
                    </div>
                    <div class="mb-3">
                        <label for="icon" class="form-label"><a href="https://fontawesome.com/v5/search?ic=free">Icon (FontAwesome)</a></label>
                        <input type="text" class="form-control" name="icon" id="icon" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>
