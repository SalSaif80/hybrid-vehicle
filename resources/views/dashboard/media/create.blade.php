<!-- Modal -->
<div class="modal fade" id="addMediaModal" tabindex="-1" aria-labelledby="addMediaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMediaModalLabel">إضافة وسائط جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data" id="mediaUploadForm">
                    @csrf

                    <div class="mb-3">
                        <label for="fileInput" class="form-label">اختر الملفات (صور أو فيديوهات)</label>
                        <input class="form-control" type="file" name="files[]" id="fileInput" multiple required
                               accept="image/*,video/*">
                        <div class="form-text">
                            الأنواع المدعومة: JPG, JPEG, PNG, GIF, MP4, MOV, AVI, MKV<br>
                            الحد الأقصى للملف الواحد: {{ ini_get('upload_max_filesize') ?: '2M' }}<br>
                            الحد الأقصى لجميع الملفات: {{ ini_get('post_max_size') }}
                        </div>
                    </div>

                    <div class="mb-3" id="preview-container" style="display: none;">
                        <label class="form-label">معاينة الملفات المختارة:</label>
                        <div id="file-preview" class="row"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">
                            رفع الملفات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('fileInput').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('preview-container');
    const filePreview = document.getElementById('file-preview');
    const maxFileSize = 2 * 1024 * 1024 * 1024 ; // 2MB in bytes (matching PHP settings)
    let hasError = false;

    if (e.target.files.length > 0) {
        previewContainer.style.display = 'block';
        filePreview.innerHTML = '';

        Array.from(e.target.files).forEach((file, index) => {
            const col = document.createElement('div');
            col.className = 'col-6 col-md-4 mb-2';

            const fileName = file.name.length > 20 ? file.name.substring(0, 20) + '...' : file.name;
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            const isTooBig = file.size > maxFileSize;

            if (isTooBig) {
                hasError = true;
            }

            col.innerHTML = `
                <div class="card ${isTooBig ? 'border-danger' : ''}">
                    <div class="card-body text-center p-2">
                        <small class="d-block ${isTooBig ? 'text-danger' : ''}">${fileName}</small>
                        <small class="${isTooBig ? 'text-danger' : 'text-muted'}">${fileSize} MB</small>
                        ${isTooBig ? '<small class="text-danger d-block">كبير جداً!</small>' : ''}
                    </div>
                </div>
            `;

            filePreview.appendChild(col);
        });

        // تعطيل زر الإرسال إذا كان هناك ملفات كبيرة
        const submitButton = document.querySelector('#mediaUploadForm button[type="submit"]');
        if (hasError) {
            submitButton.disabled = true;
            submitButton.textContent = 'يوجد ملفات كبيرة جداً';
            submitButton.className = 'btn btn-danger';
        } else {
            submitButton.disabled = false;
            submitButton.textContent = 'رفع الملفات';
            submitButton.className = 'btn btn-primary';
        }
    } else {
        previewContainer.style.display = 'none';
    }
});
</script>
