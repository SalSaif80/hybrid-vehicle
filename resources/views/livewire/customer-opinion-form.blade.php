<div>
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}

    <!-- Success Message -->
    @if($showSuccessMessage)
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" id="successAlert">
            <i class="fa fa-check-circle me-2"></i>
            <strong>تم الإرسال بنجاح!</strong> شكراً لك على تقييمك. سيتم مراجعته من قبل الإدارة.
            <button type="button" class="btn-close" wire:click="hideMessages" aria-label="Close"></button>
        </div>
    @endif

    <!-- Error Message -->
    @if($showErrorMessage)
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-exclamation-triangle me-2"></i>
            <strong>خطأ!</strong> {{ $errorMessage }}
            <button type="button" class="btn-close" wire:click="hideMessages" aria-label="Close"></button>
        </div>
    @endif

    <!-- Validation Summary -->
    @if($showValidationSummary)
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>
            <strong>تنبيه!</strong> يرجى تصحيح الأخطاء التالية:
            <ul class="mt-2 mb-0">
                @foreach($validationSummaryMessage as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" wire:click="hideMessages" aria-label="Close"></button>
        </div>
    @endif

    <form wire:submit.prevent="submitForm">
        <div class="row g-3">
            <!-- Username Field -->
            <div class="col-12">
                <input type="text"
                       wire:model.blur="username"
                       class="form-control border-0 @error('username') is-invalid @enderror"
                       placeholder="الاسم"
                       style="height: 55px;">
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Job Field -->
            <div class="col-12">
                <input type="text"
                       wire:model.blur="job"
                       class="form-control border-0 @error('job') is-invalid @enderror"
                       placeholder="وظيفتك"
                       style="height: 55px;">
                @error('job')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Experience Field -->
            <div class="col-12">
                <textarea wire:model.blur="experience"
                          class="form-control border-0 @error('experience') is-invalid @enderror"
                          placeholder="تجربتك معنا"
                          rows="4"></textarea>
                @error('experience')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Rating Field -->
            <div class="col-12">
                <label for="rating" class="form-label text-white">التقييم:</label>
                <div class="star-rating">
                    <label for="rate-1" style="--i:1">
                        <i class="fa-solid fa-star"></i>
                    </label>
                    <input type="radio" wire:model="rating" id="rate-1" value="1">

                    <label for="rate-2" style="--i:2">
                        <i class="fa-solid fa-star"></i>
                    </label>
                    <input type="radio" wire:model="rating" id="rate-2" value="2">

                    <label for="rate-3" style="--i:3">
                        <i class="fa-solid fa-star"></i>
                    </label>
                    <input type="radio" wire:model="rating" id="rate-3" value="3">

                    <label for="rate-4" style="--i:4">
                        <i class="fa-solid fa-star"></i>
                    </label>
                    <input type="radio" wire:model="rating" id="rate-4" value="4">

                    <label for="rate-5" style="--i:5">
                        <i class="fa-solid fa-star"></i>
                    </label>
                    <input type="radio" wire:model="rating" id="rate-5" value="5">
                </div>
                @error('rating')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

                        <!-- Submit Button -->
            <div class="col-12">
                <button class="btn btn-secondary w-100 py-3"
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="submitForm">
                    <span wire:loading.remove wire:target="submitForm">إرسال التقييم</span>
                    <span wire:loading wire:target="submitForm">
                        <i class="fa fa-spinner fa-spin me-2"></i>
                        جاري الإرسال...
                    </span>
                </button>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('auto-hide-success', () => {
                setTimeout(() => {
                    @this.hideMessages();
                }, 5000);
            });
        });

        // Auto-hide error messages after 8 seconds
        document.addEventListener('livewire:update', () => {
            const errorAlert = document.querySelector('.alert-danger');
            if (errorAlert) {
                setTimeout(() => {
                    @this.hideMessages();
                }, 8000);
            }
        });
    </script>
</div>
