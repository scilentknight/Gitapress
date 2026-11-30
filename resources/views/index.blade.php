@extends('layouts.landing.app')
@section('home','active')

@section('content')

<!-- Carousel/Slider -->
<div class="container geeta-carousel mb-3">
    <div id="geetaSlider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner overflow-hidden">

            @foreach ($sliders as $slider)
            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                <div class="image-container">
                    <img src="{{ $slider['image_full_url'] }}" 
                         class="d-block w-100" 
                         alt="Divine Wisdom">
                </div>
                @if ($slider->caption)
                <div class="carousel-caption d-none d-md-block">
                    <div class="caption-wrapper">
                        <p class="lead">{{ $slider->caption }}</p>
                    </div>
                </div>
                @endif
            </div>
            @endforeach

        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#geetaSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#geetaSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<!-- Marquee  -->
<div class="marquee-container">
    <div class="marquee-content">
        <div class="slider-item">
            <h4 class="slider-text">ॐ भूर्भुव स्वः ।</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">तत् सवितुर्वरेण्यं ।</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">भर्गो देवस्य धीमहि ।</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">धियो यो नः प्रचोदयात् ॥</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">त्वमेव माता च पिता त्वमेव</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">त्वमेव बन्धुश्च सखा त्वमेव। </h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">त्वमेव विद्या द्रविणं त्वमेव</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">त्वमेव सर्वं मम देव देव॥</h4>
        </div>
        <!-- Duplicate set -->
        <div class="slider-item">
            <h4 class="slider-text">ॐ भूर्भुव स्वः ।</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">तत् सवितुर्वरेण्यं ।</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">भर्गो देवस्य धीमहि ।</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">धियो यो नः प्रचोदयात् ॥</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">त्वमेव माता च पिता त्वमेव</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">त्वमेव बन्धुश्च सखा त्वमेव। </h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">त्वमेव विद्या द्रविणं त्वमेव</h4>
        </div>
        <div class="slider-item">
            <h4 class="slider-text">त्वमेव सर्वं मम देव देव॥</h4>
        </div>
    </div>
</div>

<div class="divider-with-text my-4">
    <span>
        गीताप्रेस नेपालको इतिहास
    </span>
</div>

<!-- About section first -->
<div class="mb-4"></div>
<section class="about-section container" style="color: white; position: relative; z-index: 2;">
    <div class="container py-4" style="max-width: 1400px; margin: 0 auto;">
        <div class="row align-items-center py-3 g-5">
            <div class="col-md-6 img-container d-flex justify-content-center">
                <img src="{{ dynamicAsset('public/landing/images/logo.jpeg') }}" 
                     class="img-fluid rounded-3 shadow-lg" 
                     alt="Our Mission"
                     style="border: 3px solid rgba(255,255,255,0.2);">
            </div>
            <div class="col-md-6 ps-md-4" style="padding: 0 8% 0 0;">
                <h2 class="fw-bold mb-3">गीताप्रेस नेपालको अवधारणा <br>स्थापना: बि.सं.२०७२ (ई.सं.२०१५)</h2>
                <p class="lead mb-0" style="line-height: 1.6;text-align:justify;">
                    वि.सं. २०७२ साल बैशाख १२ गते नेपालमा आएको विनाशकारी महाभूकम्पको बेला भारतको सूरत, 
                    गुजरातस्थित मानव सेवा आश्रमका उपाध्यक्ष श्री रामनारायण चाण्डकज्यूले मानवीय सेवाको प्रेरणाबाट 
                    माहेश्वरी समाज काठमाडौंका तत्कालीन निवर्तमान अध्यक्ष श्री जयकिसन सारडामार्फत २०० भूकम्प 
                    पीडित घरहरूको पुनर्निर्माणको जिम्मेवारी लिनुभएको थियो। सिन्धुपाल्चोकका गाउँहरूमा पुनर्निर्माण 
                    भ्रमणको क्रममा विभिन्न संघ–संस्थाहरूले राहत वितरणसँगै पश्चिमी धर्म प्रचार गरिरहेको दृश्यले उहाँलाई 
                    विचलित बनायो। यहींबाट नेपालको मौलिक वैदिक सनातन धर्मको संरक्षण, प्रवर्द्धन र प्रचारप्रसारको 
                    गहिरो आवश्यकता महसुस गर्दै नेपालमै गीताप्रेस गोरखपुरको अन्तर्राष्ट्रिय शाखाको रूपमा "गीताप्रेस 
                    नेपाल" को स्थापना गर्ने संकल्प गर्नुभयो।
                </p>
                
                <form method="get" action="{{ route('frontend.about-us') }}">
                    <button class="btn btn-light btn-sm text-nowrap cta-btn" type="submit">अझ पढ्नुहोस् ...</button>
                </form>

            </div>
        </div>

    </div>
</section>

<!-- About section second -->
<section class="about-section-reverse container mt-4" style="color: white; position: relative; z-index: 2;">
    <div class="container py-4" style="max-width: 1400px; margin: 0 auto;">
        <div class="row align-items-center py-3 g-5">
            <div class="col-md-6 pe-md-4 order-md-1 order-2" style="padding: 0 8% 0 8%;">
                <h2 class="fw-bold mb-3">गीताप्रेस पुस्तक बिक्री केन्द्र नेपाल <br>स्थापना : बि.सं.२०७३ (ई.सं.२०१६)</h2>
                <p class="lead mb-0" style="line-height: 1.6;text-align:justify;">
                    भगवान श्री पशुपतिनाथको असीम कृपाले नेपालमा पहिलो पटक गीताप्रेस गोरखपुरको अन्तर्राष्ट्रिय शाखाको रूपमा 
                    "गीताप्रेस पुस्तक बिक्री केन्द्र नेपाल" स्थापना भएको हो। यस केन्द्रको पूर्ण व्यवस्थापनको जिम्मेवारी श्री जय किसन 
                    सारडा ज्यूले लिनु भयो, जसले यस संस्थाको संस्थापक अध्यक्षको रूपमा सेवा प्रारम्भ गर्नुभयो। वि.सं. २०७३ साल 
                    जेष्ठ २७ गते (ई.सं. २०१६ जुन ९, गुरुवार)का दिन गीताप्रेस गोरखपुरका ट्रस्टी स्व विष्णु प्रसाद चन्दगोथियाजी बाट 
                    पूजा-अर्चना गरी वि.सं. २०७३ साल जेष्ठ २९ गते (ई.सं. २०१६ जुन ११, शनिबार) का दिन, काठमाडौंको माधवराज 
                    सुमार्गी स्मृति भवन, वनकालीमा आयोजित विशेष समारोहमा यस केन्द्रको विधिवत समुद्घाटन सम्पन्न भयो।
                </p>
                <form method="get" action="{{ route('frontend.pustak-bikri-kendra') }}">
                    <button class="btn btn-light btn-sm text-nowrap cta-btn" type="submit">अझ पढ्नुहोस् ...</button>
                </form>
            </div>
            <div class="col-md-6 img-container d-flex justify-content-center order-md-2 order-1">
                <img src="{{ dynamicAsset('public/landing/images/about-second.jpg') }}" 
                     class="img-fluid rounded-3 shadow-lg" 
                     alt="Our History"
                     style="border: 3px solid rgba(255,255,255,0.2);">
            </div>
        </div>
    </div>
