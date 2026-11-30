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
            <h1>गीताप्रेस पुस्तक बिक्री केन्द्र नेपाल</h1>
        </div>
    </section>
    
    <div class="divider-with-text my-4">
        <span>
            गीताप्रेस पुस्तक बिक्री केन्द्र नेपालको स्थापना: बि.सं.२०७३ (ई.सं. २०१६)
        </span>
    </div>

    <style>

    .main-content {
        font-size: 20px;
        line-height: 1.8;
        text-align: justify;
    }

    .image-container-first {
        border-radius: 5px;
        padding: 5px;
    }

    .image-container-first img {
        width: 100%;
        border-radius: 30px;
    }

</style>
<div class="container my-4">
    <div class="row my-4">
        <div class="col-md-6 d-flex justify-content-center">
            <div class="image-container-first align-self-center">
                <img src="{{ dynamicAsset('public/landing/images/about-second.jpg') }}" alt="Event Image">
            </div>
        </div>
        <div class="col-md-6">
            <div class="main-content">
                <b>
                    <p>
                        भगवान श्री पशुपतिनाथको असीम कृपाले नेपालमा पहिलो पटक गीताप्रेस 
                        गोरखपुरको अन्तर्राष्ट्रिय शाखाको रूपमा "गीताप्रेस पुस्तक बिक्री केन्द्र नेपाल" स्थापना भएको 
                        हो। यस केन्द्रको पूर्ण व्यवस्थापनको जिम्मेवारी श्री जय किसन सारडा ज्यूले लिनु भयो, जसले 
                        यस संस्थाको संस्थापक अध्यक्षको रूपमा सेवा प्रारम्भ गर्नुभयो। वि.सं. २०७३ साल जेष्ठ २७ 
                        गते (ई.सं. २०१६ जुन ९, गुरुवार)का दिन गीताप्रेस गोरखपुरका ट्रस्टी स्व विष्णु प्रसाद चन्दगोथियाजी बाट 
                        पूजा-अर्चना गरी वि.सं. २०७३ साल जेष्ठ २९ गते (ई.सं. २०१६ जुन ११, शनिबार) का दिन, काठमाडौंको माधवराज सुमार्गी स्मृति भवन, 
                        वनकालीमा आयोजित विशेष समारोहमा यस केन्द्रको विधिवत समुद्घाटन सम्पन्न भयो। समुद्घाटन 
                        समारोहमा पशुपति क्षेत्र विकास कोषका तत्कालीन सदस्य–सचिव डा. गोविन्द टण्डन, गीताप्रेस 
                        गोरखपुरका प्रवन्ध न्यासी श्री विष्णु प्रसाद चाँदगोठिया, श्री देवीदयाल अग्रवाल, श्री नारायण अजितसरिया, बोर्ड सदस्य 
                        श्री राम नारायण चाण्डक, गीता प्रेसका महाप्रबन्धक डा. लालमणि तिवारी तथा धर्मनिष्ठ हजारौं श्रद्धालुज्यूहरूको साक्षात्कारमा केन्द्र सञ्चालनमा ल्याइएको हो। 
                        गीताप्रेस पुस्तक बिक्री केन्द्र नेपालको स्थापना नेपालको धार्मिक, नैतिक र आध्यात्मिक चेतनाको 
                        विकासमा एक ऐतिहासिक पाइला हो, जसले देशभर वैदिक सनातन धर्मका ग्रन्थहरू सरल भाषामा 
                        सुलभ मूल्यमा पु-याउने माध्यम तयार गरेको छ।

                    </p>
                    <p>विगत १० वर्षको अवधिमा गीता प्रेस गोरखपुरको सहयोगमा ६० भन्दा बढी पुस्तकहरू नेपाली भाषामा 
                        अनुवाद भइसकेका छन्। अनुवादित ग्रन्थहरूमा रामायण, श्रीमद्भगवद्गीता, श्रीमद्भागवत महापुराण, विष्णुपुराण, 
                        शिवपुराण, श्रीदेवीभागवत महापुराण, मत्स्यपुराण, लिंगपुराण तथा षड्दर्शनसँग सम्बन्धित अनेकौं पुस्तकहरू 
                        नेपाली भाषामा उपलब्ध छन्। भविष्यमा पनि नेपाली अनुवाद कार्यलाई निरन्तरता दिइनेछ।</p>
                    
                            <h3 class="highlight mt-3 text-center">
                                "गीता प्रचार हाम्रो धर्म हो, सेवा हाम्रो कर्म हो।"
                            </h3>
                </b>
            </div>
        </div>
    </div>
</div>

<div class="container my-4">
    <div class="row my-4">
        <div class="col-md-12">
            <div class="image-container-first">
                <img src="{{ dynamicAsset('public/landing/images/pustak-bikri-kendra.jpeg') }}" alt="Event Image">
            </div>
        </div>
    </div>
</div>

@endsection