<?php

namespace App\Livewire;

use App\Models\Service;
use App\Models\Group;
use App\Models\GroupService;
use App\Models\GeneralSetting;

use Livewire\Component;

class CreateGroupServices extends Component
{
    public $is_index_page = true;
    public $is_edit_page = false; // Tracks if we're editing
    public $services = []; // Holds the list of services
    public $groups = [];
    public $selected_service_ids = []; // To hold selected service IDs
    public $selected_service; // Holds the selected service object
    public $total_before_discount = 0;
    public $discount_value = 0;
    public $total_after_discount = 0;
    public $tax_rate = 0;
    public $total_with_tax = 0;
    public $name;
    public $description;
    public $group_id; // To store the ID of the group being edited
    public $is_active = true;
    public $disabled_groups = [];

    public $delete_group_id;

    public function mount()
    {
        $this->tax_rate = GeneralSetting::first()->tax;
        $this->services = Service::all();
        // $this->groups = Group::with('services')->where('is_active', 1)->get(); // Assuming 'services' is the correct relationship name
        $this->fetchGroups();
    }

    public function fetchGroups()
    {
        $this->groups = Group::with('services')->where('is_active', 1)->get(); // المجموعات المفعلة
        $this->disabled_groups = Group::with('services')->where('is_active', 0)->get(); // المجموعات المعطلة
    }

    public function updatedSelectedServiceIds()
    {
        $this->calculateTotals();
    }

    public function updatedDiscountValue()
    {
        $this->calculateTotals();
    }

    public function updatedTaxRate()
    {
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        // Calculate total before discount
        $this->total_before_discount = 0;
        foreach ($this->selected_service_ids as $service_id) {
            $service = Service::find($service_id);
            if ($service) {
                (float) ($this->total_before_discount += (float) $service->price);
            }
        }

        // Calculate total after discount
        (float) ($this->total_after_discount = (float) $this->total_before_discount - (float) $this->discount_value);

        // Calculate total with tax
        (float) ($this->total_with_tax = (float) $this->total_after_discount + (float) ((float) $this->total_after_discount * (float) $this->tax_rate) / 100);
    }

    public function selectService($service_id)
    {
        $this->selected_service = Service::find($service_id);
    }

    public function returnToIndex()
    {
        $this->fetchGroups();
        $this->is_index_page = true;
        $this->is_edit_page = false;
    }

    public function returnToCreate()
    {
        $this->is_index_page = false;
        $this->is_edit_page = false;
        $this->resetFields();
    }

    public function resetFields()
    {
        $this->selected_service_ids = [];
        $this->total_before_discount = 0;
        $this->discount_value = 0;
        $this->total_after_discount = 0;
        // $this->tax_rate = 0;
        $this->total_with_tax = 0;
        $this->name = '';
        $this->description = '';
        $this->group_id = null;
    }

    public function submit()
    {
        // التحقق من المدخلات
        $this->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'selected_service_ids' => 'nullable|array',
            'discount_value' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0',
            'is_active' => 'nullable|boolean', // تأكيد قيمة الحقل الجديد
        ]);

        // إنشاء مجموعة جديدة
        $group = Group::create([
            'name' => $this->name,
            'description' => $this->description,
            'total_befor_discount' => $this->total_before_discount,
            'discount_value' => $this->discount_value,
            'total_after_discount' => $this->total_after_discount,
            'tax_rate' => $this->tax_rate,
            'total_with_tax' => $this->total_with_tax,
            'is_active' => $this->is_active, // إضافة قيمة النشاط
        ]);

        // إرفاق الخدمات المحددة للمجموعة
        if (!empty($this->selected_service_ids)) {
            foreach ($this->selected_service_ids as $service_id) {
                GroupService::create([
                    'service_id' => $service_id,
                    'group_id' => $group->id,
                ]);
            }
        }

        // إعادة تعيين الحقول
        $this->resetFields();
        $this->returnToIndex();
        session()->flash('message', 'تم إنشاء الخدمات المتعددة بنجاح!');
    }

    public function editGroup($group_id)
    {
        $this->is_index_page = false;
        $this->is_edit_page = true;

        // Load group data
        $group = Group::with('services')->findOrFail($group_id);
        $this->group_id = $group->id;
        $this->name = $group->name;
        $this->description = $group->description;
        $this->discount_value = $group->discount_value;
        $this->tax_rate = $group->tax_rate;
        $this->total_before_discount = $group->total_befor_discount;
        $this->total_after_discount = $group->total_after_discount;
        $this->total_with_tax = $group->total_with_tax;

        // Load selected services
        $this->selected_service_ids = $group->services->pluck('id')->toArray();
    }

    // New function to handle updates
    public function update()
    {
        // Validate inputs
        $this->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'selected_service_ids' => 'nullable|array',
            'discount_value' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0',
        ]);

        // Find the group and update it
        $group = Group::findOrFail($this->group_id);
        $group->update([
            'name' => $this->name,
            'description' => $this->description,
            'total_befor_discount' => $this->total_before_discount,
            'discount_value' => $this->discount_value,
            'total_after_discount' => $this->total_after_discount,
            'tax_rate' => $this->tax_rate,
            'total_with_tax' => $this->total_with_tax,
        ]);

        // Sync selected services
        $group->services()->sync($this->selected_service_ids);

        // Reset fields and flash a success message
        $this->resetFields();
        $this->returnToIndex();
        session()->flash('message', 'تم تحديث الخدمات المتعددة بنجاح!');
    }

    public function toggleActive($groupId)
    {
        $group = Group::find($groupId);
        if ($group) {
            // تبديل حالة التفعيل
            $group->is_active = !$group->is_active;
            $group->save();

            // تحديث البيانات بعد التعديل
            $this->fetchGroups();

            session()->flash('message', 'تم تغيير حالة المجموعة بنجاح!');
        }
    }

    public function deleteGroup($groupId)
    {
        $group = Group::findOrFail($groupId);
        $group->delete();

        // Reload the group data after deletion
        $this->groups = Group::all();

        // Provide feedback to the user
        session()->flash('message', 'تم حذف المجموعة بنجاح!');
    }

    public function render()
    {
        return view('livewire.create-group-services', [
            'is_index_page' => $this->is_index_page,
            'is_edit_page' => $this->is_edit_page,
            'services' => $this->services,
            'groups' => $this->groups, // المجموعات المفعلة
            'disabled_groups' => $this->disabled_groups, // المجموعات المعطلة
        ]);
    }
}
