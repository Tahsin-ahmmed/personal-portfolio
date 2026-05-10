<!-- Footer -->
    <footer class="py-4 text-center border-top" style="border-color: var(--border-color) !important;">
        <div class="container">
            <p class="mb-0 text-muted" style="font-size: 0.85rem;">&copy; <?php echo date("Y"); ?> Tahsin Ahmmed. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Navbar background opacity on scroll
        const navbar = document.getElementById('mainNav');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.style.backgroundColor = 'rgba(9, 10, 15, 0.95)';
                navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.5)';
            } else {
                navbar.style.backgroundColor = 'rgba(9, 10, 15, 0.85)';
                navbar.style.boxShadow = 'none';
            }
        });

        // Custom reliable Scroll Spy functionality
        const sections = document.querySelectorAll("section[id]");
        const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

        window.addEventListener("scroll", () => {
            let scrollY = window.scrollY;

            sections.forEach(current => {
                const sectionHeight = current.offsetHeight;
                // Subtract 150 to trigger the highlight slightly before you hit the exact top
                const sectionTop = current.offsetTop - 150; 
                const sectionId = current.getAttribute("id");
                const targetLink = document.querySelector(`.navbar-nav a[href="#${sectionId}"]`);

                if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                    if (targetLink) targetLink.classList.add("active");
                } else {
                    if (targetLink) targetLink.classList.remove("active");
                }
            });

            // Fallback: If you scroll to the absolute bottom of the page, force 'Contact' active
            if ((window.innerHeight + Math.round(window.scrollY)) >= document.body.offsetHeight - 50) {
                navLinks.forEach(link => link.classList.remove("active"));
                let contactLink = document.querySelector('.navbar-nav a[href="#contact"]');
                if (contactLink) contactLink.classList.add("active");
            }
        });

        // Smooth scrolling for anchor links
        navLinks.forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                const headerOffset = 80;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth"
                });
                
                // Close mobile menu on click
                const navbarToggler = document.querySelector('.navbar-toggler');
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if(navbarCollapse.classList.contains('show')) {
                    navbarToggler.click();
                }
            });
        });
    </script>
</body>
</html>