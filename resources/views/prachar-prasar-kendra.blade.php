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
            <h1>गीताप्रेस पुस्तक प्रचार प्रसार केन्द्र नेपाल</h1>
        </div>
    </section>
    
    <div class="divider-with-text my-4">
        <span>
            गीताप्रेस पुस्तक प्रचार प्रसार केन्द्र नेपालको अवधारणा<br> स्थापना: बि.सं.२०७९ (ई.सं. २०२२)
        </span>
    </div>

        <style>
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

        .header-text {
            text-align: center;
        }
    }
</style>
<div class="container my-4">
    <div class="row my-4">
        <div class="col-md-6">
            <div class="image-container-first">
                <img src="{{ dynamicAsset('public/landing/images/pracharprasar1.jpg') }}" alt="Event Image">
            </div>
        </div>
        <div class="col-md-6">
            <div class="main-content">
                <b>
                    <div class="header-text">
                    <p>
                        गीता सुगीता कर्तव्या किमन्यै: शास्त्रविस्तरै: । <br> 
                        या स्वयं पद्मनाभस्य मुखपद्माद्विनिःसृता ।।
                    </p>
                    </div>

                    <p>(भावार्थ: श्रीमद्भगवद्गीता स्वयं भगवान् विष्णुको मुखारविन्दबाट प्रकट भएको ज्ञान हो — यसको 
                        सुयोग्य अध्ययन गर्नु नै मुख्य कर्तव्य हो, अन्य शास्त्रहरूको विस्तार आवश्यक छैन।)</p>

                </b>
            </div>
        </div>
    </div>
</div>

<div class="container my-4">
    <div class="row my-4">
        <div class="col-md-6">
            <div class="main-content">
                <b>
                    <p>यही आध्यात्मिक भावनाबाट प्रेरित भई सनातन धर्म संस्कृतिको संरक्षण तथा संस्कृत भाषाको 
                        मूल मर्मलाई नेपाली जनसमुदायसम्म पुर्‍याउने उद्देश्यका साथ वि.सं. २०७३ (ई.सं. २०१६) मा 
                        "गीताप्रेस पुस्तक प्रचार प्रसार केन्द्र नेपाल" को स्थापना गरिएको हो। यस संस्थाले शहरदेखि दुर्गम 
                        गाउँसम्म गीताप्रेस गोरखपुरबाट प्रकाशित सत्साहित्यहरूलाई सरल नेपाली भाषामा, सस्तो मूल्यमा, र 
                        अनुदानित वितरणको माध्यमबाट प्रचार प्रसार गर्दै आएको छ। ई.सं. २०२२ मा संस्थागत रूपमा दर्ता भई 
                        काम सुरु गरिएको यस केन्द्रले, काठमाडौंको गीताप्रेस पुस्तक बिक्री केन्द्रको व्यवस्थापनमा, पशुपतिनाथ 
                        मन्दिर क्षेत्रमै पहिलोपटक श्रीगीता जयन्ती महोत्सव आयोजना गरी, नेपाली भाषामा सरल गीता प्रकाशित 
                        गरी हजारौं विद्यार्थीहरूलाई निःशुल्क वितरण गरेको ऐतिहासिक कार्य सम्पन्न गर्यो।
                    </p>
                </b>
            </div>
        </div>
        <div class="col-md-6">
            <div class="image-container-first">
                <img src="{{ dynamicAsset('public/landing/images/pracharprasar2.jpg') }}" alt="Event Image">
            </div>
        </div>
    </div>
</div>

