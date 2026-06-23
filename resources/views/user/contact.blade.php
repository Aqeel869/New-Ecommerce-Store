<x-userlayout>
        <div class="container mt-13 mb-3">
            <div class="row g-4">

                <div class="col-lg-6 col-md-12">
                    <div class="image-container">
                        <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                            alt="Smiling team member">
                    </div>

                    <div class="info-card">
                        <div class="contact-item">
                            <div class="icon-box">
                                <i class="far fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <h6>Email</h6>
                                <p class="text-primary">hi@untitledui.com</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="icon-box">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h6>Phone</h6>
                                <p>+1 (555) 000-0000</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="icon-box">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h6>Office</h6>
                                <p>100 Smith Street Collingwood VIC 3066 AU</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12">
                    <div class="form-container">
                        <h2 class="mb-3 fw-bold" style="color: var(--text-dark);">Get in touch</h2>
                        <p class="mb-4" style="color: var(--text-light);">Our friendly team would love to hear from you.
                        </p>

                        <form id="contactForm">
                            <div class="mb-3">
                                <label for="firstName" class="form-label">First name</label>
                                <input type="text" class="form-control" id="firstName" placeholder="First name">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" placeholder="you@company.com">
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone number</label>
                                <div class="input-group">
                                    <select class="form-select" style="max-width: 80px; border-right: 0;">
                                        <option selected>US</option>
                                        <option>AU</option>
                                        <option>UK</option>
                                    </select>
                                    <input type="tel" class="form-control" id="phone" placeholder="+1 (555) 000-0000">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" rows="4"
                                    placeholder="Leave us a message..."></textarea>
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="privacyCheck">
                                <label class="form-check-label" style="color: var(--text-light); font-size: 0.9rem;"
                                    for="privacyCheck">
                                    I agree to with Mr hats of sweden <a href="#" class="privacy-link">privacy policy</a>.
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary">Send message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
</x-userlayout>

      