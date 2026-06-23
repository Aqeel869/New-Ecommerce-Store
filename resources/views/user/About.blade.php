<x-userlayout title="About">
        <section class="hero-section mt-13 mb-3">
            <div class="container">
                <h1>What makes us different</h1>
                <p>Our dedicated teams of specialists deliver world-class software and unparalleled advice. Our vision,
                    scale and technical capabilities set us apart.</p>
                <a href="products.html" class="btn-primary-custom">Shop Now</a>

                <div class="hero-img">
                </div>
            </div>
        </section>

        <!-- How It All Began -->
        <section class="began-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mx-auto">
                        <p class="section-label">Our Story</p>
                        <h2 class="section-title">How it all began</h2>

                        <p class="began-text">
                            Mr Hat Sweden was founded with a simple yet powerful vision: to deliver premium quality
                            headwear to customers who appreciate excellence. What started as a passion for finding the
                            perfect hat evolved into a comprehensive platform serving thousands of satisfied customers
                            across Sweden and beyond.
                        </p>

                        <p class="began-text">
                            Our journey has been driven by an unwavering commitment to quality, innovation, and customer
                            satisfaction. We carefully curate our collection, partner with world-renowned brands, and
                            maintain the highest standards in everything we do. Today, we're proud to be a trusted
                            leader in premium headwear.
                        </p>
                    </div>
                </div>
                <div class="row gy-3 pt-3">
                    <div class="col-md-3 col-6">
                        <div class="stat-item">
                            <div class="stat-number">8,000+</div>
                            <div class="stat-label">Monthly Active Users</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-item">
                            <div class="stat-number">3%</div>
                            <div class="stat-label">Monthly Growth</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-item">
                            <div class="stat-number">99.9%</div>
                            <div class="stat-label">Customer Satisfaction</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-item">
                            <div class="stat-number">$8M</div>
                            <div class="stat-label">Annual Revenue</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Who We Serve -->
        <x-userbrands :brands="$brands"/>

        <!-- Our Worldwide Presence -->
        <section class="presence-section">
            <div class="container">
                <p class="section-label">Global Reach</p>
                <h2 class="section-title">Our Worldwide Presence</h2>


                <div class="row gy-3">
                    <div class="col-md-4">
                        <div class="presence-card">
                            <div class="presence-image"><img src="{{ asset('frontend/assets') }}/images/images/sweden.jpg"></div>
                            <h4>Sweden</h4>
                            <p>Our headquarters in Sweden, serving Scandinavian customers with excellence.</p>
                            <ul>
                                <li>Stockholm Office</li>
                                <li>Fast Local Delivery</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="presence-card">
                            <div class="presence-image"><img src="{{ asset('frontend/assets') }}/images/images/europe.jpg"></div>
                            <h4>Europe</h4>
                            <p>Expanding presence across European markets with reliable service.</p>
                            <ul>
                                <li>Multiple Distribution Centers</li>
                                <li>Regional Support</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="presence-card">
                            <div class="presence-image"><img src="{{ asset('frontend/assets') }}/images/images/globle.png"></div>
                            <h4>Global</h4>
                            <p>International shipping capabilities for customers worldwide.</p>
                            <ul>
                                <li>Worldwide Delivery</li>
                                <li>24/7 Support</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Leadership -->
        <section class="leadership-section">
            <div class="container">
                <h2>Leadership</h2>
                <div class="row gy-3">
                    <div class="col-md-4">
                        <div class="leader-card">
                            <div class="leader-image"><img src="{{ asset('frontend/assets') }}/images/teams/ceo.jpg"></div>
                            <h4>Ariana Wells</h4>
                            <p>Founder & CEO</p>
                            <div class="about-social-links">
                                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="leader-card">
                            <div class="leader-image"><img src="{{ asset('frontend/assets') }}/images/teams/hod.jpg"></div>
                            <h4>Liana Rose</h4>
                            <p>Head of Operations</p>
                            <div class="about-social-links">
                                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="leader-card">
                            <div class="leader-image"><img src="{{ asset('frontend/assets') }}/images/teams/cpo.jpg"></div>
                            <h4>Maya Collins</h4>
                            <p>Chief Product Officer</p>
                            <div class="about-social-links">
                                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Built on Purpose -->
        <section class="purpose-section">
            <div class="container">
                <p class="section-label">Values</p>
                <h2 class="section-title">Built on Purpose</h2>
                <div class="row gy-2">
                    <div class="col-md-3">
                        <div class="value-card">
                            <h4>Quality First</h4>
                            <p>Every product meets our rigorous standards for craftsmanship, durability, and design
                                excellence.</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="value-card">
                            <h4>Customer Centric</h4>
                            <p>Your satisfaction is our priority. We're here to support you every step of your
                                journey.</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="value-card">
                            <h4>Innovation</h4>
                            <p>We continuously evolve our offerings and services to meet your changing needs.</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="value-card">
                            <h4>Trust & Integrity</h4>
                            <p>Transparency and honesty guide every decision we make and relationship we build.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Our Team is Growing -->
        <section class="team-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="team-text">
                            <h3>Our team is growing Come join us on the journey</h3>
                            <p>We're looking for talented individuals who share our passion for excellence and
                                innovation.
                                Join our growing team and help shape the future of premium headwear.</p>
                            <p>We offer competitive compensation, career growth opportunities, and a collaborative
                                work
                                environment where your contributions matter.</p>
                            <!-- <a href="#" class="btn-primary-custom">View Careers</a> -->
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="team-image"><img src="{{ asset('frontend/assets') }}/images/images/team.png"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section>
            <div class="container">
                <div class="cta-section">
                    <h2>Ready to Experience Premium Headwear?</h2>
                    <p>Explore our complete collection and find the perfect hat for your style.</p>
                    <a href="products.html" class="btn-white">Shop Now</a>
                </div>
            </div>
        </section>



      </x-userlayout>
