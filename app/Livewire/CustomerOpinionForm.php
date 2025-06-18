<?php

namespace App\Livewire;

use App\Models\CustomerOpinion;
use Livewire\Component;

class CustomerOpinionForm extends Component
{
    public $username = '';
    public $job = '';
    public $experience = '';
    public $rating = '';
    public $showSuccessMessage = false;
    public $showErrorMessage = false;
    public $errorMessage = '';
    public $showValidationSummary = false;
    public $validationSummaryMessage = '';

    protected $rules = [
        'username' => 'required|string|max:255|min:2',
        'job' => 'required|string|max:255|min:2',
        'experience' => 'required|string|min:10|max:1000',
        'rating' => 'required|integer|min:1|max:5',
    ];

    protected $messages = [
        'username.required' => 'يرجى تعبئة الاسم',
        'username.string' => 'الاسم يجب أن يكون نص صحيح',
        'username.min' => 'الاسم يجب أن يكون على الأقل حرفين',
        'username.max' => 'الاسم لا يجب أن يتجاوز 255 حرف',
        'job.required' => 'يرجى تعبئة الوظيفة',
        'job.string' => 'الوظيفة يجب أن تكون نص صحيح',
        'job.min' => 'الوظيفة يجب أن تكون على الأقل حرفين',
        'job.max' => 'الوظيفة لا يجب أن تتجاوز 255 حرف',
        'experience.required' => 'يرجى كتابة تجربتك معنا',
        'experience.string' => 'وصف التجربة يجب أن يكون نص صحيح',
        'experience.min' => 'يرجى كتابة تجربتك بتفصيل أكثر (على الأقل 10 أحرف)',
        'experience.max' => 'وصف التجربة طويل جداً (الحد الأقصى 1000 حرف)',
        'rating.required' => 'يرجى اختيار تقييم من النجوم',
        'rating.integer' => 'التقييم يجب أن يكون رقم صحيح',
        'rating.min' => 'يرجى اختيار تقييم من 1 إلى 5 نجوم',
        'rating.max' => 'يرجى اختيار تقييم من 1 إلى 5 نجوم',
    ];

    public function updated($propertyName)
    {
        // Only validate on blur, not on every keystroke
        if (!in_array($propertyName, ['username', 'job', 'experience', 'rating'])) {
            return;
        }

        $this->validateOnly($propertyName);
        $this->hideMessages();
    }

                public function submitForm()
    {
        $this->hideMessages();

        try {
            // Validate all fields and throw validation exception if errors exist
            $this->validate();

            CustomerOpinion::create([
                'username' => $this->username,
                'job' => $this->job,
                'experience' => $this->experience,
                'rating' => $this->rating,
                'is_enabled' => false, // Default to disabled for admin review
                'is_read' => false,
            ]);

            $this->resetForm();
            $this->showSuccessMessage = true;

            // Auto-hide success message after 5 seconds
            $this->dispatch('auto-hide-success');

                } catch (\Illuminate\Validation\ValidationException $e) {
            // Show validation summary with all error messages
            $this->showValidationSummary = true;
            $errors = [];

            foreach ($e->validator->errors()->all() as $error) {
                $errors[] = $error;
            }

            $this->validationSummaryMessage = $errors;

        } catch (\Exception $e) {
            $this->showErrorMessage = true;
            $this->errorMessage = 'حدث خطأ تقني أثناء حفظ البيانات. يرجى المحاولة مرة أخرى أو الاتصال بالدعم الفني.';

            // Log the error for debugging
            logger()->error('Customer Opinion Form Error: ' . $e->getMessage());
        }
    }

    public function resetForm()
    {
        $this->username = '';
        $this->job = '';
        $this->experience = '';
        $this->rating = '';
        $this->resetValidation();
    }

    public function hideMessages()
    {
        $this->showSuccessMessage = false;
        $this->showErrorMessage = false;
        $this->errorMessage = '';
        $this->showValidationSummary = false;
        $this->validationSummaryMessage = '';
    }

    public function render()
    {
        return view('livewire.customer-opinion-form');
    }
}
