@extends('layouts.landing.app')
@section('home','active')

@section('content')

    <!-- Hero Section -->
    <section class="contact-us-contact-hero">
        <div class="contact-us-hero-background">
            <!-- Background image from URL -->
            <img src="{{ dynamicAsset('public/landing/images/mahabharat.jpg') }}" alt="Background">
        </div>
        <div class="contact-us-hero-overlay"></div>
        <div class="contact-us-hero-content">
            <h1>गीताप्रेसको सम्पर्क र ठेगाना</h1>
        </div>
    </section>
    
    <div class="container my-5">
        <div class="row">
            <!-- Form Section -->
            <div class="col-lg-6">
                <div class="contact-section">
                    <h2 class="form-title">सम्पर्कमा आउनुहोस्:</h2>
                    <p class="form-description">यदि तपाईंको कुनै सुझाव वा प्रतिक्रिया छ भने, कृपया यहाँबाट हामीलाई सम्पर्क गर्नुहोस्:</p>
                    <form method="post" action="{{ route('frontend.contact.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">नाम:</label>
                            <input type="text" class="form-control" name="name" placeholder="तपाईंको नाम">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">ई-मेल:</label>
                            <input type="email" class="form-control" name="email" placeholder="तपाईंको ई-मेल">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">सन्देश:</label>
                            <textarea class="form-control" name="message" rows="4" placeholder="तपाईंको सन्देश"></textarea>
                        </div>
                        <button type="submit" class="btn submit-btn w-50">पेश गर्नुहोस्</button>
                    </form>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="col-lg-6 mx-auto mt-4">
                <h2 class="form-title">हामीसँग सम्पर्कमा रहनुहोस्:</h2>
                <ul class="list-unstyled social-links">
                    <li>
                        <a href="https://facebook.com/gitapressnepal" target="_blank">
                            <span class="check-icon">✔️</span> Facebook मा हामीलाई फलो गर्नुहोस्:
                            <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook" width="24">
                            facebook.com/gitapressnepal
                        </a>
                    </li>
                    <li>
                        <a href="https://youtube.com/@gitapress1923" target="_blank">
                            <span class="check-icon">✔️</span> हाम्रो च्यानलमा भिडियोहरू हेर्नुहोस्:
                            <img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" alt="YouTube" width="24">
                            youtube.com/@gitapress1923
                        </a>
                    </li>
                    <li>
                        <a href="https://instagram.com/gitapressnepal" target="_blank">
                            <span class="check-icon">✔️</span> Instagram मा हामीलाई फलो गर्नुहोस्:
                            <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram" width="24">
                            instagram.com/gitapressnepal
                        </a>
                    </li>
                </ul>
                <div class="store-image">
                    <img src="{{ dynamicAsset('public/landing/images/store.jpeg') }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Cards -->
    <section class="contact-us-contact-cards">
        <div class="container">
            <div class="row g-4">
                
                <div class="col-md-4">
                    <div class="contact-us-contact-card fade-in delay-1">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h3>फोन गर्नुहोस</h3>
                        <p>+977-9861493826</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="contact-us-contact-card fade-in delay-2">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3>इमेल गर्नुहोस</h3>
                        <p>gitapress.nepal@gmail.com</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="contact-us-contact-card fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3>हाम्रो ठेगाना</h3>
                        <p>Pashupatinath Marg, Kathmandu 44600</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="divider-with-text my-4">
        <span>
            गीताप्रेस नेपालको ठेगाना
        </span>
    </div>

    <div class="container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3564.5430027340435!2d85.34512707539216!3d27.706566525526092!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb192b77709c5f%3A0x35fafd9794d7852f!2sGita%20Press%20Pustak%20Bikiri%20Kendra!5e1!3m2!1sen!2snp!4v1748599272644!5m2!1sen!2snp" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <div class="divider-with-text my-4">
        <span>
            गीताप्रेस नेपालका वितरकहरू
        </span>
    </div>

    <div class="container">
        <p style="text-align:center;">नेपालका सबै प्रदेशहरूमा चाँडै आउँदैछ ...</p>
    </div>

@endsection