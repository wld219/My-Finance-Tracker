<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../components/layout.php';

// Start output buffering to capture the content
ob_start();
?>

<div class="page-container">
    <div class="about-content">
        <div class="about-hero">
            <h1>About My Budget Tracker</h1>
            <p class="lead">Empowering individuals and families to take control of their financial future through intelligent budget management.</p>
        </div>
        
        <div class="about-sections">
            <section class="about-section">
                <div class="section-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h2>Our Mission</h2>
                <p>We believe that everyone deserves financial clarity and control. Our mission is to provide a simple yet powerful tool that helps people understand their spending patterns, set realistic budgets, and achieve their financial goals. Whether you're saving for a house, paying off debt, or just trying to make ends meet, we're here to support your journey.</p>
            </section>
            
            <section class="about-section">
                <div class="section-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h2>Our Story</h2>
                <p>My Budget Tracker was born from a personal need to understand where money was going each month. What started as a simple spreadsheet evolved into a comprehensive platform that has helped thousands of users gain control over their finances. We understand that managing money can be stressful, so we've designed our tool to be intuitive, encouraging, and empowering.</p>
            </section>
            
            <section class="about-section">
                <div class="section-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2>Who We Serve</h2>
                <p>Our platform is designed for real people with real financial challenges. Whether you're a student managing limited funds, a family trying to save for the future, or a professional working toward financial independence, our tools adapt to your unique situation. We serve users from all walks of life who share a common goal: financial peace of mind.</p>
            </section>
            
            <section class="about-section">
                <div class="section-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <h2>Our Features</h2>
                <div class="features-grid">
                    <div class="feature-item">
                        <i class="fas fa-chart-pie"></i>
                        <h4>Smart Analytics</h4>
                        <p>Visual insights into your spending patterns with detailed charts and reports.</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-mobile-alt"></i>
                        <h4>Mobile Friendly</h4>
                        <p>Access your budget from anywhere with our responsive design.</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Secure & Private</h4>
                        <p>Your financial data is encrypted and never shared with third parties.</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-bell"></i>
                        <h4>Smart Alerts</h4>
                        <p>Get notified when you're approaching budget limits or unusual spending occurs.</p>
                    </div>
                </div>
            </section>
            
            <section class="about-section">
                <div class="section-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h2>Our Values</h2>
                <div class="values-list">
                    <div class="value-item">
                        <h4>Transparency</h4>
                        <p>We believe in clear, honest communication about how our service works and how we handle your data.</p>
                    </div>
                    <div class="value-item">
                        <h4>Accessibility</h4>
                        <p>Financial tools should be available to everyone, regardless of their technical expertise or financial situation.</p>
                    </div>
                    <div class="value-item">
                        <h4>Empowerment</h4>
                        <p>We're not just tracking numbers – we're helping people make better financial decisions and improve their lives.</p>
                    </div>
                    <div class="value-item">
                        <h4>Privacy</h4>
                        <p>Your financial information is deeply personal, and we treat it with the utmost respect and security.</p>
                    </div>
                </div>
            </section>
            
            <section class="about-section">
                <div class="section-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h2>Get In Touch</h2>
                <p>We'd love to hear from you! Whether you have questions, feedback, or just want to share your financial success story, feel free to reach out to us.</p>
                <div class="contact-buttons">
                    <a href="/?page=contact" class="btn-primary">
                        <i class="fas fa-comment"></i> Contact Us
                    </a>
                    <a href="mailto:support@mybudgettracker.com" class="btn-secondary">
                        <i class="fas fa-envelope"></i> Email Support
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>

<style>
.page-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 20px;
}

.about-hero {
    text-align: center;
    padding: 3rem 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 20px;
    margin-bottom: 3rem;
}

.about-hero h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
    font-weight: 700;
}

.about-hero .lead {
    font-size: 1.3rem;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

.about-sections {
    display: flex;
    flex-direction: column;
    gap: 3rem;
}

.about-section {
    background: white;
    padding: 2.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    text-align: center;
}

.section-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin: 0 auto 1.5rem;
}

.about-section h2 {
    font-size: 2rem;
    margin-bottom: 1.5rem;
    color: #333;
}

.about-section p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #666;
    max-width: 800px;
    margin: 0 auto;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.feature-item {
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 10px;
    text-align: center;
}

.feature-item i {
    font-size: 2.5rem;
    color: #667eea;
    margin-bottom: 1rem;
}

.feature-item h4 {
    font-size: 1.3rem;
    margin-bottom: 1rem;
    color: #333;
}

.values-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    margin-top: 2rem;
    text-align: left;
}

.value-item {
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 10px;
    border-left: 4px solid #667eea;
}

.value-item h4 {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
    color: #333;
}

.contact-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.btn-primary, .btn-secondary {
    padding: 1rem 2rem;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-secondary {
    background: transparent;
    color: #667eea;
    border: 2px solid #667eea;
}

.btn-primary:hover, .btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

@media (max-width: 768px) {
    .about-hero h1 {
        font-size: 2rem;
    }
    
    .about-hero .lead {
        font-size: 1.1rem;
    }
    
    .about-section {
        padding: 1.5rem;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .contact-buttons {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?php
// Get the content and display it
$content = ob_get_clean();
echo $content;
?>