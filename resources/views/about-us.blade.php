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
        <h1>गीताप्रेस नेपाल</h1>
    </div>
</section>

<div class="divider-with-text my-4">
    <span>
        गीताप्रेस नेपालको अवधारणा<br> स्थापना: बि.सं.२०७२ (ई.सं.२०१५)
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

    .image-container-first {
        border-radius: 5px;
        padding: 5px;
        background-color: #f9f9f9;
    }

    .image-container-first img {
        width: 100%;
        border-radius: 30px;
    }

    @media (max-width: 767.98px) {
        .header-section {
            flex-direction: column !important;
            align-items: center;
            text-align: center;
        }

        .header-logo {
            margin-bottom: 10px;
        }

        .header-text {
            text-align: center;
        }
    }
</style>
<div class="container my-4">
    <div class="row header-section d-flex align-items-center">
        <div class="col-md-6 d-flex justify-content-end justify-content-end flex-md-row flex-column">
            <img src="{{ dynamicAsset('public/landing/images/logo.jpeg') }}" alt="Logo" class="header-logo">
        </div>
        <div class="col-md-6 d-flex align-items-center">                            

            <div class="header-text">
                <h3 class="text-orange text-center"><i>“सनातन धर्म, संस्कार र सत्साहित्यको उज्यालो दीप नेपालमै”</i></h3>
                <br>
                <p class="text-center">यदा यदा हि धर्मस्य ग्लानिर्भवति भारत ।</p>
                <p class="text-center">अभ्युत्थानमधर्मस्य तदात्मानं सृजाम्यहम् ॥</p>
                <p class="text-center">परित्राणाय साधूनां विनाशाय च दुष्कृताम् ।</p>
                <p class="text-center">धर्मसंस्थापनार्थाय सम्भवामि युगे युगे ॥</p>
            </div>
        </div>
    </div>

    <div class="row my-4 d-flex align-items-center">
        <div class="col-md-6">
            <div class="main-content">
                <b>
                    <p>वि.सं. २०७२ साल बैशाख १२ गते नेपालमा आएको विनाशकारी महाभूकम्पको बेला भारतको सूरत, 
                        गुजरातस्थित मानव सेवा आश्रमका उपाध्यक्ष श्री रामनारायण चाण्डकज्यूले मानवीय सेवाको प्रेरणाबाट 
                        माहेश्वरी समाज काठमाडौंका तत्कालीन निवर्तमान अध्यक्ष श्री जयकिसन सारडामार्फत २०० भूकम्प 
                        पीडित घरहरूको पुनर्निर्माणको जिम्मेवारी लिनुभएको थियो। सिन्धुपाल्चोकका गाउँहरूमा पुनर्निर्माण 
                        भ्रमणको क्रममा विभिन्न संघ–संस्थाहरूले राहत वितरणसँगै पश्चिमी धर्म प्रचार गरिरहेको दृश्यले उहाँलाई 
                        विचलित बनायो। यहींबाट नेपालको मौलिक वैदिक सनातन धर्मको संरक्षण, प्रवर्द्धन र प्रचारप्रसारको 
                        गहिरो आवश्यकता महसुस गर्दै नेपालमै गीताप्रेस गोरखपुरको अन्तर्राष्ट्रिय शाखाको रूपमा "गीताप्रेस 
                        नेपाल" को स्थापना गर्ने संकल्प गर्नुभयो। यस उद्देश्य अनुरूप पशुपतिनाथ 
                        क्षेत्रअन्तर्गत भुवनेश्वरी मन्दिर नजिकै पहिलो कार्यालय स्थापना गरी ई.सं. २०१५ देखि 
                        सत्साहित्य विक्री र वितरण कार्य शुभारम्भ गरियो। ई.सं. २०१६ मा "गीताप्रेस पुस्तक 
                        बिक्री केन्द्र नेपाल" को नाममा विधिवत रूपमा दर्ता भयो। यस संस्थाको उद्देश्य नेपालका 
                        दुर्गम भू–भागमा गीता, रामायण, पुराण, इत्यादी सत्साहित्यको प्रचारप्रसार गरी वैदिक 
                        संस्कारयुक्त सुसंस्कृत समाजको निर्माण गर्नु, युवापुस्तामा नैतिक चेतना फैलाउनु र 
                        सनातन धर्मको मूल मर्मको उज्यालो फैलाउनु हो। गीताप्रेस नेपाल कुनै व्यावसायिक 
                        संस्था नभई निःस्वार्थ सेवाभाव, धर्म, संस्कार र आध्यात्मिक चेतनाको वाहकको रूपमा 
                        समर्पित संस्था हो।</p>
                </b>
            </div>
        </div>
        <div class="col-md-6 d-flex justify-content-center">
            <div class="image-container-first align-self-center">
                <img src="{{ dynamicAsset('public/landing/images/about-second.jpg') }}" alt="Event Image">
            </div>
        </div>
    </div>
