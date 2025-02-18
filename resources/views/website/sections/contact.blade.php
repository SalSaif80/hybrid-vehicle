<div class="container-xxl py-5" id="contact">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase"> تواصل معنا </h6>
            <h1 class="mb-5">اتصل بنا لأي استفسار</h1>
        </div>
        <div class="row g-4">
            <div class="col-12">
                <div class="row gy-4">
                    <div class="col-md-4">

                    </div>
                    <div class="col-md-4">
                        @if ($settings->email)
                            <div class="bg-light d-flex flex-column justify-content-center p-4">
                                <h5 class="text-uppercase">البريد الإلكتروني</h5>
                                <p class="m-0">
                                    <i class="fa fa-envelope-open text-primary me-2"></i>
                                    <a href="mailto:{{ $settings->email }}" class="text-decoration-none text-dark">
                                        {{ $settings->email }}
                                    </a>
                                </p>
                            </div>
                        @endif


                        @if ($settings->phone_number)
                            <!-- Phone Number Section -->
                            <div class="bg-light d-flex flex-column justify-content-center p-4 mt-4">
                                <h5 class="text-uppercase">رقم الجوال</h5>
                                <p class="m-0">
                                    <i class="fa fa-phone-alt text-primary me-2"></i>
                                    <a href="tel:{{ $settings->phone_number }}" class="text-decoration-none text-dark">
                                        {{ $settings->phone_number }}
                                    </a>
                                </p>
                            </div>
                        @endif

                    </div>

                </div>

            </div>
            <div class="col-md-6 wow fadeIn" data-wow-delay="0.1s">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3480.69058889049!2d46.8051195!3d24.789218100000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f010bfbfad179%3A0xd7cbf46d8c2bcaa2!2sHybrid%20Cars%20Workshop!5e1!3m2!1sen!2ssa!4v1728078743520!5m2!1sen!2ssa"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-md-6">
                <div class="wow fadeInUp" data-wow-delay="0.2s">
                    <h1 class="mb-4">أرسل رسالتك عبر واتساب</h1>
                    <form onsubmit="sendWhatsApp(event)">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" placeholder="اسمك"
                                        required>
                                    <label for="name">اسمك</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" placeholder="الموضوع"
                                        required>
                                    <label for="subject">الموضوع</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="اترك رسالة هنا" id="message" style="height: 100px" required></textarea>
                                    <label for="message">رسالتك</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">إرسال عبر واتساب</button>
                            </div>
                        </div>
                    </form>
                </div>

                <script>
                    function sendWhatsApp(event) {
                        event.preventDefault();
                        let name = document.getElementById("name").value;
                        let subject = document.getElementById("subject").value;
                        let message = document.getElementById("message").value;
                        let phoneNumber = {{ $settings->phone_number }};

                        let whatsappMessage = `الاسم: ${name}%0Aالموضوع: ${subject}%0Aالرسالة: ${message}`;
                        let whatsappURL = `https://wa.me/${phoneNumber}?text=${whatsappMessage}`;

                        window.open(whatsappURL, "_blank");
                    }
                </script>
            </div>
        </div>
    </div>
</div>