</section>

<!-- About section third -->
<section class="about-section container mt-4" style="color: white; position: relative; z-index: 2;">
    <div class="container py-4" style="max-width: 1400px; margin: 0 auto;">
        <div class="row align-items-center py-3 g-5">
            <div class="col-md-6 pe-md-4 order-md-1 order-2" style="padding: 0 8% 0 8%;">
                <h2 class="fw-bold mb-3">गीताप्रेस नेपालका अन्य प्रकल्प <br>गीताप्रेस पुस्तक प्रचार प्रसार केन्द्र नेपालका उद्देश्य, स्थापना: बि.सं.२०७९ (ई. सं.२०२२)</h2>
                <p class="lead mb-0" style="line-height: 1.6;text-align:justify;">
                    गीता सुगीता कर्तव्या किमन्यैः शास्त्रविस्तरैः। <br>
                    या  स्वयं  पद्मनाभस्य  मुखपद्माद्विनिःसृता।।
                    <br><br>
                    यही आध्यात्मिक भावनाबाट प्रेरित भई सनातन धर्म संस्कृतिको संरक्षण तथा संस्कृत भाषाको 
                    मूल मर्मलाई नेपाली जनसमुदायसम्म पुर्‍याउने उद्देश्यका साथ वि.सं. २०७३ (ई.सं. २०१६) 
                    मा "गीताप्रेस पुस्तक प्रचार प्रसार केन्द्र नेपाल" को स्थापना गरिएको हो। यस संस्थाले शहरदेखि 
                    दुर्गम गाउँसम्म गीताप्रेस गोरखपुरबाट प्रकाशित सत्साहित्यहरूलाई सरल नेपाली भाषामा, सस्तो मूल्यमा, 
                    र अनुदानित वितरणको माध्यमबाट प्रचार प्रसार गर्दै आएको छ। ई.सं. २०२२ मा संस्थागत रूपमा दर्ता भई 
                    काम सुरु गरिएको यस केन्द्रले, काठमाडौंको गीताप्रेस पुस्तक बिक्री केन्द्रको व्यवस्थापनमा, पशुपतिनाथ 
                    मन्दिर क्षेत्रमै पहिलोपटक श्रीगीता जयन्ती महोत्सव आयोजना गरी, नेपाली भाषामा सरल गीता प्रकाशित 
                    गरी हजारौं विद्यार्थीहरूलाई निःशुल्क वितरण गरेको ऐतिहासिक कार्य सम्पन्न गर्यो।
                </p>
                <form method="get" action="{{ route('frontend.prachar-prasar-kendra') }}">
                    <button class="btn btn-light btn-sm text-nowrap cta-btn" type="submit">अझ पढ्नुहोस् ...</button>
                </form>
            </div>
            <div class="col-md-6 img-container d-flex justify-content-center order-md-2 order-1">
                <img src="{{ dynamicAsset('public/landing/images/about-third.jpeg') }}" 
                     class="img-fluid rounded-3 shadow-lg" 
                     alt="Our History"
                     style="border: 3px solid rgba(255,255,255,0.2);">
            </div>
        </div>
    </div>
</section>

<!-- Info card -->
<div class="divider-with-text my-4">
    <span>
        हाम्रो योगदान
    </span>
</div>

  <section class="info-cards">
    <div class="info-card card-1">
      <div class="icon"><img src="{{ dynamicAsset('public/landing/images/open-book.png') }}" width="80"></div>
      <div class="info-text">६० भन्दा बढी पुस्तकहरू<br>नेपालीमा अनुवादित र प्रकाशित</div>
    </div>
    <div class="info-card card-2">
      <div class="icon"><img src="{{ dynamicAsset('public/landing/images/house.png') }}" width="80"></div>
      <div class="info-text">श्रीमद्भगवद्गीता १ लाखभन्दा बढी<br>घरपरिवारमा वितरण</div>
    </div>
    <div class="info-card card-3">
      <div class="icon"><img src="{{ dynamicAsset('public/landing/images/map.png') }}" width="80"></div>
      <div class="info-text">वितरणका लागि सबै ७ प्रदेशहरू<br>समेटिएका छन्</div>
    </div>
    <div class="info-card card-4">
      <div class="icon"><img src="{{ dynamicAsset('public/landing/images/hindu-temple.png') }}" width="80"></div>
      <div class="info-text">१०० विद्यालय र मन्दिरमा<br>श्रीमद्भगवद्गीताको वितरण</div>
    </div>
  </section>

    <div class="divider-with-text my-4">
        <span>
            गीताप्रेस प्रकाशन
        </span>
    </div>

<style>
    /* Additional custom styles for publication section */

.card-footer {
  border-top: none !important;
  background: #FAF7F7 !important;
  border-radius: 0 0 12px 12px !important;
  color: #444;
  font-size: 1rem;
  min-height: 64px;
}

.card {
  border-radius: 12px !important;
}

.rounded-bottom-4 {
  border-bottom-left-radius: 12px !important;
  border-bottom-right-radius: 12px !important;
}

@media (max-width: 991.98px) {
  .card {
    min-width: unset !important;
  }
}