</div>

<div class="divider-with-text my-4">
    <span>
        हाम्रो उद्देश्य
    </span>
</div>
<style>
    .custom-card {
        background-color: #ffffff;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    .image-container-second {
        position: relative;
    }

    .image-container-second img {
        border-radius: 8px;
        z-index: 1;
        position: relative;
    }

    .overlay-shape {
        position: absolute;
        background-color: #f4b183;
        width: 100%;
        height: 100%;
        bottom: 10px;
        left: -10px;
        z-index: 0;
        border-radius: 8px;
    }

    .content h3 {
        color: #e65100;
        font-size: 1.5rem;
        font-weight: bold;
    }

    .content p {
        line-height: 1.6;
        font-size: 18px;
        font-weight: bold;
        text-align: justify;
    }

    .text-orange {
        color: #e65100;
    }

    .highlight {
        font-weight: bold;
        color: #e65100;
    }
</style>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="custom-card p-4">
                <div class="row">
                    <div class="col-md-5 position-relative">
                        <div class="image-container-second">
                            <img src="{{ dynamicAsset('public/landing/images/about-third.jpeg') }}" alt="Event Image" class="img-fluid">
                            <div class="overlay-shape"></div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="content">
                            <h3 class="text-orange text-center">॥ घर-घर गीता, हाम्रो अभियान ॥<br>॥ गीता पढौं, पढाऔं, जीवनमा उतारौं ॥</h3>
                            <p>
                                हामी सनातन धर्मका शाश्वत सिद्धान्तहरूको प्रचार–प्रसार गर्दै मानव 
                                जीवनको समुन्नति, नैतिक उत्थान तथा समाजमा शान्ति, सद्भाव र 
                                धार्मिक चेतनाको विस्तार गर्ने महान लक्ष्यमा समर्पित छौं। भगवद्गीता, 
                                रामायण, उपनिषद्, पुराण, सन्तवाणी र आध्यात्मिक सत्साहित्यहरूलाई 
                                सरल भाषामा, सुलभ मूल्यमा नेपाली समाजका सबै वर्गसम्म पुर्‍याउनु नै 
                                हाम्रो मूल उद्देश्य हो। हामी प्रत्येक घरमा धर्म, सेवा र संस्कारको ज्योति 
                                प्रज्वलित गर्न चाहन्छौं जसले सम्पूर्ण मानवजातिलाई आत्मिक रूपले समृद्ध 
                                बनाउँदै सच्चा जीवन मार्गतर्फ अग्रसर गराओस्। हाम्रो अभियान नाफारहित, 
                                सेवामूलक र पूर्ण रूपले सनातन धर्मप्रति समर्पित छ।
                            </p>
                            <h3 class="highlight mt-3 text-center">
                                भक्त्या जातं धर्मे निष्ठितम्॥<br> सनातने सत्ये गाढं स्थितम्॥
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="divider-with-text my-4">
    <span>
        गीताप्रेस गोरखपुरको विषयमा जानकारी
    </span>
