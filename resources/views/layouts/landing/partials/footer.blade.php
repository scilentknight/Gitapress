    <!-- Footer Section -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <!-- Left Section -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-logo-container">
                        <img src="{{ dynamicAsset('public/landing/images/logo.jpeg') }}" alt="Gitapress Nepal Logo" class="footer-logo">
                        <div class="footer-text">
                            <p><b>{{ translate('messages.nav_about_dropdown_first') }}</b><br>{{ translate('messages.logo_date') }}</p>
                        </div>
                    </div>
                    <style>

                    </style>
                    <a href="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3564.5430027340435!2d85.34512707539216!3d27.706566525526092!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb192b77709c5f%3A0x35fafd9794d7852f!2sGita%20Press%20Pustak%20Bikiri%20Kendra!5e1!3m2!1sen!2snp!4v1748599272644!5m2!1sen!2snp" target="_new" style="text-decoration:none; color:white;">
                        <div class="address-container">
                            <span class="map-icon"><i class="fas fa-map-marker-alt me-2"></i></span>
                            <span class="address-text">
                                {{ translate('messages.address') }}
                            </span>
                        </div>
                    </a>

                    <p style="font-size:13px;"><i class="fas fa-envelope me-2"></i> {{ translate('messages.email') }}</p>
                    <p style="font-size:13px;"><i class="fas fa-phone me-2"></i> {{ translate('messages.contact') }}</p>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4 border-start border-light ps-4">
                    <h5 class="footer-title">{{ translate('messages.quick_links') }}</h5>
                    <ul>
                        <li><a href="{{ route('frontend.index') }}">→ {{ translate('messages.nav_home') }}</a></li>
                        <li><a href="{{ route('frontend.about-us') }}">→ {{ translate('messages.nav_about_us') }}</a></li>
                        <li><a href="{{ route('frontend.gallery') }}">→ {{ translate('messages.nav_gallery') }}</a></li>
                        <li><a href="{{ route('frontend.books-list') }}">→ {{ translate('messages.nav_books_list') }}</a></li>
                        <li><a href="{{ route('frontend.contact-us') }}">→ {{ translate('messages.nav_contact_us') }}</a></li>
                    </ul>
                </div>

                <!-- Information Links -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">{{ translate('messages.our_Distributors') }}</h5>
                    <ul>
                        <li><a href="#">→ {{ translate('messages.coming_Soon') }}</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">{{ translate('messages.legal_Information') }}</h5>
                    <ul>
                        <li><a href="#">→ {{ translate('messages.terms_&_Conditions') }}</a></li>
                        <li><a href="{{ route('frontend.privacy-policy') }}">→ {{ translate('messages.privacy_Policy') }}</a></li>
                    </ul>
                </div>

                <!-- Social Links -->
                <div class="col-lg-3 col-md-6 mb-4 border-start border-light ps-4">
                    <h5 class="footer-title">{{ translate('messages.download_mobile_app_from_here') }}</h5>
                    <div class="app-badges">
                        <a href="#" class="app-badge">
                            <img src="{{ dynamicAsset('public/landing/images/ios.png') }}" alt="App Store">
                        </a>
                        <a href="#" class="app-badge">
                            <img src="{{ dynamicAsset('public/landing/images/google.png') }}" alt="Google Play">
                        </a>
                    </div>

                    <h5 class="footer-title mt-5">{{ translate('messages.connect_with_us') }}</h5>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-viber"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fas fa-envelope"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p style="margin:auto;">{{ translate('messages.copyright') }} &nbsp;&nbsp; Powered by <a href="https://globaltechnepal.com" target="_new" style="text-decoration:none;">Global Tech Nepal Pvt. Ltd.</a></p>
        </div>
    </footer>

    </body>

    </html>