@media (max-width: 767.98px) {
  .card {
    min-width: unset !important;
    margin-bottom: 16px;
  }
  .row.g-4 {
    --bs-gutter-x: 0.5rem;
    --bs-gutter-y: 1rem;
  }
}
</style>

    <section class="py-4" style="background:#FFF7F4;">
    <div class="container">
        <div class="row">
        <div class="col-12">
            <h2 class="fw-bold" style="color:#F5680E; font-size:2rem; margin-bottom:0.2em;">गीताप्रेसका प्रकाशन</h2>
            <div style="height:6px; background:#F5680E; width: 90px; border-radius: 3px 0 0 3px; margin-bottom:1.2em;"></div>
        </div>
        </div>
        <div class="row g-4">
        <!-- Nepali Translation Card -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm rounded-4">
            <div class="card-body pb-2">
                <div class="d-flex align-items-center mb-2">
                <span class="d-inline-block rounded-circle me-2" style="width:8px; height:8px; background:#FF6D00;"></span>
                <span class="fw-bold">नेपाली अनुवाद</span>
                </div>
                <div class="text-center mb-2">
                <!-- Replace src with actual image(s) -->
                <img src="{{ dynamicAsset('public/landing/images/nepali_book.jpg') }}" alt="Nepali Books" class="img-fluid" style="max-height:90px;">
                </div>
            </div>
            <div class="card-footer bg-light rounded-bottom-4 border-top-0 small" style="font-size:1rem;">
                श्रीमद्भगवद्गीता, भागवतपुराण, रामायणलगायतका पवित्र ग्रन्थहरू अब तपाईंको आफ्नै नेपाली भाषामा उपलब्ध छन् ।
            </div>
            </div>
        </div>
        <!-- Sanskrit Translation Card -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm rounded-4">
            <div class="card-body pb-2">
                <div class="d-flex align-items-center mb-2">
                <span class="d-inline-block rounded-circle me-2" style="width:8px; height:8px; background:#FF6D00;"></span>
                <span class="fw-bold">संस्कृत अनुवाद</span>
                </div>
                <div class="text-center mb-2">
                <img src="{{ dynamicAsset('public/landing/images/sanskrit_book.png') }}" alt="Sanskrit Books" class="img-fluid" style="max-height:90px;">
                </div>
            </div>
            <div class="card-footer bg-light rounded-bottom-4 border-top-0 small" style="font-size:1rem;">
                श्रीमद्भगवद्गीता, भागवतपुराण, रामायणलगायतका पवित्र ग्रन्थहरू संस्कृत भाषामा उपलब्ध छन् ।
            </div>
            </div>
        </div>
        <!-- Hindi Translation Card -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm rounded-4">
            <div class="card-body pb-2">
                <div class="d-flex align-items-center mb-2">
                <span class="d-inline-block rounded-circle me-2" style="width:8px; height:8px; background:#FF6D00;"></span>
                <span class="fw-bold">हिन्दी अनुवाद</span>
                </div>
                <div class="text-center mb-2">
                <img src="{{ dynamicAsset('public/landing/images/hindi_book.jpg') }}" alt="Hindi Books" class="img-fluid" style="max-height:90px;">
                </div>
            </div>
            <div class="card-footer bg-light rounded-bottom-4 border-top-0 small" style="font-size:1rem;">
                श्रीमद्भगवद्गीता, भागवतपुराण, रामायणलगायतका पवित्र ग्रन्थहरू हिन्दी भाषामा पनि उपलब्ध गराइएको छ।
            </div>
            </div>
        </div>
        <!-- English Translation Card -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm rounded-4">
            <div class="card-body pb-2">
                <div class="d-flex align-items-center mb-2">
                <span class="d-inline-block rounded-circle me-2" style="width:8px; height:8px; background:#FF6D00;"></span>
                <span class="fw-bold">अंग्रेजी अनुवाद</span>
                </div>
                <div class="text-center mb-2">
                <img src="{{ dynamicAsset('public/landing/images/english_book.jpg') }}" alt="English Books" class="img-fluid" style="max-height:90px;">
                </div>
            </div>
            <div class="card-footer bg-light rounded-bottom-4 border-top-0 small" style="font-size:1rem;">
                श्रीमद्भगवद्गीता, भागवतपुराण, रामायणलगायतका पवित्र ग्रन्थहरू अंग्रेजी भाषामा पनि उपलब्ध छन् ।
            </div>
            </div>
        </div>
        </div>
    </div>
    </section>

    <div class="divider-with-text" style="background:#FFF7F4;">
        <span>
             विशिष्ट विद्वत व्यक्तित्वहरुको <br> तर्फबाट शुभकामना सन्देस
        </span>
    </div>

  <section class="testimonials-section py-5">
    <div class="container">
      <div class="row g-4">
        <!-- Testimonial 1 -->
         
        <div class="col-md-6">
          <div class="card testimonial-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="testimonial d-flex align-items-center justify-content-center">
                    <img src="{{ dynamicAsset('public/landing/images/pashupatimoolbhat.jpg') }}" alt="Testimonial 1" class="testimonial-photo mb-3">
                    <div class="testimonial-text text-start">
                        <h5 class="testimonial-name text-start fw-bold mb-1">श्रधेय श्री गणेश रावल भट्ट ज्यू,</h5>
                        <p class="testimonial-designation text-start text-muted small mb-0">मूल भट्ट : भगवान श्री पशुपतिनाथ मंदिर</p>
                    </div>
                </div>
              <blockquote class="blockquote text-start mt-3">
                <p>
                  <span class="quote-start">“</span>
                      <p>हार्दिक शुभकामना </p>
                      <p>
                      गीताप्रेस नेपालले वेभसाइट र मोवाइल एप्स मार्फत हाम्रा सनातन शास्त्रका ज्ञानहरुलाई आधुनिक प्रविधिको माध्यम मोवाइल र वेभ तयार गरेको जानकारी पाउँदा खुसी लागेको छ । </p><p>
                      पछिल्लो समय हाम्रो समाज प्रविधिमैत्री भएको छ । हरेकका हातहातमा मोवाइल अनिवार्य भएको छ । त्यसैले हाम्रो ज्ञानहरु अब पुस्तकमा मात्र होइन प्रविधिसँग जोडिनु पर्ने आवश्यकतालाई महसुस गरी गीताप्रेस नेपालले तयार गरेको दुवै प्रविधिमैत्री अभ्यासको लागि हार्दिक शुभकामना ।
                      <br>
                      प्रविधिको विकास र अभ्यास दुवै तीव्र गतिमा अगाडि बढेको छ । त्यसैले यी दुवैं समयको माग हो । हामीपनि समयानुकुल अगाडि बढ्नु पर्ने भएकाले गीताप्रेस नेपालले आफनो प्रकाशन पुस्तकहरुलाई प्रविधिसँग जोडने काम गर्न लागेको छ । यहाँहरुको प्रयास सार्थक हुनेछ भन्दै श्री पशुपतिनाथको तर्फबाट र मेरो व्यक्तिगत तर्फबाट आशीर्वाद व्यक्त गर्दछु । 
                      <br>
                      पुस्तक पढने पछिल्ला पुस्ता भएपनि नयाँ पुस्ताले प्रविधिको प्रयोग गरेर पढ्ने अभ्यास विकास भएको छ । त्यसैले नयाँ पुस्तालाई गीताप्रेसका पुस्तकको जानकारी दिने अध्ययन गर्न प्रेरित गर्नको लागि वेभसाइट र मोवाइल एप्स उपयोगी हुनेछ भन्ने ठानेको छु । 
                      <br>
                      गीताप्रेस परिवार र प्रवित्रिमैत्री अभ्यास कार्यमा जुटनुभएका सबै प्राविधिकजनलाई आशीर्वाद र उत्तरोत्तर प्रगतिको कामना गर्दछु ।
                      </p>
                  <span class="quote-end">”</span>
                </p>
              </blockquote>
            </div>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="card testimonial-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="testimonial d-flex align-items-center justify-content-center">
                    <img src="{{ dynamicAsset('public/landing/images/shivagopal.jpeg') }}" alt="Testimonial 1" class="testimonial-photo mb-3">
                    <div class="testimonial-text text-start">
                        <h5 class="testimonial-name text-start fw-bold mb-1">प्रा. शिवगोपाल रिसाल (सम्पादक)</h5>
                        <p class="testimonial-designation text-start text-muted small mb-0">श्रीमद्भागवत महापुराण र श्रीविष्णु महापुराण (नेपाली अनुवाद)</p>
                    </div>
                </div>
              <blockquote class="blockquote text-start mt-3">
                <p>
                  <span class="quote-start">“</span>
                      <p>ॐ</p>
                      <p>शुभकामना</p>
                      <p>
                      एक शताब्दीभन्दा अगाडि एक जना महामना, अध्यात्मपरायण, धार्मिक, महापुरुष श्रीजयदयालजी गोयन्दकाको सत्य सङ्कल्पबाट शुभारम्भ भएको गीताप्रैसले आज धार्मिक र आध्यात्मिक क्षेत्रमा अमर कीर्तिमान कायम गरेको छ । </p><p>
                      श्रीहनुमानप्रसाद पोद्दारले आजीवन कल्याण एवं कल्याण–कल्पतरुको सम्पादन गरेर अर्को असाधारण योगदान दिएरु यसरी पल्लवित र पुष्पित हुँदै उदाएको गीताप्रेस गोरखपुरले झण्डै सत्तरी करोड पुस्तक प्रकाशित गरेर विश्वकीर्तिमान कायम गरेको छ । 
                      <br>
                      गीताप्रैस गोखरपुले हिन्दूराष्ट्र नेपालमा शाखा स्थापित गरेको पनि एक दशक भएको छ । यही समयको अन्तरालमा यस संस्थाले विभिन्न पुराणहरुको अनुवाद र सम्पादन गराएर गीता दर्शन र आध्यात्मिक साहित्यको प्रचार गराएको छ–नेपाली जनमानसमा । प्रस्तुत पंक्तिकारले पनि दुईओटा पुस्तक अनुवाद र दुई पुराण सम्पादन गर्ने सौभाग्य पाएको हो । 
                      <br>
                      गीताप्रेस, गोरखपुर र नेपाली शाखा एवं पुस्तक विक्री केन्द्रको उत्तरोत्तर प्रगतिको शुभकामना सहित यसले अझ धेरै नेपालीका घर घरमा गीता र अध्यात्मशास्त्र पुर्याउन सक्षम बनोस् भनी श्रीपरब्रह्म परमात्मा पशुपतिका पाउमा प्रार्थना गर्दछु । 
                      <br>
                      यस पवित्र कार्यका लागि निःस्वार्थपूर्वक परमात्मप्रीत्यर्थ रातदिन लाग्ने श्रीजयकिसन सारडा धन्यवादका पात्र छन् ।
                      <br><br>
                      प्रा. शिवगोपाल रिसाल
                      <br>
                      २०८२।२।२२<br>
                      भैंसेपाटी, ललितपुर</p>
                  <span class="quote-end">”</span>
                </p>
              </blockquote>
            </div>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="col-md-6">
          <div class="card testimonial-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="testimonial d-flex align-items-center justify-content-center">
                    <img src="{{ dynamicAsset('public/landing/images/govindatandon.jpeg') }}" alt="Testimonial 2" class="testimonial-photo mb-3">
                    <div class="testimonial-text text-start">
                        <h5 class="testimonial-name text-start fw-bold mb-1">डॉ श्री गोविन्द टण्डन</h5>
                        <p class="testimonial-designation text-start text-muted small mb-0">मत्स्यपुराण र लिङ्ग महापुराण (नेपाली अनुवाद)</p>
                    </div>
                </div>
              <blockquote class="blockquote text-start mt-3">
                <p>
                  <span class="quote-start">“</span>
                    <p>गीता प्रेस, काठमाडौँ अन्तर्राष्ट्रिय शाखाको दशौँ वार्षिकोत्सवमा हार्दिक शुभेच्छा</p>

                    <p>हरिॐ! नमस्कार! प्रणाम!</p>
                    <p>
                    गीता प्रेस, गोरखपुरको काठमाडौँस्थित अन्तर्राष्ट्रिय शाखाको दशौँ वार्षिकोत्सवको पावन अवसरमा हार्दिक शुभेच्छा व्यक्त गर्दछु।यो शाखाको स्थापनामा मेरो सानो योगदान र उद्‌घाटनको अवसरमा सहभागी हुन पाउनु मेरो लागि अविस्मरणीय गर्वको क्षण हो।
                    <br>
                    गीता प्रेसको ऐतिहासिक यात्रा
                    <br>
                    १०२ वर्षको गौरव: गीता प्रेसले सन् १९२३ देखि सनातन हिन्दू धर्म र संस्कृतिको ज्योति विश्वभर फैलाउँदै आएको छ।
                    प्रकाशनको कीर्तिमान: श्रीमद्भगवद्गीता, रामचरितमानस, पुराणजस्ता ग्रन्थहरूको लाखौँ प्रति प्रकाशन गरी पाठक, साधक र अध्येताहरूलाई प्रेरणा प्रदान गरेको छ।
                    कल्याण पत्रिका: हिन्दी, अङ्ग्रेजी, बङ्‌गालीलगायत विभिन्न भाषामा प्रकाशित कल्याण र कल्याण-कल्पतरुले विश्वभर सनातन सन्देश पुर्‍याएको छ।
                    काठमाडौँ शाखाको महत्त्व
                    <br>
                    स्थापना: वि.सं. २०७३ जेष्ठ २९ (११ जुन, २०१६) मा पशुपतिनाथको काखमा स्थापित यो शाखा नेपाली पाठकहरूका लागि धार्मिक ग्रन्थहरूको सेतु बनेको छ।
                    उपलब्धि: शिवपुराण, भागवतपुराणसहित ६० भन्दा बढी ग्रन्थहरूको नेपाली अनुवाद उपलब्ध, जुन नेपाली विद्वान्‌हरूको योगदानको फल हो।
                    विश्वव्यापी पहुँच: सिंगापुर, अमेरिका, अष्ट्रेलियालगायतका देश र मन्दिरहरूमा गीता प्रेसका ग्रन्थहरू पुर्‍याएर अन्तर्राष्ट्रिय ख्याति कमाएको छ।
                    दशौँ वार्षिकोत्सवको अवसर
                    <br>
                    डिजिटल पहल: मोबाइल एप्स र वेबसाइटको उद्‌घाटनले गीता प्रेसलाई डिजिटल युगमा सशक्त बनाउने छ।
                    सामुदायिक सहयोग: श्रीजयकृष्ण सारदा, उहाँको टिम र गीता प्रेस, गोरखपुरका प्रवन्धकहरूको अथक प्रयासप्रति हार्दिक कृतज्ञता।
                    भविष्यका लागि शुभकामना
                    <br>
                    नेपाली कल्याण पत्रिका: नेपाली भाषामा कल्याण पत्रिकाको प्रकाशनले धार्मिक साहित्यको अभाव पूर्ति गर्नेछ।
                    आर्थिक सशक्तीकरण: बिक्री-वितरण विस्तार र पशुपति क्षेत्र विकास कोषसँग सहकार्यबाट यो शाखालाई थप बलियो बनाउन सकिन्छ।
                    विश्वव्यापी प्रेरणा: गीता प्रेसको यो यात्राले सनातन धर्मको ज्ञान सबैको हृदयसम्म पुर्‍याओस्।
                    अन्त्यमा, यो शाखाको उत्तरोत्तर प्रगति र सनातन संस्कृतिको विश्वव्यापी विस्तारका लागि मेरो हार्दिक शुभकामना! गीता प्रेसको यो संकल्पले शान्ति, ज्ञान र प्रेरणाको ज्योति सधैँ प्रज्वलित राखोस्।
                    <br>
                    धन्यवाद!</p>
                  <span class="quote-end">”</span>
                </p>
              </blockquote>
            </div>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="col-md-6">
          <div class="card testimonial-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="testimonial d-flex align-items-center justify-content-center">
                    <img src="{{ dynamicAsset('public/landing/images/kashinath.png') }}" alt="Testimonial 1" class="testimonial-photo mb-3">
                    <div class="testimonial-text text-start">
                        <h5 class="testimonial-name text-start fw-bold mb-1">प्रा.डा. काशीनाथ न्यौपाने</h5>
                        <p class="testimonial-designation text-start text-muted small mb-0"> सम्पादक- शिवमहापु राण र श्रीमद्देविभागवत</p>
                    </div>
                </div>
              <blockquote class="blockquote text-start mt-3">
                <p>
                  <span class="quote-start">“</span>
                  <p>।। ॐ श्री हरि ।।</p>

                  <p>ईश्वरीय सङ्कल्पको परिणाम नै गीताप्रेस हो </p>

                  <p>प्रा.डा. काशीनाथ न्यौपाने</p>

                  <p>श्री ‘गीताप्रेस’ का सम्बन्धमा विचार गर्दा एउटा असम्भव कार्य पनि सम्भव भएको देखिन्छ । श्रद्धेय श्री जयदयाल गोयन्दका, श्री घनश्याम दास एवं श्री हनुमान प्रसाद पोद्दार जस्ता भगवद्भावानुरक्त महापुरुषहरुको निःस्वार्थ सङ्कल्प शक्तिका प्रभावले नै गीताप्रेसले संस्कृत भाषामा निबद्ध विधा तथा सत् साहित्यको यति ठूलो प्रकाशन गरेको हो–गर्न सकेको हो भन्नमा कुनै सङ्कोच हुनु हुँदैन । 
                  <br>
                  यदि कसैले स्वार्थरहित भएर लोक कल्याणर्थ सङ्कल्प गर्दछ भने त्यो सङ्कल्प व्यक्तिगत सङ्कल्प रहँदैन । त्यो त ईश्वरीय सङ्कल्पमा परिणत हुन्छ । त्यस्तो सङ्कल्प समस्त मानव कल्याणका लागि पूर्ण रुपमा जीवन्त भएर लोक कल्याणमा परिणत हुन्छ । गीताप्रेससँग पनि त्यही कृपा भएको छ । 
                  <br>
                  त्यसै क्रममा नेपाली भाषामा पनि ग्रन्थहरुको अनुवादपूर्वक सम्पादनको कार्य तीव्ररुपमा हुनु भगवत्कृपाको फल नै हो । यस समग्र कार्यका लागि आदरणीय श्री जयकिसन सारडा र उहाँकी धर्मपत्नी श्रीमती सुमित्रा देवी सारडालाई हार्दिक धन्यवाद व्यक्त गर्दछु ।
                </p>
                  <span class="quote-end">”</span>
                </p>
              </blockquote>
            </div>
          </div>
        </div>

        <!-- Testimonial 4 -->
        <div class="col-md-6">
          <div class="card testimonial-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="testimonial d-flex align-items-center justify-content-center">
                    <img src="{{ dynamicAsset('public/landing/images/raghunathji.jpeg') }}" alt="Testimonial 2" class="testimonial-photo mb-3">
                    <div class="testimonial-text text-start">
                        <h5 class="testimonial-name text-start fw-bold mb-1">केदारनाथ दास जी</h5>
                        <p class="testimonial-designation text-start text-muted small mb-0">(अयोध्या)</p>
                    </div>
                </div>
              <blockquote class="blockquote text-start mt-3">
                <p>
                  <span class="quote-start">“</span>
                    <p>गीता प्रेस, काठमाडौँ अन्तर्राष्ट्रिय शाखाको दशौँ वार्षिकोत्सवमा हार्दिक शुभेच्छा</p>

                    <p>हरिॐ! नमस्कार! प्रणाम!</p>
                    <p>गीता प्रेस, गोरखपुरको काठमाडौँस्थित अन्तर्राष्ट्रिय शाखाको दशौँ वार्षिकोत्सवको पावन अवसरमा हार्दिक शुभेच्छा व्यक्त गर्दछु।यो शाखाको स्थापनामा मेरो सानो योगदान र उद्‌घाटनको अवसरमा सहभागी हुन पाउनु मेरो लागि अविस्मरणीय गर्वको क्षण हो।
                    <br>
                    गीता प्रेसको ऐतिहासिक यात्रा<br>

                    १०२ वर्षको गौरव: गीता प्रेसले सन् १९२३ देखि सनातन हिन्दू धर्म र संस्कृतिको ज्योति विश्वभर फैलाउँदै आएको छ।
                    प्रकाशनको कीर्तिमान: श्रीमद्भगवद्गीता, रामचरितमानस, पुराणजस्ता ग्रन्थहरूको लाखौँ प्रति प्रकाशन गरी पाठक, साधक र अध्येताहरूलाई प्रेरणा प्रदान गरेको छ।
                    कल्याण पत्रिका: हिन्दी, अङ्ग्रेजी, बङ्‌गालीलगायत विभिन्न भाषामा प्रकाशित कल्याण र कल्याण-कल्पतरुले विश्वभर सनातन सन्देश पुर्‍याएको छ।
                    काठमाडौँ शाखाको महत्त्व<br>

                    स्थापना: वि.सं. २०७३ जेष्ठ २९ (११ जुन, २०१६) मा पशुपतिनाथको काखमा स्थापित यो शाखा नेपाली पाठकहरूका लागि धार्मिक ग्रन्थहरूको सेतु बनेको छ।
                    उपलब्धि: शिवपुराण, भागवतपुराणसहित ६० भन्दा बढी ग्रन्थहरूको नेपाली अनुवाद उपलब्ध, जुन नेपाली विद्वान्‌हरूको योगदानको फल हो।
                    विश्वव्यापी पहुँच: सिंगापुर, अमेरिका, अष्ट्रेलियालगायतका देश र मन्दिरहरूमा गीता प्रेसका ग्रन्थहरू पुर्‍याएर अन्तर्राष्ट्रिय ख्याति कमाएको छ।
                    दशौँ वार्षिकोत्सवको अवसर<br>

                    डिजिटल पहल: मोबाइल एप्स र वेबसाइटको उद्‌घाटनले गीता प्रेसलाई डिजिटल युगमा सशक्त बनाउने छ।
                    सामुदायिक सहयोग: श्रीजयकृष्ण सारदा, उहाँको टिम र गीता प्रेस, गोरखपुरका प्रवन्धकहरूको अथक प्रयासप्रति हार्दिक कृतज्ञता।
                    भविष्यका लागि शुभकामना<br>

                    नेपाली कल्याण पत्रिका: नेपाली भाषामा कल्याण पत्रिकाको प्रकाशनले धार्मिक साहित्यको अभाव पूर्ति गर्नेछ।
                    आर्थिक सशक्तीकरण: बिक्री-वितरण विस्तार र पशुपति क्षेत्र विकास कोषसँग सहकार्यबाट यो शाखालाई थप बलियो बनाउन सकिन्छ।
                    विश्वव्यापी प्रेरणा: गीता प्रेसको यो यात्राले सनातन धर्मको ज्ञान सबैको हृदयसम्म पुर्‍याओस्।
                    अन्त्यमा, यो शाखाको उत्तरोत्तर प्रगति र सनातन संस्कृतिको विश्वव्यापी विस्तारका लागि मेरो हार्दिक शुभकामना! गीता प्रेसको यो संकल्पले शान्ति, ज्ञान र प्रेरणाको ज्योति सधैँ प्रज्वलित राखोस्।
                    <br>
                    धन्यवाद!</p>
                  <span class="quote-end">”</span>
                </p>
              </blockquote>
            </div>
          </div>
        </div>
                
        <!-- Testimonial 5 -->
        <div class="col-md-6">
          <div class="card testimonial-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="testimonial d-flex align-items-center justify-content-center">
                    <img src="{{ dynamicAsset('public/landing/images/laxmanbhandari.jpg') }}" alt="Testimonial 1" class="testimonial-photo mb-3">
                    <div class="testimonial-text text-start">
                        <h5 class="testimonial-name text-start fw-bold mb-1">आचार्य लक्ष्मण भण्डारी</h5>
                        <p class="testimonial-designation text-start text-muted small mb-0">अनुवादक गीताप्रेस गोरखपुर</p>
                    </div>
                </div>
              <blockquote class="blockquote text-start mt-3">
                <p>
                  <span class="quote-start">“</span>
                  <p>गीताप्रेस पुस्तक बिक्री केन्द्र नेपालमा स्थापना हुनु हामी सबैको सौभाग्य थियो । यसका लागि श्रद्धेय जयकिसन शारडाज्यूसहितका व्यक्तित्वको भूमिका अत्यन्त प्रशंसनीय छ । आज गीताप्रेस पुस्तक बिक्री केन्द्र स्थापनाको पनि एक दशक पूरा भएको छ । यसबीचमा सयभन्दा अधिक पुस्तकहरु नेपाली भाषामा अनुदित भएका छन् । म स्वयम्ले पनि श्रीमद्भगवद्गीतासहित स्वामी रामसुखदासजीका केही पुस्तक र उत्प्रेरक लेखक डा. रामचरण महेन्द्रका जीवनोपयोगी पुस्तक अनुवादको सौभाग्य प्राप्त गरेको छु । यसका लागि गीताप्रेस गोरखपुर परिवार र नेपालस्थित गीताप्रेस पुस्तक बिक्री केन्द्रका संस्थापक श्रद्धेय शारडाज्यूप्रति विशेष आभार प्रकट गर्दछु । गीताप्रेसका पुस्तक केवल हिन्दीमा मात्रै पढ्नुपर्ने बाध्यता हटेको छ । पुस्तक खरिद गर्न गोरखपुर जानुपर्ने बाध्यताको पनि अन्त्य भएको छ । धेरै आध्यात्मिक विद्वान्हरुले अनुवादको अवसर पाउनुभएको छ । धेरैभन्दा धेरै पाठकले सनातन मूल्य र वाङ्मयबारे जान्न पाएका छन् । यी सबै महत्त्वपूर्ण प्रयत्नहरु वन्दनीय छन् । स्थापनाको दस वर्ष पूरा भएको यस अवसरमा गीताप्रेस पुस्तक बिक्री केन्द्र, काठमाडौँप्रति हार्दिक शुभकामना व्यक्त गर्दछु । गीताप्रेस गोरखपुरको यस्तो दिव्यतम सेवाको पावन अभियान पशुपतिनाथको भूमिमा पनि दिन प्रतिदिन विस्तारित हुँदै जाओस्, सतत वन्दना ।।
                  <br><br>आचार्य लक्ष्मण भण्डारी<br>
                  अनुवादक<br>
                  गीताप्रेस गोरखपुर</p>
                  <span class="quote-end">”</span>
                </p>
              </blockquote>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  
    <div class="divider-with-text" style="background:#FFF7F4;">
        <span>
              हामी आभारी छौँ
        </span>
    </div>

    <style>
    .header-logo {
        width: 300px;
        border: 1px solid #e65100;
        border-top-left-radius: 20px;
        border-bottom-right-radius: 20px;
    }

    .header-text {
        font-size: 20px;
        font-weight: 900;
        color: #e65100;
        padding-top: 10px;
        padding-bottom: 10px;
    }

    .main-content {
        font-size: 20px;
        line-height: 1.8;
        text-align: justify;
    }

