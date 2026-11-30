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
            <h1>कल्याण</h1>
        </div>
    </section>
    
    <div class="divider-with-text my-4">
        <span>
            कल्याण - आध्यात्मिक चेतना र वैदिक ज्ञान उजागर गर्ने गीताप्रेस <br> नेपालको एक पवित्र प्रयास।
        </span>
    </div>

    <style>
        body, html {
    min-height: 100vh;
    background: #f2f2f2;
}

.main-bg {
    background: radial-gradient(circle at 50% 30%, #f9f6ef 80%, #ececec 100%);
}

.custom-shadow {
    box-shadow: 0 6px 24px 0 rgba(140, 105, 30, 0.10), 0 1.5px 8px 0 rgba(0,0,0,0.07);
}

.custom-radius {
    border-radius: 2.5rem;
}

.bg-white-bg {
    background: #faf9f7;
}

/* .first-img-bg {
    background: #b01c1c;
    width: 100%;
    aspect-ratio: 1.2 / 1;
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 2rem;
    box-shadow: 0 2px 18px rgba(0,0,0,0.10);
} */

/* .third-img-bg {
    background: orange;
    width: 100%;
    aspect-ratio: 1.2 / 1;
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 2rem;
    box-shadow: 0 2px 18px rgba(0,0,0,0.10);
} */

.custom-img {
    max-width: 80%;
    max-height: 80%;
    border-radius: 1rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.18);
    background: transparent;
}

