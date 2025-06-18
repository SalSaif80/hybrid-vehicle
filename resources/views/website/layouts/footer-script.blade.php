<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Favicon -->
<link rel="shortcut icon" href="{{ asset('website/assets/img/logo-sm.jpeg') }}" type="image/x-icon">

<!-- Google Web Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">

<!-- Icon Font Stylesheet -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

<script src="{{ asset('website/assets/lib/wow/wow.min.js') }}"></script>
<script src="{{ asset('website/assets/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('website/assets/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('website/assets/lib/counterup/counterup.min.js') }}"></script>
<script src="{{ asset('website/assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('website/assets/lib/tempusdominus/js/moment.min.js') }}"></script>
<script src="{{ asset('website/assets/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
<script src="{{ asset('website/assets/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('website/assets/js/main.js') }}"></script>

<!-- jQuery (required for Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0.31/dist/fancybox.umd.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof Fancybox !== "undefined") {
            Fancybox.bind("[data-fancybox]", {});
        } else {
            console.error("Fancybox لم يتم تحميله بشكل صحيح.");
        }
    });
</script>




<script>
    function toggleMenuIcon(button) {
        button.classList.toggle('active');
    }
</script>

<script>
    $(document).ready(function() {
        // Initialize Select2 on the dropdown
        $('.service-select').select2({
            placeholder: "ابحث عن خدمة",
            allowClear: true
        });
    });
</script>

<script>
    window.addEventListener("scroll", function() {
        const myElement = document.getElementById("nav-bar-div");

        if (window.scrollY > 0) {
            // Show the element with smooth transition
            myElement.classList.add("show-element");
            myElement.classList.remove("hidden-element");
        } else {
            // Hide the element with smooth transition
            myElement.classList.add("hidden-element");
            myElement.classList.remove("show-element");
        }
    });
</script>

@livewireScripts
@yield('js')