.row.align-equal {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 30px;
    margin-bottom: 30px;
}

.image-container-first {
    border-radius: 5px;
    padding: 5px;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
}

.image-container-first img {
    width: 60%;
    border-radius: 30px;
    object-fit: contain;
}


@media (max-width: 767.98px) {
    .row.align-equal {
        flex-direction: column;
        text-align: center;
    }

    .image-container-first img {
        width: 60%;
    }

    .main-content {
        padding-top: 10px;
    }
}
</style>
<div style="background:#FFF7F4;padding-bottom:1px;padding-top:1px;">
<div class="container my-4">
    <div class="row align-equal">
        <div class="col-md-5">
            <div class="image-container-first">
                <img src="{{ dynamicAsset('public/landing/images/about/index1.png') }}" alt="Event Image">
            </div>
        </div>
        <div class="col-md-7">
            <div class="main-content">
                <b>
                    <p>गीताप्रेस नेपालद्वारा आयोजित विविध कार्यक्रमहरूमा आफ्नो अमूल्य समय प्रदान गर्नुहुने 
                        नेपाल सरकारका संस्कृति, पर्यटन तथा नागरिक उड्डयन मन्त्रीहरू — माननीय श्री योगेश 
                        भट्टराईज्यू, माननीय श्री प्रेम आलेज्यू, र माननीय श्री सूदन किरातीज्यूप्रति हामी गहिरो 
                        कृतज्ञता व्यक्त गर्दछौँ। यस्तै, भारतीय दूतावास, काठमाडौंका महामहिम राजदूत श्री मंजिब 
                        सिंह पुरीज्यू, डेपुटी चीफ अफ मिसन श्री अजय कुमारज्यू तथा लाइब्रेरी प्रमुख श्री महेश 
                        शर्माज्यूको निरन्तर समर्थन र सक्रिय सहभागिताका लागि हामी विशेष आभारी छौँ। श्रीपशुपतिनाथ 
                        मन्दिरका मूल भट्ट श्री गणेश रावल भट्टज्यू र देवघाटधामस्थित गलेश्वर आश्रमका पीठाधीश्वर 
                        श्री १००८ स्वामी आत्मानन्द गिरिज्यूलाई पनि हामी श्रद्धासाथ आभार प्रकट गर्दछौँ। गीताप्रेस 
                        नेपाल स्थापना सम्भव गराउन महत्वपूर्ण भूमिका खेल्नुहुने पशुपति क्षेत्र विकास कोषका तत्कालीन 
                        सदस्य सचिव डा. गोविन्द टण्डनज्यू तथा पूर्व सचिव श्री प्रदीप ढकालज्यूप्रति हाम्रो गहिरो सम्मान छ।</p>
                </b>
            </div>
        </div>
    </div>
        
    <div class="row align-equal">
        <div class="col-md-7">
            <div class="main-content">
                <b>
                    <p>"घर–घर गीता — हाम्रो अभियान"लाई सफलतापूर्वक सञ्चालन गर्न निरन्तर मार्गदर्शन गर्नुहुने 
                        डा. वासुदेवकृष्ण शास्त्रीज्यूप्रति हामी अत्यन्त आभारी छौँ। साथै, नेपाली भाषामा ६० भन्दा 
                        बढी सत्साहित्य अनुवाद सम्भव बनाउन योगदान पुर्‍याउने प्रा. शिव गोपाल रिसालज्यू, 
                        डा. गोविन्द टण्डनज्यू, डा. काशीनाथ न्यौपानेज्यू, आचार्य लक्ष्मण भण्डारीज्यू, 
                        प्रा. पदमप्रसाद भट्टराईज्यू, स्व. विष्णुराज आत्रेयज्यू, श्री केदारनाथ दासज्यू, 
                        श्री माहेश्वर खनालज्यूलगायतका अन्य विद्वत् व्यक्तित्वहरूप्रति हाम्रो कृतज्ञता छ </p>

                    <p>हाम्रा डिजिटल प्लेटफर्म (मोबाइल एप र वेबपृष्ठ) विकासमा साझेदारी गरी अमूल्य प्राविधिक 
                        सहयोग पुर्याउने ग्लोबल टेक नेपाल को सम्पूर्ण टोली, विशेष गरी श्री संजय रोनियारज्यू र 
                        उहाँको टोलीप्रति हार्दिक धन्यवाद र आभार।</p>
                </b>
            </div>
        </div>
        <div class="col-md-5">
            <div class="image-container-first">
                <img src="{{ dynamicAsset('public/landing/images/about/index2.png') }}" alt="Event Image">
            </div>
        </div>
    </div>
