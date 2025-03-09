<div>
    @if (session()->has('status_message'))
        <div class="alert alert-success">
            {{ session('status_message') }}
        </div>
    @endif
    <strong>حالة الزيارة:</strong>
    <span class="badge {{ $status == 1 ? 'bg-success' : 'bg-warning' }}" style="cursor: pointer;"
        wire:click="changeStatus">
        {{ $status == 1 ? 'مكتمل' : 'قيد الإصلاح' }}
    </span>

</div>
