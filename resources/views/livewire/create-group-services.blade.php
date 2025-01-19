<div>
    
    @if ($is_index_page)
        @include('dashboard.group_service.table')
    @elseif($is_edit_page)
        @include('dashboard.group_service.edit')
    @else
        @include('dashboard.group_service.create')
    @endif
</div>
