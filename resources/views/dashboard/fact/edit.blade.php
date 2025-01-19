<!-- Edit Fact Modal -->
<div class="modal fade" id="editFactModal{{ $fact->id }}" tabindex="-1" aria-labelledby="editFactModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editFactModalLabel">تعديل الاحصائيات</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('facts.update', $fact->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">العنوان</label>
                        <input type="text" class="form-control" name="title" id="title"
                            value="{{ $fact->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="count" class="form-label">العدد</label>
                        <input type="number" class="form-control" name="count" id="count"
                            value="{{ $fact->count }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="icon" class="form-label"><a href="https://fontawesome.com/v5/search?ic=free">Icon (FontAwesome)</a></label>
                        <input type="text" class="form-control" name="icon" id="icon"
                            value="{{ $fact->icon }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">تحديث الاحصائية</button>
                </div>
            </form>
        </div>
    </div>
</div>
