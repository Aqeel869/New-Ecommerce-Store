<x-userlayout>
        <div class="faq-container mt-13 mb-3">
            <!-- Decorative Icons -->
            <!-- <i class="fas fa-comment decoration-icon icon-chat"></i>
            <i class="fas fa-circle-question decoration-icon icon-question"></i>
            <i class="fas fa-wrench decoration-icon icon-tool"></i>
            <i class="fas fa-sparkles decoration-icon icon-star"></i> -->

            <!-- Header -->
            <div class="header-section">
                <div class="tagline">Your Questions Answered</div>
                <h1 class="main-title">Frequently Asked Questions</h1>
                <p class="subtitle">Find answers to common questions about our hats, caps, and how to make your
                    purchase.</p>
            </div>

            <!-- Main Content -->
            <div class="content-wrapper">
                <!-- Categories Sidebar -->
                <div class="categories-sidebar">
                    <div class="categories-title">Categories</div>

                    <!-- Desktop: Regular list -->
                    <div class="categories-container">
                        <div class="faq-category-item active" data-category="general">General Information</div>
                        <div class="faq-category-item" data-category="purchasing">Purchasing & Payment</div>
                        <div class="faq-category-item" data-category="shipping">Shipping & Delivery</div>
                        <div class="faq-category-item" data-category="returns">Returns & Exchanges</div>
                        <div class="faq-category-item" data-category="sizing">Sizing & Fit</div>
                        <div class="faq-category-item" data-category="quality">Quality & Materials</div>
                        <div class="faq-category-item" data-category="support">Customer Support</div>
                    </div>

                    <!-- Mobile: Dropdown -->
                    <button class="mobile-dropdown-btn" id="dropdownBtn">
                        Select Category <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="mobile-dropdown-list" id="dropdownList">
                        <div class="faq-category-item active" data-category="general">General Information</div>
                        <div class="faq-category-item" data-category="purchasing">Purchasing & Payment</div>
                        <div class="faq-category-item" data-category="shipping">Shipping & Delivery</div>
                        <div class="faq-category-item" data-category="returns">Returns & Exchanges</div>
                        <div class="faq-category-item" data-category="sizing">Sizing & Fit</div>
                        <div class="faq-category-item" data-category="quality">Quality & Materials</div>
                        <div class="faq-category-item" data-category="support">Customer Support</div>
                    </div>
                </div>

                <!-- FAQ Items -->
                <div class="faq-content">
                    <!-- General Information -->
                    <div class="faq-category" data-category="general">
                        <div class="faq-item">
                            <div class="faq-question active">
                                <span class="faq-question-text">What types of hats and caps do you sell?</span>
                                <span class="faq-toggle active">+</span>
                            </div>
                            <div class="faq-answer show">
                                We offer a wide variety of hats and caps including baseball caps, beanies, snapbacks,
                                vintage trucker caps, bucket hats, sun hats, and many more styles. Each product is
                                carefully selected for quality and design.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">Are your products authentic?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Yes, all our products are 100% authentic. We source directly from certified
                                manufacturers and established brands to ensure quality and authenticity.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">Do you offer custom or personalized hats?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Yes! We offer custom embroidery and printing services for bulk orders. Contact our
                                support team for details about customization options.
                            </div>
                        </div>
                    </div>

                    <!-- Purchasing & Payment -->
                    <div class="faq-category" data-category="purchasing" style="display: none;">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">What payment methods do you accept?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and
                                digital wallets. All transactions are secure and encrypted.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">Is my payment information secure?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Yes, we use SSL encryption and PCI DSS compliance to protect your payment information.
                                Your data is processed safely and securely.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">Do you offer discounts or promotional codes?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                We frequently offer discounts and seasonal promotions. Subscribe to our newsletter to
                                stay updated on the latest deals and exclusive offers.
                            </div>
                        </div>
                    </div>

                    <!-- Shipping & Delivery -->
                    <div class="faq-category" data-category="shipping" style="display: none;">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">What are your shipping options?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                We offer standard, express, and overnight shipping options. Shipping costs vary based on
                                location and delivery speed. Free shipping is available on orders over a certain amount.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">How long does delivery take?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Standard shipping typically takes 5-7 business days. Express shipping takes 2-3 business
                                days, and overnight shipping delivers the next business day.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">Can I track my order?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Yes! Once your order ships, you'll receive a tracking number via email. You can use it
                                to monitor your package in real-time.
                            </div>
                        </div>
                    </div>

                    <!-- Returns & Exchanges -->
                    <div class="faq-category" data-category="returns" style="display: none;">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">What is your return policy?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                We offer a 30-day return policy on all items in original condition. Returns are free if
                                initiated within the return window. Simply contact us to start the process.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">How do I exchange a product?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                You can exchange items for a different size, color, or style within 30 days of purchase.
                                Contact our support team with your order number to arrange an exchange.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">How long do refunds take?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Once we receive your returned item, refunds are processed within 5-10 business days. The
                                timeframe may vary depending on your bank.
                            </div>
                        </div>
                    </div>

                    <!-- Sizing & Fit -->
                    <div class="faq-category" data-category="sizing" style="display: none;">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">How do I find the right size?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Each product has detailed sizing information and measurements. We recommend measuring
                                your head circumference and comparing it with our size chart for the best fit.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">Do adjustable hats fit all head sizes?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Most of our adjustable caps fit head sizes from 54cm to 58cm. Check the product
                                description for specific adjustment ranges.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">Can I see how a hat looks before buying?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Yes, we provide multiple high-quality product photos and customer reviews with photos.
                                This gives you a realistic view of how the hat looks.
                            </div>
                        </div>
                    </div>

                    <!-- Quality & Materials -->
                    <div class="faq-category" data-category="quality" style="display: none;">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">What materials are your hats made from?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Our hats are made from premium materials including cotton, polyester, wool, and blended
                                fabrics. Material details are listed on each product page.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">How should I care for my hat?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Care instructions vary by material. Hand wash is recommended for most caps. See the
                                product tag for specific care instructions to maintain quality.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">Do you offer quality guarantees?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Yes, we guarantee the quality of all our products. If you receive a defective item,
                                we'll replace it or issue a full refund.
                            </div>
                        </div>
                    </div>

                    <!-- Customer Support -->
                    <div class="faq-category" data-category="support" style="display: none;">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">How can I contact customer support?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                You can reach us via email at support@mrhatsofsweden.se, phone during business hours, or
                                through live chat on our website. We're here to help!
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">What are your customer support hours?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                Our support team is available Monday to Friday, 9 AM to 6 PM. We also respond to emails
                                within 24 hours on weekends.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-question-text">Do you have a warranty on your products?</span>
                                <span class="faq-toggle">+</span>
                            </div>
                            <div class="faq-answer">
                                We offer a 1-year warranty on manufacturing defects. If your hat develops issues due to
                                faulty materials or workmanship, we'll replace it.
                            </div>
                        </div>
                    </div>

                    <!-- Contact Section -->
                    <div class="contact-section">
                        <div class="contact-text">
                            <i class="fas fa-clipboard-list"></i>
                            <div class="contact-info">
                                <h3>Still have a question?</h3>
                                <p>If you didn't find your answer, feel free to reach out.</p>
                            </div>
                        </div>
                        <a href="contact.html" class="contact-btn">Contact us</a>
                    </div>
                </div>
            </div>
        </div>
</x-userlayout>
