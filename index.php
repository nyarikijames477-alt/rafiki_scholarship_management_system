<?php
require_once __DIR__ . '/includes/functions.php';

// If already logged in, send them straight to the dashboard
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$body_class = 'bg-main';
$show_admin_link = true;
$page_title = 'Home';
include __DIR__ . '/includes/header.php';
?>

<section class="hero hero-split">
    <img src="images/11.jpg" alt="Rafiki Scholars" class="hero-img">
    <div class="hero-content">
        <h1>Rafiki Foundation Scholarship Program</h1>
        <p>Apply for the Rafiki Foundation scholarship online. Create your account, complete your application, upload your documents, and track your application status &mdash; all in one place.</p>
        <div class="hero-actions">
            <a href="register.php" class="btn">Create Account</a>
            <a href="login.php" class="btn btn-outline">Applicant Login</a>
        </div>
    </div>
</section>

<section class="info-block" style="max-width:820px;">
    <h2>How it works</h2>
    <p class="subtitle">Three simple steps to apply.</p>
    <div class="dashboard-grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
        <div class="stat-card">
            <h3>1. Register</h3>
            <p>Create your applicant account with your name and email address.</p>
        </div>
        <div class="stat-card">
            <h3>2. Apply</h3>
            <p>Fill in the application form and upload the required documents.</p>
        </div>
        <div class="stat-card">
            <h3>3. Track</h3>
            <p>Log in anytime to see your status and receive updates.</p>
        </div>
    </div>
</section>

<!-- ============ ABOUT US ============ -->
<section class="info-block">
    <h2>About Us</h2>
    <p>
        The Rafiki Scholarship Programme is an initiative dedicated to promoting access
        to education by supporting students who face financial challenges in pursuing 
        their academic goals. We believe that every student deserves an opportunity to
        learn, grow, and achieve their full potential, regardless of their background 
        or financial circumstances. Through our commitment to education, we aim to 
        create opportunities that inspire hope and encourage academic excellence.
    </p>
    <p>
        Our programme seeks to identify and support deserving students by providing 
        scholarship opportunities that help reduce the financial burden of education.
        We recognise the importance of education in transforming lives, strengthening 
        communities, and building a brighter future. By encouraging students to pursue 
        their studies with confidence, we hope to contribute to the development of 
        responsible, skilled, and empowered individuals who can make a positive 
        difference in society.
    </p>
    <p>
       At Rafiki Scholarship Programme, we welcome interested students to explore our 
       opportunities and apply for consideration. We are committed to maintaining a
       fair, transparent, and accessible application process that enables applicants to
       submit their information and supporting documents conveniently. Through our
       scholarship management system, we aim to simplify applications, improve 
       communication, and ensure that every applicant can follow the progress of their application with ease.
    </p>
</section>

<!-- ============ OUR MISSION ============ -->
<section class="info-block">
    <h2>Our Mission</h2>
    <p>
        Our mission is to promote access to quality education by providing scholarship
        opportunities to students facing financial challenges. We are committed to
        empowering deserving learners through educational support, encouraging academic
        excellence, and creating equal opportunities for students to pursue their dreams.
        Through a transparent, fair, and accessible scholarship process, we aim to reduce
        financial barriers, nurture potential, and contribute to building a brighter
        future for individuals and their communities.
    </p>
</section>

<!-- ============ SCHOLARSHIP INFORMATION ============ -->
<section class="info-block">
    <h2>Scholarship Information</h2>
    <p>
        The Rafiki Scholarship Programme is committed to supporting students who
        demonstrate a genuine need for financial assistance in pursuing their education.
        We believe that financial challenges should not prevent deserving learners from
        accessing educational opportunities and working towards their academic goals.
        Our scholarship programme aims to provide support that encourages students to
        remain focused on their studies and build a brighter future.
    </p>

    <h3>Who Can Apply?</h3>
    <p>
        The programme welcomes applications from students who are interested in receiving
        educational support. Applicants are encouraged to provide accurate information
        about their academic background, financial circumstances, and educational needs.
        All applications will be considered according to the programme's established
        eligibility requirements and selection criteria.
    </p>

    <h3>What Does the Scholarship Offer?</h3>
    <p>
        Scholarship assistance may help reduce the financial burden associated with
        education, depending on the programme's available resources and approved support.
        The specific benefits, amount of assistance, and duration of support will be
        communicated to applicants through the official scholarship programme.
    </p>

    <p><strong>
        We encourage all interested students to explore the programme and apply for
        consideration. Your educational journey matters, and the Rafiki Scholarship
        Programme is here to help you pursue your aspirations.
    </strong></p>
</section>

<!-- ============ VISIT US / CONTACT US ============ -->
<section class="info-block">
    <h2>Where We're Located</h2>
    <p>Our main offices are located in:</p>
    <ul class="contact-list">
        <li>Juja, Kiambu County</li>
        <li>City House, Tom Mboya Street, Nairobi</li>
        <li>Ukunda, Kwale County inside The GATEMALL</li>
    </ul>

    <h2>Contact Us</h2>
    <p>Need more feedback? Reach us through:</p>
    <p class="contact-phone">&#9742; 0114 944 882 &nbsp;/&nbsp; 0772 591 112</p>

    <p>Learn more about us on our social pages:</p>
    <div class="social-icons">
        <a href="https://www.tiktok.com/@Rafikischolarships" target="_blank" rel="noopener" aria-label="TikTok" title="TikTok" style="color:#000;background:rgba(255,255,255,.92);">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
        </a>
        <a href="https://www.instagram.com/Rafiki.foundation/" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram" style="color:#E1306C;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5" ry="5"/><path d="M16.5 7.5h.01"/><circle cx="12" cy="12" r="3.5"/></svg>
        </a>
        <a href="https://twitter.com/Rafikischolarshipprogramme" target="_blank" rel="noopener" aria-label="Twitter" title="Twitter" style="color:#ffffff;">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/></svg>
        </a>
        <a href="https://www.facebook.com/Rfoundation254" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook" style="color:#1877F2;">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        </a>
        <a href="https://t.me/Rafikiprogram" target="_blank" rel="noopener" aria-label="Telegram" title="Telegram" style="color:#229ED9;">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
        </a>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
