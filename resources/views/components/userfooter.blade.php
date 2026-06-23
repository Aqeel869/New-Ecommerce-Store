<footer class="footer-section">
    <div class="container">
        <div class="row">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-brand">
                    <img src="{{ asset('frontend/assets/logo/white-logo.png') }}" alt="Mr Hat of Sweden" class="footer-logo mb-3">
                    <p class="mb-4 para">From timeless classics to modern trends, Mr Hat of Sweden delivers headwear you'll always be proud to wear.</p>
                    <div class="social-links">
                        <a href="#" class="social-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"></path>
                            </svg>
                        </a>
                        <a href="#" class="social-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path>
                            </svg>
                        </a>
                        <a href="#" class="social-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zm1.5-4.87h.01" stroke="white" stroke-width="2"></path>
                            </svg>
                        </a>
                        <a href="#" class="social-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 00-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0020 4.77 5.07 5.07 0 0019.91 1S18.73.65 16 2.48a13.38 13.38 0 00-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 005 4.77a5.44 5.44 0 00-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 009 18.13V22"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Links Column -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="mb-4 p-bold text-white">QUICK LINKS</h5>
                <ul class="footer-links list-unstyled">
                    <li class="mb-3 text-white"><a href="{{ route('about') }}">About</a></li>
                    <li class="mb-3 text-white"><a href="{{ route('faq') }}">FAQ</a></li>
                    <li class="mb-3 text-white"><a href="#">Our Stores</a></li>
                    <li class="mb-3 text-white"><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <!-- Help Column -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="p-bold mb-4 text-white">HELP</h5>
                <ul class="footer-links list-unstyled">
                    <li class="mb-3"><a href="#">Customer Support</a></li>
                    <li class="mb-3"><a href="#">Delivery Details</a></li>
                    <li class="mb-3"><a href="#">Terms & Conditions</a></li>
                    <li class="mb-3"><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
        </div>

        <!-- Copyright and Payment Row -->
        <div class="row align-items-center border-top">
            <div class="col-md-4 mt-3">
                <p class="copyright mb-0">MHOS © {{ date('Y') }}, All Rights Reserved</p>
            </div>
            <div class="col-md-4">
                <p class="love mb-0">Made with ❤️ By <span><a href="https://plandstudios.com/" class="text-white" target="_blank">Plan D Studios</a></span></p>
            </div>
            <div class="col-md-4">
                <div class="payment-methods">
                    <img src="https://cdn-icons-png.flaticon.com/512/196/196578.png"
     alt="Visa"
     class="payment-icon">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard" class="payment-icon">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9a/Klarna_Logo_black.svg/500px-Klarna_Logo_black.svg.png" alt="PayPal" class="payment-icon">
                </div>
            </div>
        </div>
    </div>
</footer>