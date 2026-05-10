<!-- Contact Section -->
<section id="contact" class="section-padding">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <span class="section-subtitle">Connect</span>
                <h2 class="section-title">Get in <span class="text-gold">Touch</span></h2>
                <p>I’m currently open to QA opportunities and exciting collaborations. If you’re looking for a dedicated SQA Engineer to ensure product quality, streamline testing processes, and deliver reliable software, feel free to get in touch.</p>
            </div>
        </div>

        <div class="row g-5">
            <div class="col-lg-5">
                <div class="contact-info-box">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <div class="text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">EMAIL</div>
                        <a href="mailto:tahsinahmmed222@gmail.com" class="text-white fw-bold" style="text-decoration: none;">tahsinahmmed222@gmail.com</a>
                    </div>
                </div>
                <div class="contact-info-box">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <div class="text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">PHONE</div>
                        <a href="tel:+8801744688444" class="text-white fw-bold" style="text-decoration: none;">+88 01744688444</a>
                    </div>
                </div>
                <div class="contact-info-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <div class="text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">LOCATION</div>
                        <a href="https://maps.google.com/?q=Uttara,+Dhaka+1230" target="_blank" class="text-white fw-bold" style="text-decoration: none;">Uttara, Dhaka 1230</a>
                    </div>
                </div>
                <div class="contact-info-box">
                    <i class="fab fa-linkedin-in"></i>
                    <div>
                        <div class="text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">LINKEDIN</div>
                        <a href="https://linkedin.com/in/taahsin-ahmmed" target="_blank" class="text-white fw-bold" style="text-decoration: none;">Tahsin Ahmmed</a>
                    </div>
                </div>
                <div class="contact-info-box">
                    <i class="fab fa-github"></i>
                    <div>
                        <div class="text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">GITHUB</div>
                        <a href="https://github.com/Tahsin-ahmmed" target="_blank" class="text-white fw-bold" style="text-decoration: none;">Tahsin-ahmmed</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="custom-card">
                    <!-- Success/Error Messages -->
                    <?php if (isset($_SESSION['success_message'])): ?>
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success_message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['success_message']); ?>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['error_message'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error_message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['error_message']); ?>
                    <?php endif; ?>
                    
                    <!-- Using Formspree for reliable email delivery -->
                    <form id="contactForm" method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label>Full Name *</label>
                                <input type="text" name="name" class="form-control" placeholder="Your name" required>
                            </div>
                            <div class="col-md-6">
                                <label>Email *</label>
                                <input type="email" name="email" class="form-control" placeholder="name@domain.com" required>
                            </div>
                            <div class="col-12">
                                <label>Subject</label>
                                <input type="text" name="subject" class="form-control" placeholder="Project inquiry...">
                            </div>
                            <div class="col-12">
                                <label>Message *</label>
                                <textarea name="message" class="form-control" rows="5" placeholder="Tell me about your QA needs..." required></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-gold w-100 py-3" id="submitBtn"><i class="fas fa-paper-plane me-2"></i> SEND MESSAGE</button>
                            </div>
                        </div>
                    </form>
                    
                    <script>
                    document.getElementById('contactForm').addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const form = this;
                        const submitBtn = document.getElementById('submitBtn');
                        const originalText = submitBtn.innerHTML;
                        
                        // Disable button and show loading state
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending...';
                        
                        // Prepare form data
                        const formData = new FormData(form);
                        
                        // Send to Formspree
                        fetch('https://formspree.io/f/xaqvljkr', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            if (response.ok) {
                                // Show success message
                                const alertDiv = document.createElement('div');
                                alertDiv.className = 'alert alert-success alert-dismissible fade show';
                                alertDiv.role = 'alert';
                                alertDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>Thank you! Your message has been sent successfully. I will get back to you soon.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                                
                                form.parentNode.insertBefore(alertDiv, form);
                                
                                // Reset form
                                form.reset();
                                
                                // Re-enable button
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalText;
                                
                                // Auto-dismiss alert after 5 seconds
                                setTimeout(() => {
                                    alertDiv.remove();
                                }, 5000);
                            } else {
                                throw new Error('Form submission failed');
                            }
                        })
                        .catch(error => {
                            // Show error message
                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                            alertDiv.role = 'alert';
                            alertDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Failed to send message. Please try again.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            
                            form.parentNode.insertBefore(alertDiv, form);
                            
                            // Re-enable button
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalText;
                        });
                    });
                    </script>
                </div>
            </div>
        </div>
    </div>
</section>