</div>
</div>

<style>
    .gitapremi-section-wrapper {
      background: linear-gradient(180deg, #FFF7F4 0%, #F68D3D 100%);
      padding-bottom: 1px;
      margin-bottom: -1px;
    }

    /* Carousel Container */
    .gallery-carousel {
        position: relative;
        overflow: hidden;
        padding: 0 40px; /* Space for arrows */
    }
    
    /* Slides Track */
    .gallery-track {
        display: flex;
        transition: transform 0.5s ease;
        will-change: transform;
    }
    
    /* Individual Slide */
    .gallery-slide {
        flex: 0 0 16.666%; /* 6 slides visible (100/6) */
        padding: 0 2px;
        box-sizing: border-box;
    }
    
    /* Image Card */
    .gallery-img-card {
        border-radius: 4px;
        overflow: hidden;
        height: 100%;
    }
    
    .gallery-img-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    
    /* Navigation Arrows */
    .carousel-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.7);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        border: none;
        color: #F5680E;
        font-size: 20px;
        font-weight: bold;
    }
    
    .carousel-arrow.prev {
        left: 0;
    }
    
    .carousel-arrow.next {
        right: 0;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 991.98px) {
        .gallery-slide {
            flex: 0 0 25%; /* 4 slides visible on tablets */
        }
        .gallery-img-card {
            height: 100%;
        }
    }
    
    @media (max-width: 767.98px) {
        .gallery-slide {
            flex: 0 0 33.333%; /* 3 slides visible on mobile */
        }
        .gallery-img-card {
            height: 100%;
        }
    }
    
    @media (max-width: 575.98px) {
        .gallery-slide {
            flex: 0 0 50%; /* 2 slides visible on small mobile */
        }
    }