<div class="container my-4">
    <div class="row my-4">
        <div class="col-md-6">
            <div class="image-container-first">
                <img src="{{ dynamicAsset('public/landing/images/pracharprasar3.jpg') }}" alt="Event Image">
            </div>
        </div>
        <div class="col-md-6">
            <div class="main-content">
                <b>
                    <p>
                        यस अभियान अन्तर्गत डा. वासुदेवकृष्ण शास्त्रीज्यूको संयोजकत्वमा “घर–घर गीता — हाम्रो 
                        अभियान” कार्यक्रमको घोषणा गरिएको छ, जसअनुसार नेपालका विभिन्न विद्यालयहरू, गुरुकुलहरू 
                        र नेपालीभाषी समुदायमा सरल गीता वितरण भइरहेको छ। यो सेवा कार्य हाल नेपालमा मात्र नभई 
                        रोजगारीका सिलसिलामा विदेशमा रहेका नेपालीहरूसम्म पनि फैलिएको छ। गीताप्रेस गोरखपुरले 
                        नेपाली अनुवादमा दिएको सहयोगले यस अभियानलाई अझ प्रभावकारी बनाएको छ। संस्थाको उद्देश्य 
                        सनातन धर्मलाई बालबालिकादेखि युवासम्म रोप्नु हो, त्यसैले बोर्डिङ स्कुल, सामुदायिक विद्यालय 
                        आदिमा पनि पुस्तक वितरणको लक्ष्यका साथ कार्य भइरहेको छ।
                    </p>
                    <p>
                       गीताप्रेस गोरखपुरको अन्तर्राष्ट्रिय शाखाका रूपमा यो संस्था नेपाली सनातन धर्मको 
                       संरक्षणमा थपिएको बलियो आधारशिला हो र यसले भविष्यमा अर्को शताब्दीसम्म 
                       गीता प्रचार कार्यलाई निरन्तरता दिने संकल्प लिएको छ। यस संस्थामा अधिकतम २१ 
                       जना ट्रस्टी रहनेछन् भने सहयोगी कार्यदल सदस्यहरू असीमित हुन सक्ने प्रावधान रहेको छ।
                    </p>
                </b>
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
    
    .content li {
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
                            <img src="{{ dynamicAsset('public/landing/images/pracharprasar4.jpg') }}" alt="Event Image" class="img-fluid">
                            <div class="overlay-shape"></div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="content">
                            <h3 class="text-orange text-center"> <b>
                                हाम्रो मूल उद्देश्य श्रीमद्भगवद्गीताको शाश्वत ज्ञानमार्फत नेपाली समाजमा बाल्य 
                                अवस्थाबाटै संस्कृत भाषाको अध्ययन, अभ्यास र जीवनपयोगी धर्मदर्शनको विस्तार 
                                गर्नु हो। सनातन संस्कृतिको संरक्षण गर्दै, नेपालभर गीता चेतनाको जागरण गर्ने 
                                हाम्रो अभियान निम्नलिखित मार्गदर्शनमा आधारित छ:</b>
                            </h3>
                            <h4 class="highlight mt-3 text-center">
                                तद्विद्धि प्रणिपातेन परिप्रश्नेन सेवया। <br>  उपदेक्ष्यन्ति ते ज्ञानं ज्ञानिनस्तत्त्वद र्शिनः॥
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="content">
                            <p>
                                <ul>
                                <li>🕉 बाल्य अवस्थाबाटै संस्कृत भाषा सिकाउने, पढाउने र पढ्ने संस्कृतिको विकास — श्रीमद्भगवद्गीताको सरल अध्ययनबाट।</li>
                                <li>📚 विभिन्न विद्यालय, पाठशाला तथा स्थानिय तहमा गीता प्रचार–प्रसार र पुस्तक निःशुल्क वितरण कार्यको निरन्तरता।</li>
                                <li>🌄 पूर्व मेचिदेखि पश्चिम महाकालीसम्म गीता जयन्तीको अवसरमा गीतासिकाइ तथा प्रशिक्षण कार्यक्रमहरूको आयोजना।</li>
                                <li>🪔 सुसंस्कृत, सुसंस्कारित, समुन्नत सनातन समाजको निर्माणमा योगदान पुर्‍याउने।</li>
                                <li>🧘 Zoom, WhatsApp र प्रत्यक्ष कक्षाको माध्यमबाट ‘गीता परिवार नेपाल’द्वारा शुद्ध संस्कृत भाषामा पठन–पाठन गराई जीवनमा गीताको अमृतज्ञान उतार्न प्रेरणा प्रदान गर्ने।</li>
                                <li>🏛 गीता भवन निर्माण गर्दै मोबाइल गाडीमार्फत नेपालका दुर्गम भेगहरूमा निःशुल्क पुस्तक वितरण प्रणाली विकास गर्ने।</li>
                                <li>🏫 संस्कृति र संस्कृत भाषाको संरक्षण तथा प्रवर्द्धनका लागि गुरुकुल सञ्चालन गर्ने।</li>
                                <li>💰 गीताप्रेमी दाताहरू, ट्रस्ट, संघ–संस्था तथा सदस्यहरूको स्वेच्छिक योगदानमा आधारित अक्षयकोष स्थापना, जसको व्याज रकम प्रचार–प्रसार र निःशुल्क पुस्तक वितरणमा प्रयोग गरिनेछ।</li>
                                <li>🚐 सवारी साधनद्वारा प्रचार अभियान सञ्चालन गर्न आम साधारण सदस्य, भक्तजनहरूसँग सहयोग संकलन गर्ने।</li>
                                <li>📦 प्राप्त सहयोगको १००% गीताप्रेस गोरखपुरका पुस्तकमा खर्च गरिने र ती पुस्तकहरू निःशुल्क वितरण गरिने हाम्रो स्पष्ट प्रतिबद्धता रहनेछ।</li>
                                </ul>
                            </p>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>

<div class="divider-with-text my-4">
    <span>
        गीताप्रेस पुस्तक प्रचार प्रसार केन्द्र <br> नेपालको विशेष अनुरोध
    </span>
</div>

<style>
    .orange-box {
        background-color: #f8c6a0;
        padding: 15px;
        border-radius: 5px;
        margin-top: 0px;
        max-width: 500px;
    }

    .gray-box {
        background-color: #f7f7f7;
        padding: 30px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .title-text {
        color: #e4572e;
        font-weight: bold;
        text-align: center;
    }

    .sub-title {
        text-align: center;
        color: #e4572e;
        font-weight: bold;
    }

    .gray-content-wrapper {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .gray-text {
        flex: 1;
        min-width: 200px;
    }
    @media (max-width: 768px) {
    .gray-text {
        order: 1;
        width: 100%;
    }
    .orange-box {
        order: 2;
        width: 100%;
    }
}
</style>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <p class="title-text" style="font-size:18px"><b>
                दातव्यमिति यद्दानं दीयतेऽनु पकारिणे।<br> 
                देशे काले च पात्रे च तद्दानं सात्त्विकं स्मृतम्॥
            </b></p>
        </div>

        <div class="col-md-12">
            <div class="gray-box">
                <div class="gray-content-wrapper">
                    <!-- Left-aligned text -->
                    <div class="col-sm-6 gray-text content">
                        <p>
                            स्वेच्छिक रूपमा पुस्तक दान गर्ने इच्छुक महानुभावहरूले पशुपतिनाथ मन्दिर परिसर 
                            वनकाली स्थित सुमार्गी भवनमा रहेको गीताप्रेस पुस्तक बिक्री केन्द्रबाट भारतमै रहेको 
                            मूल्यमा पुस्तकहरू खरिद गरी आफैंले वा हाम्रो सहयोगमा वितरण गर्न सक्नु हुन्छ । 
                            स्वेच्छिक रुपमा यस पुनित कार्यमा सहभागी हुन इच्छुक धर्मानुरागी महानुभावहरूले संस्थाको 
                            नेपाल एसबिआई बैंक लिमिटेडको गौशाला शाखामा रहेको खातामा रकम जम्मा गराउन सक्नु हुन्छ ।
                        </p>
                    </div>

                    <!-- Right-aligned orange box -->
                    <div class="col-sm-6 orange-box text-center content">
                        <p>
                            गीताप्रेस पुस्तक प्रचार प्रसार केन्द्र <br>
                            नेपाल एस.बि.आई. बैंक लिमिटेड <br>
                            खाता नं. 21725240200384
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="divider-with-text my-4">
    <span>
        प्रस्तावित गीता भवनको अवधारणा
    </span>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-6 position-relative d-flex justify-content-center">
                    <div class="image-container-second align-self-center">
                        <img src="{{ dynamicAsset('public/landing/images/about/geetabhawan.jpg') }}" alt="Event Image" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="content">                            

                            <h3 class="highlight mt-3 text-center">
                                गीता भवन ज्ञान, संस्कार र सनातन धर्मप्रतिको समर्पणको प्रतीक हो।
                            </h3>
                        <p>
                            गीताप्रेस नेपाल, गीताप्रेस गोरखपुरको एक अन्तर्राष्ट्रिय शाखाको रूपमा स्थापना भएदेखि 
                            नै यसले गीताप्रेसका मूल सिद्धान्तहरूलाई आत्मसात् गर्दै प्रत्येक कार्यमा निष्ठा र नियमको 
                            पालना गर्दै आइरहेको छ। कार्यको गति जे भए पनि, प्रत्येक प्रयास धर्म, नीति र संस्कारमा 
                            आधारित हुने भन्ने अटल नीतिमा संस्था स्थिर छ। यही आध्यात्मिक निष्ठाको निरन्तरतासाथ अब 
                            गीताप्रेस नेपालले बनारसस्थित गीता प्रेसको निजी भावनाको अनुरूप पशुपति क्षेत्र आसपास नेपालमै 
                            एक "गीता भवन" निर्माणको योजना अगाडि सारेको छ। यस भवनको मुख्य उद्देश्य गीताप्रेस 
                            गोरखपुरका सत्साहित्यहरुको थोक तथा खुद्रा विक्री केन्द्र स्थापना गर्नु, पुस्तक गोदाम तथा वितरण 
                            कार्यालय बनाउनु, मोबाइल गाडीबाट देशभर प्रचार-प्रसारको तयारी गर्नु र भविष्यमा अनलाइन 
                            प्रणालीमार्फत पुस्तक वितरणको दीर्घकालीन योजना कार्यान्वयन गर्नु हो। यस उद्देश्यलाई मूर्तरूप 
                            दिन हाल पाँच सदस्यीय गीताप्रेस पुस्तक प्रचार-प्रसार केन्द्र नेपाललाई (गीताप्रेस नेपाल) विस्तार गरी अधिकतम २१ जना ट्रस्टी सम्म 
                            पु-याउने निर्णय गरिएको छ। साथै, गीता भवन निर्माणको प्रक्रिया अन्तर्गत सदस्य समावेश 
                            प्रक्रिया अगाडि बढाइँदैछ र उपयुक्त १५०० वर्गफुट क्षेत्रफल बराबरको जग्गा खोजी कार्य पनि 
                            जारी छ। विशेष कुरा के हो भने—जुन दाता महानुभावले गीता भवनका लागि जग्गा दान गर्नुहुनेछ, 
                            उहाँका लागि एक विशिष्ट ट्रस्टी सीट आरक्षित राखिने निर्णय गरिएको छ, जसले संस्थामा उहाँको 
                            योगदानको कदर हुने सुनिश्चित गर्छ।
                        </p>
                        
                        <h3 class="text-orange text-center">॥ गीता जीवनको मूल ज्ञान हो, यसलाई घर–घर पुर्‍याउनु हाम्रो संकल्प हो ॥</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection