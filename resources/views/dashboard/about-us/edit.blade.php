@foreach ($aboutUs as $item)
    <div class="modal fade" id="editAboutUsModal{{ $item->id }}" tabindex="-1" aria-labelledby="editAboutUsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAboutUsModalLabel">تعديل معلومات عن اعرف عنا</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('about-us.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">العنوان</label>
                            <input type="text" name="title" class="form-control" value="{{ $item->title }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">الوصف</label>
                            <textarea name="description" class="form-control" rows="4">{{ $item->description }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-warning">تعديل</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
