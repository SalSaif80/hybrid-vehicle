<!-- Modal -->
<div class="modal fade" id="addMediaModal" tabindex="-1" aria-labelledby="addMediaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header ">
                <h5 class="modal-title" id="addMediaModalLabel">إضافة وسائط</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="fileInput" class="form-label">اختر الملفات</label>
                        <input class="form-control" type="file" name="files[]" id="fileInput" multiple required>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-upload"></i> رفع الملفات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
