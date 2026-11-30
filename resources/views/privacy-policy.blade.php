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
            <h1>Privacy Policy</h1>
        </div>
    </section>
    
<div class="container mt-4">
  <h1>Privacy Policy of Gitapress Nepal</h1>
  <p><strong>Effective Date:</strong> June 5, 2025<br>
     <strong>Last Updated:</strong> June 5, 2025</p>

  <section>
    <p>Welcome to Gitapress Nepal, the first official international branch of Gita Press, Gorakhpur (India), now operating in Nepal. We are committed to promoting the values of Sanatan Dharma by providing authentic spiritual and religious literature published by Gita Press. This Privacy Policy outlines how we handle information when you use our mobile application.</p>
    <p>By using the Gitapress Nepal app, you agree to this Privacy Policy.</p>
  </section>

  <section>
    <h2>1. Who We Are</h2>
    <p>Gitapress Nepal is the first formally established international branch of Gita Press, Gorakhpur, dedicated to preserving and distributing the pure teachings of Sanatan Dharma. Our mission is to deliver sacred scriptures and religious texts to readers in Nepal and beyond, using digital platforms while strictly maintaining the spiritual integrity and authenticity of the original publications.</p>
  </section>

  <section>
    <h2>2. What Information We Collect</h2>
    <h3>a. Non-Personal Information</h3>
    <ul>
      <li>Device model, type, and OS version</li>
      <li>App version used</li>
      <li>Anonymous usage analytics (e.g., which books are opened more often)</li>
      <li>Crash logs or error reports</li>
      <li>Language and region preferences</li>
    </ul>
    <p><em>Note: No information is collected that identifies you personally.</em></p>

    <h3>b. No Personal or Sensitive Data</h3>
    <ul>
      <li>Your name, email, phone number, or address</li>
      <li>Location (GPS) data</li>
      <li>Payment or financial information</li>
      <li>Media, contacts, or personal files</li>
      <li>Login credentials or account data</li>
    </ul>
  </section>

  <section>
    <h2>3. How We Use the Information</h2>
    <ul>
      <li>Ensure technical functionality of the app</li>
      <li>Improve usability and reading experience</li>
      <li>Identify and fix bugs or performance issues</li>
      <li>Understand general app usage patterns (non-personal)</li>
    </ul>
    <p>We do not use any data for advertising, profiling, or marketing.</p>
  </section>

  <section>
    <h2>4. Third-Party Services</h2>
    <p>Currently, we do not use any third-party services, such as ad networks, analytics tools, or plugins. All features and content are self-contained and directly managed by Gitapress Nepal.</p>
    <p>If we integrate any third-party services in the future (for example, for performance monitoring), users will be notified and this policy will be updated accordingly.</p>
  </section>

  <section>
    <h2>5. Data Sharing & Disclosure</h2>
    <p>Your data is never sold, shared, or disclosed to any third party.</p>
    <ul>
      <li>We do not display third-party ads</li>
      <li>We do not link to external content</li>
      <li>We do not share usage data with advertisers or partners</li>
    </ul>
    <p>All content is published by Gita Press, Gorakhpur, and provided digitally through Gitapress Nepal only.</p>
  </section>

  <section>
    <h2>6. Data Retention</h2>
    <p>We do not retain any personal data.<br>
    Non-personal data like crash reports and usage logs may be stored temporarily (up to 90 days) for technical purposes.</p>
  </section>

  <section>
    <h2>7. Your Rights</h2>
    <ul>
      <li>You may uninstall the app to stop all data collection</li>
      <li>You may contact us with questions regarding your data privacy</li>
      <li>You may request clarification on how anonymous data is handled</li>
    </ul>
  </section>

  <section>
    <h2>8. Children’s Privacy</h2>
    <p>This app is suitable for all age groups and does not collect personal data from users, including children under 13. If any information is mistakenly collected, we will delete it immediately upon notification.</p>
  </section>

  <section>
    <h2>9. Security Measures</h2>
    <p>We follow basic technical and organizational security practices, including:</p>
    <ul>
      <li>HTTPS-secured content delivery</li>
      <li>Frequent security updates and app patches</li>
      <li>Server-side protection for internal usage logs</li>
    </ul>
    <p>While no digital platform can be 100% secure, we take appropriate steps to safeguard what limited data we collect.</p>
  </section>

  <section>
    <h2>10. Internet Requirement</h2>
    <p>Please note:</p>
    <ul>
      <li>An active internet connection is required to read and access books</li>
      <li>The app does not support offline reading</li>
    </ul>
  </section>

  <section>
    <h2>11. Changes to This Privacy Policy</h2>
    <p>We may update this Privacy Policy from time to time. If we do, we will notify users via the app or website. The updated policy will take effect once posted.</p>
  </section>

  <section>
    <h2>12. Contact Information</h2>
    <p>If you have any questions or concerns regarding this Privacy Policy or our practices, please contact us:</p>
    <ul>
      <li><strong>Gitapress Nepal</strong></li>
      <li>📧 Email: <a href="mailto:gitapress.nepal@gmail.com">gitapress.nepal@gmail.com</a></li>
      <li>📍 Office Address: P84X+J3G, Pashupatinath Marg, Kathmandu, Nepal</li>
      <li>📞 Phone: 9841234567</li>
    </ul>
  </section>
</div>

@endsection