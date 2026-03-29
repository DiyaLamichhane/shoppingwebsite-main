<?php include 'includes/header.php'; ?>

<style>
/* Terms Page Specific Styles */
.terms-container {
    max-width: 1000px;
    margin: 2rem auto;
    padding: 0 1.5rem;
}

.terms-header {
    text-align: center;
    margin-bottom: 3rem;
    padding: 2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.terms-header h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
}

.terms-header p {
    font-size: 1.1rem;
    opacity: 0.9;
}

.last-updated {
    margin-top: 1rem;
    font-size: 0.9rem;
    opacity: 0.8;
}

.terms-content {
    background: white;
    border-radius: 15px;
    padding: 2.5rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.terms-section {
    margin-bottom: 2.5rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid #ecf0f1;
}

.terms-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.terms-section h2 {
    color: #2c3e50;
    font-size: 1.5rem;
    margin-bottom: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.terms-section h2 i {
    color: #3498db;
    font-size: 1.5rem;
}

.terms-section h3 {
    color: #34495e;
    font-size: 1.2rem;
    margin: 1.2rem 0 0.8rem 0;
}

.terms-section p {
    color: #555;
    line-height: 1.7;
    margin-bottom: 1rem;
}

.terms-section ul, 
.terms-section ol {
    margin: 1rem 0 1rem 2rem;
    color: #555;
    line-height: 1.7;
}

.terms-section li {
    margin-bottom: 0.5rem;
}

.terms-section li strong {
    color: #2c3e50;
}

.highlight-box {
    background: #f8f9fa;
    border-left: 4px solid #3498db;
    padding: 1.5rem;
    margin: 1.5rem 0;
    border-radius: 0 10px 10px 0;
}

.highlight-box p {
    margin: 0;
    font-style: italic;
}

.terms-table {
    width: 100%;
    border-collapse: collapse;
    margin: 1.5rem 0;
}

.terms-table th {
    background: #2c3e50;
    color: white;
    padding: 1rem;
    text-align: left;
}

.terms-table td {
    padding: 1rem;
    border: 1px solid #dee2e6;
}

.terms-table tr:nth-child(even) {
    background: #f8f9fa;
}

.acceptance-section {
    background: #e8f5e9;
    padding: 2rem;
    border-radius: 10px;
    margin: 2rem 0 1rem 0;
    text-align: center;
}

.acceptance-section h3 {
    color: #2e7d32;
    margin-bottom: 1rem;
}

.acceptance-section p {
    color: #1b5e20;
    margin-bottom: 1.5rem;
}

.btn-accept {
    background: #2e7d32;
    color: white;
    border: none;
    padding: 1rem 3rem;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-accept:hover {
    background: #1b5e20;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(46,125,50,0.3);
}

.terms-footer {
    margin-top: 2rem;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 10px;
    text-align: center;
    color: #7f8c8d;
}

.terms-footer a {
    color: #3498db;
    text-decoration: none;
}

.terms-footer a:hover {
    text-decoration: underline;
}

/* Print styles */
@media print {
    .terms-header {
        background: none;
        color: black;
        box-shadow: none;
    }
    
    .btn-accept {
        display: none;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .terms-header h1 {
        font-size: 2rem;
    }
    
    .terms-content {
        padding: 1.5rem;
    }
    
    .terms-section h2 {
        font-size: 1.3rem;
    }
    
    .terms-section ul, 
    .terms-section ol {
        margin-left: 1rem;
    }
}
</style>

<div class="terms-container">
    <!-- Header -->
    <div class="terms-header">
        <h1><i class="fas fa-file-contract"></i> Terms and Conditions</h1>
        <p>Please read these terms carefully before using our services</p>
        <div class="last-updated">
            <i class="fas fa-calendar-alt"></i> Last Updated: February 20, 2026
        </div>
    </div>

    <!-- Main Content -->
    <div class="terms-content">
        <!-- Introduction -->
        <div class="terms-section">
            <h2><i class="fas fa-handshake"></i> 1. Agreement to Terms</h2>
            <p>Welcome to ShopEasy! By accessing or using our website, you agree to be bound by these Terms and Conditions. If you disagree with any part of these terms, you may not access our services.</p>
            
            <div class="highlight-box">
                <p><i class="fas fa-info-circle"></i> These terms constitute a legally binding agreement between you and ShopEasy regarding your use of our e-commerce platform and services.</p>
            </div>
        </div>

        <!-- Definitions -->
        <div class="terms-section">
            <h2><i class="fas fa-book-open"></i> 2. Definitions</h2>
            <ul>
                <li><strong>"Company"</strong> - Refers to ShopEasy, its owners, and operators.</li>
                <li><strong>"Services"</strong> - All products, features, and functionalities offered through our platform.</li>
                <li><strong>"User"</strong> - Any person who accesses or uses our website.</li>
                <li><strong>"Content"</strong> - All text, images, data, information, and other materials on our website.</li>
                <li><strong>"Order"</strong> - A request to purchase products from our platform.</li>
            </ul>
        </div>

        <!-- Eligibility -->
        <div class="terms-section">
            <h2><i class="fas fa-user-check"></i> 3. Eligibility</h2>
            <p>By using our services, you represent and warrant that:</p>
            <ul>
                <li>You are at least 18 years of age or have parental consent</li>
                <li>You have the legal capacity to enter into binding contracts</li>
                <li>You will provide accurate and complete information</li>
                <li>You will not use our services for any illegal purposes</li>
            </ul>
        </div>

        <!-- Account Registration -->
        <div class="terms-section">
            <h2><i class="fas fa-user-plus"></i> 4. Account Registration</h2>
            <p>To access certain features, you may need to register for an account. You agree to:</p>
            <ul>
                <li>Provide accurate, current, and complete information</li>
                <li>Maintain and update your information</li>
                <li>Keep your password confidential</li>
                <li>Notify us of any unauthorized account use</li>
                <li>Be responsible for all activities under your account</li>
            </ul>
            
            <h3>Account Termination</h3>
            <p>We reserve the right to suspend or terminate accounts that violate these terms or engage in fraudulent activities.</p>
        </div>

        <!-- Products and Pricing -->
        <div class="terms-section">
            <h2><i class="fas fa-tag"></i> 5. Products and Pricing</h2>
            <table class="terms-table">
                <thead>
                    <tr>
                        <th>Aspect</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Product Descriptions</strong></td>
                        <td>We strive to be accurate but do not warrant that product descriptions are error-free.</td>
                    </tr>
                    <tr>
                        <td><strong>Pricing</strong></td>
                        <td>Prices are subject to change without notice. All prices are in Rs. (Nepali Rupees).</td>
                    </tr>
                    <tr>
                        <td><strong>Availability</strong></td>
                        <td>Products are subject to availability. We may limit quantities.</td>
                    </tr>
                    <tr>
                        <td><strong>Errors</strong></td>
                        <td>We reserve the right to correct pricing errors even after an order is placed.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Orders and Payments -->
        <div class="terms-section">
            <h2><i class="fas fa-credit-card"></i> 6. Orders and Payments</h2>
            
            <h3>Order Acceptance</h3>
            <p>Your order is an offer to purchase. We may accept or decline orders for any reason, including:</p>
            <ul>
                <li>Product unavailability</li>
                <li>Payment authorization failure</li>
                <li>Suspected fraud</li>
                <li>Pricing or description errors</li>
            </ul>

            <h3>Payment Terms</h3>
            <ul>
                <li>Full payment is required at the time of order</li>
                <li>We accept major credit cards, PayPal, and bank transfers</li>
                <li>All transactions are secure and encrypted</li>
            </ul>
        </div>

        <!-- Shipping and Delivery -->
        <div class="terms-section">
            <h2><i class="fas fa-truck"></i> 7. Shipping and Delivery</h2>
            <ul>
                <li><strong>Delivery Times:</strong> Estimated delivery times are provided but not guaranteed</li>
                <li><strong>Shipping Costs:</strong> Calculated at checkout based on location and order value</li>
                <li><strong>Risk of Loss:</strong> Transfers to you upon delivery</li>
                <li><strong>International Shipping:</strong> Additional customs fees may apply</li>
            </ul>
        </div>

        <!-- Returns and Refunds -->
        <div class="terms-section">
            <h2><i class="fas fa-undo-alt"></i> 8. Returns and Refunds</h2>
            <p>Our 30-day return policy applies:</p>
            <ul>
                <li>Items must be unused and in original packaging</li>
                <li>Return shipping costs are customer's responsibility unless item is defective</li>
                <li>Refunds processed within 7-10 business days</li>
                <li>Digital products are non-refundable once downloaded</li>
            </ul>
            
            <div class="highlight-box">
                <p><i class="fas fa-exclamation-triangle"></i> <strong>Note:</strong> Certain items (perishable goods, intimate apparel) cannot be returned for hygiene reasons.</p>
            </div>
        </div>

        <!-- User Conduct -->
        <div class="terms-section">
            <h2><i class="fas fa-gavel"></i> 9. Prohibited Activities</h2>
            <p>You agree not to:</p>
            <ul>
                <li>Use our site for any illegal purpose</li>
                <li>Attempt to gain unauthorized access</li>
                <li>Interfere with the proper functioning of our services</li>
                <li>Post false, inaccurate, or misleading information</li>
                <li>Violate any applicable laws or regulations</li>
                <li>Harvest or collect user information without consent</li>
            </ul>
        </div>

        <!-- Intellectual Property -->
        <div class="terms-section">
            <h2><i class="fas fa-copyright"></i> 10. Intellectual Property</h2>
            <p>All content on this site, including but not limited to:</p>
            <ul>
                <li>Logos, trademarks, and service marks</li>
                <li>Product images and descriptions</li>
                <li>Website design and layout</li>
                <li>Software and code</li>
            </ul>
            <p>are the property of ShopEasy and protected by copyright laws. You may not use, reproduce, or distribute any content without written permission.</p>
        </div>

        <!-- Limitation of Liability -->
        <div class="terms-section">
            <h2><i class="fas fa-shield-alt"></i> 11. Limitation of Liability</h2>
            <p>To the maximum extent permitted by law, ShopEasy shall not be liable for:</p>
            <ul>
                <li>Indirect, incidental, or consequential damages</li>
                <li>Loss of profits or business opportunities</li>
                <li>Service interruptions or data loss</li>
                <li>Third-party conduct or products</li>
            </ul>
        </div>

        <!-- Indemnification -->
        <div class="terms-section">
            <h2><i class="fas fa-balance-scale"></i> 12. Indemnification</h2>
            <p>You agree to indemnify and hold ShopEasy harmless from any claims arising from:</p>
            <ul>
                <li>Your violation of these terms</li>
                <li>Your use of our services</li>
                <li>Your violation of any rights of another party</li>
            </ul>
        </div>

        <!-- Termination -->
        <div class="terms-section">
            <h2><i class="fas fa-stop-circle"></i> 13. Termination</h2>
            <p>We may terminate or suspend access to our services immediately, without prior notice, for conduct that we believe violates these terms or is harmful to other users.</p>
        </div>

        <!-- Governing Law -->
        <div class="terms-section">
            <h2><i class="fas fa-gavel"></i> 14. Governing Law</h2>
            <p>These terms shall be governed by the laws of Nepal, without regard to its conflict of law provisions. Any disputes shall be resolved in the courts of Kathmandu, Nepal.</p>
        </div>

        <!-- Changes to Terms -->
        <div class="terms-section">
            <h2><i class="fas fa-sync-alt"></i> 15. Changes to Terms</h2>
            <p>We reserve the right to modify these terms at any time. Changes will be effective immediately upon posting. Your continued use of the site constitutes acceptance of modified terms.</p>
        </div>

        <!-- Contact Information -->
        <div class="terms-section">
            <h2><i class="fas fa-envelope"></i> 16. Contact Us</h2>
            <p>If you have questions about these Terms, please contact us:</p>
            <ul>
                <li><i class="fas fa-envelope"></i> Email: legal@shopeasy.com</li>
                <li><i class="fas fa-phone"></i> Phone: +977 1-2345678</li>
                <li><i class="fas fa-map-marker-alt"></i> Address: 123 Commerce Street, Kathmandu, Nepal</li>
            </ul>
        </div>

        <!-- Acceptance -->
        <div class="acceptance-section">
            <h3><i class="fas fa-check-circle"></i> Acceptance of Terms</h3>
            <p>By clicking "I Accept" or continuing to use our services, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions.</p>
            <button class="btn-accept" onclick="acceptTerms()">
                <i class="fas fa-check"></i> I Accept
            </button>
        </div>

        <!-- Footer Note -->
        <div class="terms-footer">
            <p><i class="fas fa-print"></i> You can print this page for your records. | <a href="privacy.php">Privacy Policy</a> | <a href="cookies.php">Cookie Policy</a></p>
        </div>
    </div>
</div>

<script>
function acceptTerms() {
    // You can add AJAX to save acceptance to database
    alert('Thank you for accepting our Terms and Conditions. You can now continue shopping.');
    
    // Optional: Redirect to home page
    // window.location.href = 'index.php';
}

// Add toggles for mobile
document.addEventListener('DOMContentLoaded', function() {
    // Highlight current page in navigation
    const currentPage = window.location.pathname.split('/').pop();
    if (currentPage === 'terms.php') {
        // Add active class to terms link if exists
    }
});

// Print functionality
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 'p') {
        // Custom print handling if needed
    }
});
</script>

<?php include 'includes/footer.php'; ?>