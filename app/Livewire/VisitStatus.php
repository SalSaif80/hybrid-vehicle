<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CarVisit;

class VisitStatus extends Component
{
    public $visitId;
    public $status;

    public function mount($visitId, $status)
    {
        $this->visitId = $visitId;
        $this->status = $status;
    }

    public function changeStatus()
    {
        $visit = CarVisit::find($this->visitId);

        if ($visit) {
            $visit->status = $this->status == 1 ? 0 : 1;
            $visit->save();

            // تحديث الحالة الحالية للكمبوننت
            $this->status = $visit->status;

            // إرسال الحدث مع الحالة الجديدة (في Livewire v3 نستخدم dispatch())
            $this->dispatch('visitStatusUpdated', visitId: $visit->id, newStatus: $visit->status);

            // عرض رسالة نجاح
            session()->flash('status_message', 'تم تغيير الحالة بنجاح!');
        }
    }

    public function render()
    {
        return view('livewire.visit-status');
    }
}