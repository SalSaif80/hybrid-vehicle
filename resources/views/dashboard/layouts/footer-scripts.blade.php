<!-- Back-to-top -->
<a href="#top" id="back-to-top"><i class="las la-angle-double-up"></i></a>
<!-- JQuery min js -->
<script src="{{ URL::asset('dashboard/assets/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap Bundle js -->
<script src="{{ URL::asset('dashboard/assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- Ionicons js -->
<script src="{{ URL::asset('dashboard/assets/plugins/ionicons/ionicons.js') }}"></script>
<!-- Moment js -->
<script src="{{ URL::asset('dashboard/assets/plugins/moment/moment.js') }}"></script>

<!-- Rating js-->
<script src="{{ URL::asset('dashboard/assets/plugins/rating/jquery.rating-stars.js') }}"></script>
<script src="{{ URL::asset('dashboard/assets/plugins/rating/jquery.barrating.js') }}"></script>

<!--Internal  Perfect-scrollbar js -->
<script src="{{ URL::asset('dashboard/assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<script src="{{ URL::asset('dashboard/assets/plugins/perfect-scrollbar/p-scroll.js') }}"></script>
<!--Internal Sparkline js -->
<script src="{{ URL::asset('dashboard/assets/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
<!-- Custom Scroll bar Js-->
<script src="{{ URL::asset('dashboard/assets/plugins/mscrollbar/jquery.mCustomScrollbar.concat.min.js') }}"></script>
<!-- right-sidebar js -->
<script src="{{ URL::asset('dashboard/assets/plugins/sidebar/sidebar.js') }}"></script>
<script src="{{ URL::asset('dashboard/assets/plugins/sidebar/sidebar-custom.js') }}"></script>
<!-- Eva-icons js -->
<script src="{{ URL::asset('dashboard/assets/js/eva-icons.min.js') }}"></script>

<script>
    var forms = document.querySelectorAll('form');

    // تخزين الرابط الأصلي للـ favicon
    var originalFavicon = document.querySelector("link[rel*='icon']").href;

    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            // التأكد من صحة الحقول المطلوبة (required)
            var allFieldsValid = true;

            // البحث عن الحقول المطلوبة في النموذج
            form.querySelectorAll('[required]').forEach(function(field) {
                if (!field.value.trim()) {
                    allFieldsValid = false; // إذا كان الحقل فارغًا، نضع valid إلى false
                }
            });

            if (allFieldsValid) {
                // إذا كانت الحقول جميعها صحيحة
                form.querySelectorAll('button').forEach(function(button) {
                    button.addEventListener('click', function(event) {
                        // تغيير الـ favicon إلى رمز تحميل
                        var loaderFavicon =
                            "https://example.com/path/to/loader-icon.ico"; // ضع هنا رابط صورة تحميل
                        document.querySelector("link[rel*='icon']").href =
                            loaderFavicon;

                        // تعطيل الزر وتغيير النص
                        event.target.disabled = true;
                        event.target.innerText = "جاري الإرسال...";
                    });
                });
            } else {
                // إذا كانت الحقول غير صحيحة، لا تعطيل الزر ولا تغيير النص
                event.preventDefault(); // منع إرسال النموذج
            }
        });
    });

    // استرجاع الـ favicon بعد إرسال النموذج أو بعد فترة معينة
    window.addEventListener("beforeunload", function() {
        document.querySelector("link[rel*='icon']").href = originalFavicon;
    });
</script>

@yield('js')
<!-- Sticky js -->
<script src="{{ URL::asset('dashboard/assets/js/sticky.js') }}"></script>
<!-- custom js -->
<script src="{{ URL::asset('dashboard/assets/js/custom.js') }}"></script><!-- Left-menu js-->
<script src="{{ URL::asset('dashboard/assets/plugins/side-menu/sidemenu.js') }}"></script>

@livewireScripts
