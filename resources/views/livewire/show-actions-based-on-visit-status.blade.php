<div>
    @if ($showHideActions)
        <a class="btn btn-warning btn-sm w-100 mt-4" href="{{ route('visits.edit', $visitId) }}">تعديل</a>

        <button class="btn btn-danger btn-sm w-100 mt-4" data-target="#deleteModal-{{ $visitId }}-Label"
            data-toggle="modal" type="button">
            حذف الزيارة
        </button>
    @else
        <a class="btn btn-primary btn-sm w-100 mt-4" href="{{ route('visit.print', $visitId) }}" target="_blank">
            طباعة التقرير
        </a>
    @endif
</div>