</style>

<div class="gitapremi-section-wrapper">
  <div class="container py-2">

      <!-- Header -->
      <div class="row">
        <div class="col-12">
          <h2 class="fw-bold" style="color:#F5680E; font-size:2rem; margin-bottom:0.2em;">{{ translate('messages.gitapremi') }}</h2>
          <div style="height:6px; background:#F5680E; width: 90px; border-radius: 3px 0 0 3px; margin-bottom:1.2em;"></div>
        </div>
      </div>

      <div class="gallery-carousel">
        <button class="carousel-arrow prev">❮</button>
        <button class="carousel-arrow next">❯</button>
        <div class="gallery-track">

          <!-- Example: Change/duplicate blocks for each image, max 4 per row -->
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/0.jpeg') }}" alt="Gallery Image 1">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/1.1.jpeg') }}" alt="Gallery Image 2">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/1.jpeg') }}" alt="Gallery Image 3">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/2.1.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/2.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/3.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/4.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/5.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/6.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/7.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/8.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/9.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/10.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/11.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/12.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/13.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <!-- <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/14.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div> -->
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/15.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <!-- <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/16.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div> -->
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/17.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <!-- <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/18.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div> -->
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/19.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/20.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
          <div class="gallery-slide">
              <div class="gallery-img-card">
                  <img src="{{ dynamicAsset('public/landing/images/geetapremi/21.jpeg') }}" alt="Gallery Image 4">
              </div>
          </div>
        </div>
      </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const track = document.querySelector('.gallery-track');
    const slides = Array.from(document.querySelectorAll('.gallery-slide'));
    const nextBtn = document.querySelector('.next');
    const prevBtn = document.querySelector('.prev');
    
    const slideWidth = slides[0].getBoundingClientRect().width;
    let currentIndex = 0;
    let autoSlideInterval;
    
    // Arrange slides next to each other
    const setSlidePosition = () => {
        slides.forEach((slide, index) => {
            slide.style.left = slideWidth * index + 'px';
        });
    };
    
    // Move to slide
    const moveToSlide = (index) => {
        track.style.transform = 'translateX(-' + (slideWidth * index) + 'px)';
        currentIndex = index;
    };
    
    // Next slide
    const nextSlide = () => {
        if (currentIndex >= slides.length - 6) {
            moveToSlide(0);
        } else {
            moveToSlide(currentIndex + 1);
        }
    };
    
    // Prev slide
    const prevSlide = () => {
        if (currentIndex <= 0) {
            moveToSlide(slides.length - 6);
        } else {
            moveToSlide(currentIndex - 1);
        }
    };
    
    // Start auto sliding
    const startAutoSlide = () => {
        autoSlideInterval = setInterval(nextSlide, 3000);
    };
    
    // Stop auto sliding when hovering
    const stopAutoSlide = () => {
        clearInterval(autoSlideInterval);
    };
    
    // Initialize
    setSlidePosition();
    startAutoSlide();
    
    // Event listeners
    nextBtn.addEventListener('click', () => {
        stopAutoSlide();
        nextSlide();
        startAutoSlide();
    });
    
    prevBtn.addEventListener('click', () => {
        stopAutoSlide();
        prevSlide();
        startAutoSlide();
    });
    
    // Pause on hover
    track.addEventListener('mouseenter', stopAutoSlide);
    track.addEventListener('mouseleave', startAutoSlide);
    
    // Handle window resize
    window.addEventListener('resize', () => {
        setSlidePosition();
        moveToSlide(currentIndex);
    });
});
</script>
@endsection