.nepali-text {
    font-family: 'Noto Sans Devanagari', Arial, sans-serif;
    font-size: 1.2rem;
    line-height: 2rem;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .custom-radius {
        border-radius: 1.2rem;
    }
    /* .first-img-bg {
        min-height: 180px;
    } */
    /* .third-img-bg {
        min-height: 180px;
    } */
    .nepali-text {
        font-size: 1rem;
        line-height: 1.6rem;
    }
}
    </style>
    <div class="container-fluid mb-5 d-flex align-items-center justify-content-center container">
        <div class="row w-100 justify-content-center align-items-center">
            <div class="col-12">
                <div class="row custom-shadow custom-radius overflow-hidden bg-white-bg align-items-center p-4">
                    <!-- Image Section -->
                    <div class="col-md-5 col-lg-4 mb-3 mb-md-0 d-flex justify-content-center align-items-center">
                        <!-- <div class="first-img-bg rounded-4 overflow-hidden d-flex align-items-center justify-content-center"> -->
                            <img src="{{ dynamicAsset('public/landing/images/kalyan/3.png') }}" alt="Book Image" class="img-fluid custom-img" width="100%">
                        <!-- </div> -->
                    </div>
                    <!-- Text Section -->
                    <div class="col-md-7 col-lg-8">
                        <p class="fw-semibold fs-5 mb-0 nepali-text" style="text-align: justify;">
                            सबैको कल्याण गर्नु हुने भगवानका हजारौँ नामहरुमध्ये कल्याण नामबाट सन १९२६ 
                            देखि प्रथम अंक मात्र तीन रुपैया मा प्रकाशित हुँदै आइरहेको गीताप्रेसको विश्व प्रसिद्ध 
                            धार्मिक पत्रिका 'कल्याण'-को अध्ययन एवं पढनबाट हालसम्म करोडौं सदस्य हरुले 
                            आफ्नो जीवनमा परिवर्तन गरे, यसको कुनै लेखा जोखा छैन। नेपालमा गीताप्रेसको 
                            अन्तराष्ट्रिय डिपो आउनुभन्दा अगाडि कल्याणका धार्मिक पाठक महात्माभावहरुले डाक 
                            मार्फत कल्याण मगाउने गर्नु भएको र पछि डाक बाट नेपाल आउने बन्द भए पछि 
                            सन २०१५ देखि नेपालमा भारतको मूल्यमा नै कल्याणको सदस्य बन्ने सुविधा उपलब्ध भएको हो।
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mb-5 d-flex align-items-center justify-content-center container">
        <div class="row w-100 justify-content-center align-items-center">
            <div class="col-12">
                <div class="row custom-shadow custom-radius overflow-hidden bg-white-bg align-items-center p-4">
                    <!-- Text Section -->
                    <div class="col-md-7 col-lg-8">
                        <p class="fw-semibold fs-5 mb-0 nepali-text" style="text-align: justify;">
                            हाल गीताप्रेसको अन्तराष्ट्रिय शाखा गीताप्रेस पुस्तक विक्री केन्द्र, 
                            सुमार्गी भवन र विभिन्न जिल्लामा रहेका पुस्तक पसलहरुको 
                            माध्यमबाट कल्याण पत्रिकाको सदस्य बन्नु भई आम धर्मप्रेमी 
                            महानुभावहरु लाभान्वित हुनु भएको छ । भारत र नेपाल 
                            बाहेकका अन्य राष्ट्रहरुमा यसको वार्षिक शुल्क अमेरिकी डलर 
                            $ ५०।– (हालको विनिमय दर अनुसार नेपाली रुपैया रु. 
                            ६८५०।– हुन आउँछ) रहेकाे छ। हाल यसको वार्षिक सदस्यता 
                            शुल्क भारु ३००।– (नेपाली ४८०।–) मात्र रहेको छ । यो 
                            मूल्यमा जनवरीको विशेषांक सहित डिसेम्बर सम्म थप ११ वटा 
                            पत्रिका उपलब्ध गराउँदै आइरहेको छ ।
                        </p>
                    </div>
                    <!-- Image Section -->
                    <div class="col-md-5 col-lg-4 mb-3 mb-md-0 d-flex justify-content-center align-items-center">
                        <div class="overflow-hidden d-flex align-items-center justify-content-center">
                            <img src="{{ dynamicAsset('public/landing/images/kalyan/5.webp') }}" alt="Book Image" width="100%">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mb-5 d-flex align-items-center justify-content-center container">
        <div class="row w-100 justify-content-center align-items-center">
            <div class="col-12">
                <div class="row custom-shadow custom-radius overflow-hidden bg-white-bg align-items-center p-4">
                    <!-- Image Section -->
                    <div class="col-md-5 col-lg-4 mb-3 mb-md-0 d-flex justify-content-center align-items-center">
                        <!-- <div class="third-img-bg rounded-4 overflow-hidden d-flex align-items-center justify-content-center"> -->
                            <img src="{{ dynamicAsset('public/landing/images/kalyan/2.png') }}" alt="Book Image" class="img-fluid custom-img">
                        <!-- </div> -->
                    </div>
                    <!-- Text Section -->
                    <div class="col-md-7 col-lg-8">
                        <p class="fw-semibold fs-5 mb-0 nepali-text" style="text-align: justify;">
                            नेपालमा हाल गीताप्रेस पुस्तक विक्री केन्द्रले कल्याणको प्रचार प्रसार 
                            मार्फत प्रत्येक नेपालीका घरमा धर्मसंस्कृतिसँग सम्बन्धित 
                            लेख रचनाहरु पढ्ने संस्कृतिको अभ्यास बढाउने उद्देश्य राखी 
                            १० जना सदस्य बन्नु भएमा १ जना सदस्यलाई निःशुल्क कल्याण 
                            पत्रिका उपलब्ध गराएका छौँ । १० जना सदस्य बनाउनेहरुका 
                            लागि वहाँहरुको ठेगानामा कल्याण पत्रिकाको डेलिभरी दिने 
                            सुविधा समेत प्रदान गरेका छौँ। यो सानो प्रयासले प्रत्येक 
                            नेपालीको घरपरिवारमा कल्याण पत्रिकाको माध्यमबाट सबैको 
                            कल्याण हुनुका साथै हाम्रो समाजमा मूल्य मान्यताको विकासमा 
                            नयाँ अध्याय थपिने विश्वास लिएका छौँ ।
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <style>

        .magazine-section {
            padding: 40px 0;
        }
        .magazine-img {
            width: 300px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            background: #fff;
            border-radius: 8px;
        }
        .side-books {
            position: relative;
            width: 340px;
            height: 400px;
        }
        .book1 {
            position: absolute;
            top: 0;
            width: 300px;
            height: 340px;
        }
        .book1 {
            left: 30px;
            z-index: 2;
            transform: rotateY(-13deg) scale(1.03);
        }
        .magazine-text {
            text-align: justify;
            font-size: 1.4rem;
            line-height: 2.3rem;
        }
        @media (max-width: 990px) {
            .side-books {
                margin-top: 30px;
                margin-left: 0;
            }
            .magazine-text {
                font-size: 1.1rem;
            }
            .magazine-img {
                width: 220px;
            }
            .side-books {
                width: 220px;
                height: 270px;
            }
            .book1 {
                width: 180px;
                height: 180px;
            }
            .book1 { left: 15px;}
        }
    </style>
    <div class="container magazine-section">
        <div class="row align-items-center justify-content-center">
            <!-- Left side: Main Magazine -->
            <div class="col-md-4 d-flex justify-content-center mb-4 mb-md-0">
                <img src="{{ dynamicAsset('public/landing/images/kalyanbook4.png') }}" alt="वेेद-कथाएँ" class="magazine-img" />
            </div>
            <!-- Middle: Text -->
            <div class="col-md-4 d-flex align-items-center">
                <div class="magazine-text text-bold text-center text-md-start">
                    सन् १९२६ देखि प्रकाशन शुरु भएको कल्याण पत्रिका सन् २०२६ मा सय वर्ष प्रवेश गर्दै छ।  
                    त्यसर्थ नेपालमा पनि सन् २०२६ मा कल्याण पत्रिका प्रकाशनको शताब्दी वर्षको रुपमा गीता 
                    जयन्तीको अवसर पारि शताब्दीको उत्सव मनाउने हाम्रो योजना रहेको छ।
                </div>
            </div>
            <!-- Right side: Side Books -->
            <div class="col-md-4 d-flex justify-content-center">
                <div class="side-books">
                    <img src="{{ dynamicAsset('public/landing/images/kalyanbook1.png') }}" alt="नारी-अङ्क" class="book1" />
                </div>
            </div>
        </div>
    </div>