</div>

<style>
    .main-content-third {
        color: #ffffff;
        border-radius: 80px 0 80px 0 !important;
        padding: 6%;
        text-align: justify;
        background: linear-gradient(180deg, #f8b400 10%, #e65100 60%);
    }

    .image-container-third {
        border-radius: 5px;
        padding: 5px;
    }

    .image-container-third img {
        width: 100%;
        border-radius: 30px;
    }
</style>
<div class="container my-4">
    <div class="row my-4 d-flex align-items-center">
        <div class="col-md-7 main-content-third">
            <h3 class="fw-bold mb-3 text-center" style="line-height: 1.5; word-spacing: 2px;"> विश्वकै सबैभन्दा ठूलो हिन्दू धार्मिक ग्रन्थ प्रकाशक - गीताप्रेस गोरखपुर</h3>
            <p class="lead mb-0" style="line-height: 1.6;text-align:justify;">
                गीताप्रेस सन् १९२३ (वि.सं. १९८०) मा जयदयाल गोयन्दकाजी द्वारा भारतको उत्तर प्रदेश राज्यको 
                गोरखपुर शहरमा स्थापना गरिएको विश्वकै सबैभन्दा ठूलो धार्मिक साहित्य प्रकाशन संस्था हो। यसको 
                मुख्य उद्देश्य हिन्दू धर्मका मूलग्रन्थहरू — श्रीमद्भगवद्गीता, रामचरितमानस, उपनिषद्, पुराण, वेदान्त 
                दर्शन र सन्त वाणीजस्ता सत्साहित्यलाई सरल भाषामा, न्यून मूल्यमा र निःस्वार्थ सेवाभावका साथ 
                जन–जनसम्म पुर्‍याउनु हो। गीताप्रेसले हालसम्म ९०० भन्दा बढी धार्मिक, नैतिक र आध्यात्मिक ग्रन्थहरू 
                नेपाली लगायत १५ भन्दा बढी भाषाहरूमा प्रकाशित गरिसकेको छ । सन १९२७ देखि प्रकाशित 
                "कल्याण" मासिक पत्रिका हिन्दू धर्म र संस्कृति सम्बन्धी विश्वकै सर्वाधिक बिक्री हुने पत्रिकामध्ये एक हो। 
                गीताप्रेसको अभिलेखागारमा ३५०० भन्दा बढी पाण्डुलिपीहरू संग्रहित छन्। गीताप्रेस व्यावसायिक लाभमा 
                आधारित संस्था होइन, यसको सबै काम सेवा र धर्मप्रचारका लागि समर्पित छ। यस संस्थाले कुनै पनि 
                प्रकारको अनुदान लिँदैन, न त पुस्तकमा कुनै विज्ञापन नै प्रकाशित गर्छ। यस संस्थाको संचालन गीताप्रेस गोरखपुरको 
                न्यासी परिषद् (ट्रस्ट बोर्ड) द्वारा गरिन्छ। प्रेसको घाटा संस्था अन्तर्गतका अन्य सेवाप्रदायक निकायहरुको 
                आयश्रोतबाट परिपुर्ती गरिन्छ वा ट्रस्ट बोर्डका सदस्यहरुबाट परिपुर्ती हुन्छ।  
            </p>

        </div>
        <div class="col-md-5 d-flex justify-content-center">
            <div class="image-container-third align-self-center">
                <img src="{{ dynamicAsset('public/landing/images/about/gitapressgorakhpurlogo.png') }}" alt="Event Image">
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-8 position-relative">
                    <div class="image-container-second">
                        <img src="{{ dynamicAsset('public/landing/images/about/gitapressgorakhpurgate.jpg') }}" alt="Event Image" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="image-container-second">
                        <img src="{{ dynamicAsset('public/landing/images/about/gitapressgorakhpur.png') }}" alt="Event Image" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection