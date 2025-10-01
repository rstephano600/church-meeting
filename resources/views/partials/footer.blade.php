<!-- Footer Styles -->
<style>
    /* Footer Styles */
    .app-footer {
        background: white;
        padding: 1.5rem;
        border-top: 1px solid #e2e8f0;
        color: #6c757d;
        font-size: 0.9rem;
        margin-top: auto;
    }
    
    .footer-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .footer-copyright {
        flex: 1;
        min-width: 200px;
        text-align: left;
        font-weight: 500;
    }
    
    .footer-links {
        display: flex;
        gap: 1.5rem;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .footer-links a {
        color: #6c757d;
        text-decoration: none;
        transition: all 0.3s ease;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-weight: 500;
        white-space: nowrap;
    }
    
    .footer-links a:hover {
        color: var(--primary);
        background-color: #f8f9fa;
        transform: translateY(-1px);
    }
    
    .footer-social {
        display: flex;
        gap: 1rem;
        align-items: center;
    }
    
    .social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f8f9fa;
        color: #6c757d;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .social-link:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }
    
    .footer-divider {
        width: 1px;
        height: 20px;
        background: #e2e8f0;
        margin: 0 0.5rem;
    }
    
    /* Tablet Styles */
    @media (max-width: 1024px) {
        .footer-content {
            gap: 1.25rem;
        }
        
        .footer-links {
            gap: 1.25rem;
        }
        
        .footer-links a {
            padding: 0.4rem 0.6rem;
            font-size: 0.85rem;
        }
    }
    
    /* Mobile Styles */
    @media (max-width: 768px) {
        .app-footer {
            padding: 1.25rem 1rem;
        }
        
        .footer-content {
            flex-direction: column;
            text-align: center;
            gap: 1.5rem;
        }
        
        .footer-copyright {
            text-align: center;
            min-width: auto;
            order: 3;
            width: 100%;
        }
        
        .footer-links {
            justify-content: center;
            order: 1;
            gap: 1rem;
        }
        
        .footer-social {
            order: 2;
            justify-content: center;
        }
        
        .footer-links a {
            padding: 0.5rem;
            font-size: 0.85rem;
        }
        
        .footer-divider {
            display: none;
        }
    }
    
    /* Small Mobile Styles */
    @media (max-width: 480px) {
        .app-footer {
            padding: 1rem 0.75rem;
        }
        
        .footer-links {
            flex-direction: column;
            gap: 0.75rem;
            width: 100%;
        }
        
        .footer-links a {
            width: 100%;
            text-align: center;
            padding: 0.75rem;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .footer-social {
            gap: 0.75rem;
        }
        
        .social-link {
            width: 32px;
            height: 32px;
            font-size: 0.8rem;
        }
        
        .footer-copyright {
            font-size: 0.8rem;
            line-height: 1.4;
        }
    }
    
    /* Large Desktop Styles */
    @media (min-width: 1440px) {
        .footer-content {
            max-width: 1400px;
        }
    }
    
    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
        .app-footer {
            background: #1a202c;
            border-top-color: #2d3748;
            color: #a0aec0;
        }
        
        .footer-links a {
            color: #a0aec0;
        }
        
        .footer-links a:hover {
            background: #2d3748;
            color: white;
        }
        
        .social-link {
            background: #2d3748;
            color: #a0aec0;
        }
        
        @media (max-width: 480px) {
            .footer-links a {
                background: #2d3748;
            }
        }
    }
</style>

<!-- Footer -->
<footer class="app-footer">
    <div class="footer-content">
        <div class="footer-links">
            <a href="">
                <i class="fas fa-shield-alt me-2"></i>Privacy Policy
            </a>
            <a href="">
                <i class="fas fa-file-contract me-2"></i>Terms of Service
            </a>
            <a href="">
                <i class="fas fa-envelope me-2"></i>Contact Us
            </a>
            <a href="">
                <i class="fas fa-question-circle me-2"></i>Help & Support
            </a>
        </div>
        
        <div class="footer-social">
            <a href="#" class="social-link" aria-label="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="social-link" aria-label="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="social-link" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <span class="footer-divider"></span>
            <a href="tel:+1234567890" class="social-link" aria-label="Call us">
                <i class="fas fa-phone"></i>
            </a>
        </div>
        
        <div class="footer-copyright">
            <i class="fas fa-church me-2"></i>
            &copy; {{ date('Y') }} Church Meeting System. All rights reserved.
            <span class="d-none d-md-inline"> | Built with <i class="fas fa-heart text-danger mx-1"></i> for the community</span>
        </div>
    </div>
</footer>

<script>
    // Add some interactive features to the footer
    document.addEventListener('DOMContentLoaded', function() {
        // Add smooth scrolling for anchor links
        document.querySelectorAll('.footer-links a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add current year dynamically (as backup)
        const yearElement = document.querySelector('.footer-copyright');
        if (yearElement) {
            const currentYear = new Date().getFullYear();
            yearElement.innerHTML = yearElement.innerHTML.replace('{{ date("Y") }}', currentYear);
        }

        // Add loading state for links
        document.querySelectorAll('.footer-links a').forEach(link => {
            link.addEventListener('click', function(e) {
                if (!this.getAttribute('href').startsWith('#')) {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
                    
                    // Revert after 3 seconds if still on same page
                    setTimeout(() => {
                        this.innerHTML = originalText;
                    }, 3000);
                }
            });
        });
    });
</script>