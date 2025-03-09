<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CarVisit;

class ShowActionsBasedOnVisitStatus extends Component
{
    public $visitId;
    public $status;
    public $showHideActions = false; // تعيين قيمة افتراضية
    protected $listeners = ['visitStatusUpdated' => 'updateStatus'];

    public function mount($visitId, $status)
    {
        $this->visitId = $visitId;
        $this->status = $status;
        $this->showHideActions = $status != 1; // إذا لم يكن 1، فعرض الأزرار
    }

    public function updateStatus($visitId, $newStatus)
    {
        if ($this->visitId == $visitId) {
            $this->status = $newStatus;
            $this->showHideActions = $newStatus != 1;
        }
    }
    public function render()
    {
        return view('livewire.show-actions-based-on-visit-status');
    }
}