<?php include 'includes/header.php'; ?>

<style>
.privacy-container {
    max-width: 1000px;
    margin: 2rem auto;
    padding: 0 1.5rem;
}

.privacy-header {
    text-align: center;
    margin-bottom: 3rem;
    padding: 2rem;
    background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    color: white;
    border-radius: 15px;
}

.privacy-content {
    background: white;
    border-radius: 15px;
    padding: 2.5rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.privacy-section {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #ecf0f1;
}

.privacy-section h2 {
    color: #2c3e50;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.privacy-section p {
    color: #555;
    line-height: 1.7;
    margin-bottom: 1rem;
}

.privacy-section ul {
    margin: 1rem 0 1rem 2rem;
    color: #555;
}
</style>

<div class="privacy-container">
    <div class="privacy-header">
        <h1><i class="fas fa-shield-alt"></i> Privacy Policy</h1>
        <p>How we protect and handle your data</p>
        <div>Last Updated: February 20, 2026</div>
    </div>

    <div class="privacy-content">
        <div class="privacy-section">
            <h2><i class="fas fa-info-circle"></i> 1. Information We Collect</h2>
            <p>We collect information you provide directly, including:</p>
            <ul>
                <li>Name and contact information</li>
                <li>Payment and billing details</li>
                <li>Shipping addresses</li>
                <li>Order history</li>
            </ul>
        </div>

        <div class="privacy-section">
            <h2><i class="fas fa-cookie"></i> 2. Cookies</h2>
            <p>We use cookies to improve your shopping experience, remember your preferences, and analyze site traffic.</p>
        </div>

        <div class="privacy-section">
            <h2><i class="fas fa-lock"></i> 3. Data Security</h2>
            <p>Your data is encrypted and stored securely. We never share your personal information with third parties without consent.</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>