<style>
    .main-card {
        background: #fff;
        border-radius: 28px;
        box-shadow: 0 6px 30px 0 rgba(0,0,0,0.06);
        padding: 32px;
        margin: 36px auto;
        max-width: 1320px;
        min-height: 470px;
        position: relative;
        overflow: hidden;
    }
    .orange-section {
        position: absolute;
        top: 0; left: 0; bottom: 0;
        width: 70%;
        height: 100%;
        background: linear-gradient(110deg, #E7530E 0%, #ff944a 100%);
        border-top-left-radius: 28px;
        border-bottom-left-radius: 28px;
        z-index: 1;
    }
    .orange-triangle {
        position: absolute;
        right: 25%;
        top: 0;
        bottom: 0;
        width: 40%;
        background: linear-gradient(110deg, #E7530E 0%, #ff944a 100%);
        clip-path: polygon(0 0, 100% 50%, 0 100%);
        z-index: 2;
    }
    .content-row {
        position: relative;
        z-index: 3;
        display: flex;
        flex-wrap: wrap; /* Added for proper wrapping */
    }
    .text-block {
        color: #fff;
        font-family: 'Noto Sans Devanagari', 'Mangal', Arial, sans-serif;
        font-weight: 700;
        font-size: clamp(1.2rem, 2.5vw, 2.1rem); /* Responsive font size */
        line-height: 1.3;
        padding: 32px 16px 32px 32px;
        min-height: 370px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        flex: 1 1 60%; /* Flexible width */
    }
    .text-block span {
        display: block;
        margin-bottom: 12px;
    }
    .book-img-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 370px;
        height: 100%;
        flex: 1 1 40%; /* Flexible width */
        padding: 20px;
    }
    .book-img {
        max-width: 100%;
        width: 390px;
        height: auto;
        box-shadow: 0 5px 24px rgba(0,0,0,0.15);
        border-radius: 10px;
        background: #fff;
        object-fit: contain;
    }
    
    /* Media Queries */
    @media (max-width: 1200px) {
        .main-card {
            max-width: 95%;
        }
        .text-block {
            font-size: clamp(1.1rem, 2.2vw, 1.8rem);
            padding: 24px 12px 24px 24px;
        }
    }
    
    @media (max-width: 992px) {
        .main-card {
            padding: 20px;
            background: linear-gradient(110deg, #ff6e1b 0%, #ff944a 100%) top, #fff bottom;
            background-size: 100% 50%, 100% 50%;
            background-repeat: no-repeat;
        }
        .orange-section, .orange-triangle {
            display: none;
        }
        .content-row {
            flex-direction: column;
        }
        .text-block {
            min-height: unset;
            padding: 20px;
            flex: 1 1 100%;
            text-align: center;
        }
        .book-img-wrap {
            min-height: unset;
            flex: 1 1 100%;
            padding: 20px 0;
        }
        .book-img {
            width: 60%;
            max-width: 240px;
        }
    }
    
    @media (max-width: 576px) {
        .main-card {
            padding: 15px;
            margin: 20px auto;
            min-height: auto;
        }
        .text-block {
            font-size: clamp(1rem, 4vw, 1.3rem);
            padding: 15px;
            line-height: 1.4;
        }
        .book-img {
            width: 80%;
            max-width: 180px;
        }
    }
</style>

<div class="main-card position-relative">
    <div class="orange-section"></div>
    <div class="orange-triangle"></div>
    <div class="content-row">
        <div class="text-block">
            <div>
                <span>कल्याणः</span>
                <span>आध्यात्मिक चेतना र वैदिक<br/>ज्ञान उजागर गर्ने गीता प्रेस<br/>नेपालको एक पवित्र प्रयास</span>
            </div>
        </div>
        <div class="book-img-wrap">
            <img src="{{ dynamicAsset('public/landing/images/kalyan/6.png') }}" alt="Magazine Open Page" class="book-img">
        </div>
    </div>
</div>

@endsection