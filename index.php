<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuntrixHub - Women's Fashion & Style Collection</title>
    <meta name="description" content="Discover trendy women's clothing at LuntrixHub. From casual wear to elegant dresses, find your perfect style with our curated collection of contemporary fashion pieces.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .nav-container-x7k9 {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .nav-wrapper-m4p2 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
        }

        .logo-section-q8w3 {
            font-size: 1.8rem;
            font-weight: bold;
            color: #e91e63;
        }

        .nav-menu-r5t7 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-menu-r5t7 a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-menu-r5t7 a:hover {
            color: #e91e63;
        }

        .hero-section-b9n1 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 120px 2rem 80px;
            text-align: center;
        }

        .hero-content-d3f6 {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-title-j2k8 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 300;
        }

        .hero-subtitle-l4m9 {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-p7q1 {
            background: #e91e63;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }

        .cta-button-p7q1:hover {
            background: #c2185b;
        }

        .content-section-v8x2 {
            padding: 60px 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title-z9y4 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #333;
        }

        .features-grid-a1s5 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .feature-card-h6g3 {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .feature-icon-c4e7 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #e91e63;
        }

        .about-section-n3k7 {
            background: #f8f9fa;
            padding: 80px 2rem;
        }

        .about-content-w2r9 {
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .about-text-u5i8 {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .history-section-t7o4 {
            padding: 60px 2rem;
            background: linear-gradient(45deg, #ff9a9e 0%, #fecfef 100%);
        }

        .history-content-y1p6 {
            max-width: 1000px;
            margin: 0 auto;
        }

        .timeline-item-s8d2 {
            background: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .timeline-year-f3h9 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #e91e63;
            margin-bottom: 1rem;
        }

        .reviews-section-k9m3 {
            padding: 80px 2rem;
            background: #fff;
        }

        .reviews-grid-x4b7 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .review-card-q6n1 {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            border-left: 4px solid #e91e63;
        }

        .reviewer-name-e8r5 {
            font-weight: bold;
            color: #e91e63;
            margin-top: 1rem;
        }

        .stars-rating-j4l8 {
            color: #ffc107;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .collections-section-v2z6 {
            padding: 80px 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .collections-grid-m7p3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .collection-item-a9s4 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .collection-image-d5f2 {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .sustainability-section-h1k9 {
            padding: 80px 2rem;
            background: #e8f5e8;
        }

        .sustainability-content-o6t3 {
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .footer-section-i3w7 {
            background: #333;
            color: white;
            padding: 60px 2rem 20px;
        }

        .footer-content-u8y2 {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-column-r4n6 {
            margin-bottom: 2rem;
        }

        .footer-title-g7s1 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #e91e63;
        }

        .footer-link-b2m8 {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }

        .footer-link-b2m8:hover {
            color: #e91e63;
        }

        .phone-link-x5p9 {
            color: #e91e63;
            text-decoration: none;
            font-weight: bold;
        }

        .modal-overlay-z3k4 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
        }

        .modal-content-l9h6 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-f4j7 {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .modal-close-f4j7:hover {
            color: #333;
        }

        .size-guide-section-q1w8 {
            padding: 60px 2rem;
            background: #fff3e0;
        }

        .size-table-n7v4 {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .size-table-n7v4 th,
        .size-table-n7v4 td {
            padding: 1rem;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .size-table-n7v4 th {
            background: #e91e63;
            color: white;
        }

        @media (max-width: 768px) {
            .nav-menu-r5t7 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-j2k8 {
                font-size: 2rem;
            }
            
            .nav-wrapper-m4p2 {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="nav-container-x7k9">
        <div class="nav-wrapper-m4p2">
            <div class="logo-section-q8w3">LuntrixHub</div>
            <ul class="nav-menu-r5t7">
                <li><a href="#home">Home</a></li>
                <li><a href="#collections">Collections</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#history">Our Story</a></li>
                <li><a href="#reviews">Reviews</a></li>
                <li><a href="#sustainability">Sustainability</a></li>
                <li><a href="#size-guide">Size Guide</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section-b9n1">
        <div class="hero-content-d3f6">
            <h1 class="hero-title-j2k8">Discover Your Perfect Style</h1>
            <p class="hero-subtitle-l4m9">Explore our curated collection of contemporary women's fashion that celebrates individuality and comfort. From everyday essentials to statement pieces, find clothing that speaks to your unique personality. <a href="#collections" class="cta-button-p7q1">Click here to continue</a> browsing our latest arrivals.</p>
            <a href="#collections" class="cta-button-p7q1">Shop Now</a>
            <a href="#about" class="cta-button-p7q1">Learn More</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="content-section-v8x2">
        <h2 class="section-title-z9y4">Why Choose LuntrixHub</h2>
        <div class="features-grid-a1s5">
            <div class="feature-card-h6g3">
                <div class="feature-icon-c4e7">👗</div>
                <h3>Curated Selection</h3>
                <p>Every piece in our collection is carefully selected for quality, style, and versatility. We believe in offering fewer, better options that you'll love wearing again and again.</p>
            </div>
            <div class="feature-card-h6g3">
                <div class="feature-icon-c4e7">🌟</div>
                <h3>Quality Materials</h3>
                <p>We source fabrics that feel as good as they look. From breathable cottons to flowing silks, our materials are chosen for comfort and durability.</p>
            </div>
            <div class="feature-card-h6g3">
                <div class="feature-icon-c4e7">💝</div>
                <h3>Perfect Fit</h3>
                <p>Our comprehensive size guide and detailed measurements ensure you find the perfect fit every time. Comfort meets style in every piece.</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section-n3k7">
        <div class="about-content-w2r9">
            <h2 class="section-title-z9y4">About LuntrixHub</h2>
            <p class="about-text-u5i8">
                At LuntrixHub, we believe that fashion should be accessible, comfortable, and expressive. Our mission is to provide women with clothing that makes them feel confident and beautiful in their own skin. We understand that every woman is unique, which is why our collection spans from casual everyday wear to elegant evening pieces.
            </p>
            <p class="about-text-u5i8">
                Founded with the vision of creating a more inclusive fashion landscape, we focus on versatile pieces that can be mixed, matched, and styled in countless ways. Our team works tirelessly to bring you the latest trends while maintaining timeless appeal.
            </p>
            <a href="#collections" class="cta-button-p7q1">Click here to continue</a>
        </div>
    </section>

    <!-- History Section -->
    <section id="history" class="history-section-t7o4">
        <div class="history-content-y1p6">
            <h2 class="section-title-z9y4">Our Journey</h2>
            <div class="timeline-item-s8d2">
                <div class="timeline-year-f3h9">2019</div>
                <p>LuntrixHub was born from a simple idea: fashion should be fun, accessible, and sustainable. Our founder, Sarah Mitchell, started with a small collection of handpicked pieces from her apartment in Portland.</p>
            </div>
            <div class="timeline-item-s8d2">
                <div class="timeline-year-f3h9">2020</div>
                <p>Despite global challenges, we expanded our online presence and introduced our signature comfort-first approach to women's fashion. Our customer base grew from 100 to over 5,000 satisfied customers.</p>
            </div>
            <div class="timeline-item-s8d2">
                <div class="timeline-year-f3h9">2021</div>
                <p>We launched our sustainability initiative, partnering with eco-conscious manufacturers and introducing our recycling program. This year marked our commitment to responsible fashion.</p>
            </div>
            <div class="timeline-item-s8d2">
                <div class="timeline-year-f3h9">2023</div>
                <p>Today, LuntrixHub serves thousands of women across the country, offering carefully curated collections that celebrate diversity, comfort, and individual style. Our community continues to grow every day.</p>
            </div>
        </div>
    </section>

    <!-- Collections Section -->
    <section id="collections" class="collections-section-v2z6">
        <div class="content-section-v8x2">
            <h2 class="section-title-z9y4">Our Collections</h2>
            <div class="collections-grid-m7p3">
                <div class="collection-item-a9s4">
                    <img src="https://images.pexels.com/photos/1536619/pexels-photo-1536619.jpeg" alt="Casual Wear Collection" class="collection-image-d5f2">
                    <h3>Everyday Essentials</h3>
                    <p>Comfortable, versatile pieces perfect for daily wear. From soft tees to cozy cardigans.</p>
                </div>
                <div class="collection-item-a9s4">
                    <img src="https://images.pexels.com/photos/1926769/pexels-photo-1926769.jpeg" alt="Work Wear Collection" class="collection-image-d5f2">
                    <h3>Professional Chic</h3>
                    <p>Sophisticated pieces that transition seamlessly from office to evening events.</p>
                </div>
                <div class="collection-item-a9s4">
                    <img src="https://images.pexels.com/photos/1040945/pexels-photo-1040945.jpeg" alt="Evening Wear Collection" class="collection-image-d5f2">
                    <h3>Evening Elegance</h3>
                    <p>Statement pieces for special occasions that make you feel extraordinary.</p>
                </div>
                <div class="collection-item-a9s4">
                    <img src="https://images.pexels.com/photos/1598505/pexels-photo-1598505.jpeg" alt="Seasonal Collection" class="collection-image-d5f2">
                    <h3>Seasonal Favorites</h3>
                    <p>Weather-appropriate styles that keep you comfortable and fashionable year-round.</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="#reviews" class="cta-button-p7q1">Click here to continue</a>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="reviews-section-k9m3">
        <div class="content-section-v8x2">
            <h2 class="section-title-z9y4">What Our Customers Say</h2>
            <div class="reviews-grid-x4b7">
                <div class="review-card-q6n1">
                    <div class="stars-rating-j4l8">★★★★★</div>
                    <p>"I absolutely love my purchases from LuntrixHub! The quality is amazing and the fit is perfect. The customer service team was so helpful with sizing questions."</p>
                    <div class="reviewer-name-e8r5">- Emma Rodriguez</div>
                </div>
                <div class="review-card-q6n1">
                    <div class="stars-rating-j4l8">★★★★★</div>
                    <p>"Finally found a brand that understands real women's bodies! The clothes are comfortable, stylish, and well-made. I've recommended LuntrixHub to all my friends."</p>
                    <div class="reviewer-name-e8r5">- Jessica Chen</div>
                </div>
                <div class="review-card-q6n1">
                    <div class="stars-rating-j4l8">★★★★☆</div>
                    <p>"Great selection and fast shipping. The fabrics feel wonderful and the styles are exactly what I was looking for. Will definitely be ordering again!"</p>
                    <div class="reviewer-name-e8r5">- Maria Thompson</div>
                </div>
                <div class="review-card-q6n1">
                    <div class="stars-rating-j4l8">★★★★★</div>
                    <p>"LuntrixHub has become my go-to for work clothes. Professional yet comfortable, and the pieces mix and match beautifully. Excellent value!"</p>
                    <div class="reviewer-name-e8r5">- Amanda Foster</div>
                </div>
                <div class="review-card-q6n1">
                    <div class="stars-rating-j4l8">★★★★★</div>
                    <p>"Love the sustainable approach and the quality of the garments. It's refreshing to find a company that cares about both style and the environment."</p>
                    <div class="reviewer-name-e8r5">- Sarah Williams</div>
                </div>
                <div class="review-card-q6n1">
                    <div class="stars-rating-j4l8">★★★★☆</div>
                    <p>"Beautiful clothes that make me feel confident. The sizing guide was very accurate and everything arrived exactly as described. Highly recommend!"</p>
                    <div class="reviewer-name-e8r5">- Lisa Johnson</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sustainability Section -->
    <section id="sustainability" class="sustainability-section-h1k9">
        <div class="sustainability-content-o6t3">
            <h2 class="section-title-z9y4">Our Commitment to Sustainability</h2>
            <p class="about-text-u5i8">
                At LuntrixHub, we believe fashion should not come at the expense of our planet. We're committed to sustainable practices throughout our supply chain, from sourcing eco-friendly materials to implementing responsible manufacturing processes.
            </p>
            <p class="about-text-u5i8">
                Our sustainability initiatives include partnering with certified sustainable fabric suppliers, minimizing packaging waste, and offering a clothing recycling program for our customers. We're constantly working to reduce our environmental footprint while maintaining the quality and style you love.
            </p>
            <div style="margin-top: 2rem;">
                <img src="https://images.pexels.com/photos/6347919/pexels-photo-6347919.jpeg" alt="Sustainable Fashion" style="width: 100%; max-width: 500px; border-radius: 10px;">
            </div>
        </div>
    </section>

    <!-- Size Guide Section -->
    <section id="size-guide" class="size-guide-section-q1w8">
        <div class="content-section-v8x2">
            <h2 class="section-title-z9y4">Size Guide</h2>
            <p style="text-align: center; margin-bottom: 2rem;">Find your perfect fit with our comprehensive size guide. All measurements are in inches.</p>
            
            <table class="size-table-n7v4">
                <thead>
                    <tr>
                        <th>Size</th>
                        <th>Bust</th>
                        <th>Waist</th>
                        <th>Hips</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>XS</td>
                        <td>32-34</td>
                        <td>24-26</td>
                        <td>34-36</td>
                    </tr>
                    <tr>
                        <td>S</td>
                        <td>34-36</td>
                        <td>26-28</td>
                        <td>36-38</td>
                    </tr>
                    <tr>
                        <td>M</td>
                        <td>36-38</td>
                        <td>28-30</td>
                        <td>38-40</td>
                    </tr>
                    <tr>
                        <td>L</td>
                        <td>38-40</td>
                        <td>30-32</td>
                        <td>40-42</td>
                    </tr>
                    <tr>
                        <td>XL</td>
                        <td>40-42</td>
                        <td>32-34</td>
                        <td>42-44</td>
                    </tr>
                </tbody>
            </table>
            
            <p style="text-align: center; margin-top: 2rem;">
                Need help with sizing? Our customer service team is here to help!
                <a href="#contact" class="cta-button-p7q1">Click here to continue</a>
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer-section-i3w7">
        <div class="footer-content-u8y2">
            <div class="footer-column-r4n6">
                <h3 class="footer-title-g7s1">Contact Us</h3>
                <p>Email: hello@luntrixhub.com</p>
                <p>Phone: <a href="tel:+15551234567" class="phone-link-x5p9">+1 (555) 123-4567</a></p>
                <p>Address: 1234 Fashion Avenue<br>Style District, NY 10001</p>
            </div>
            <div class="footer-column-r4n6">
                <h3 class="footer-title-g7s1">Customer Service</h3>
                <a href="#" class="footer-link-b2m8" onclick="openModal('shipping')">Shipping Info</a>
                <a href="#" class="footer-link-b2m8" onclick="openModal('returns')">Returns & Exchanges</a>
                <a href="#size-guide" class="footer-link-b2m8">Size Guide</a>
                <a href="#" class="footer-link-b2m8" onclick="openModal('faq')">FAQ</a>
            </div>
            <div class="footer-column-r4n6">
                <h3 class="footer-title-g7s1">About</h3>
                <a href="#about" class="footer-link-b2m8">Our Story</a>
                <a href="#sustainability" class="footer-link-b2m8">Sustainability</a>
                <a href="#" class="footer-link-b2m8" onclick="openModal('careers')">Careers</a>
                <a href="#" class="footer-link-b2m8" onclick="openModal('blog')">Blog</a>
            </div>
            <div class="footer-column-r4n6">
                <h3 class="footer-title-g7s1">Legal</h3>
                <a href="#" class="footer-link-b2m8" onclick="openModal('privacy')">Privacy Policy</a>
                <a href="#" class="footer-link-b2m8" onclick="openModal('terms')">Terms of Service</a>
                <a href="#" class="footer-link-b2m8" onclick="openModal('cookies')">Cookie Policy</a>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #555;">
            <p>© 2024 LuntrixHub. All rights reserved.</p>
        </div>
    </footer>

    <!-- Modal for Privacy Policy and Terms -->
    <div id="modal-overlay" class="modal-overlay-z3k4">
        <div class="modal-content-l9h6">
            <span class="modal-close-f4j7" onclick="closeModal()">×</span>
            <div id="modal-body"></div>
        </div>
    </div>

    <script>
        function openModal(type) {
            const modal = document.getElementById('modal-overlay');
            const modalBody = document.getElementById('modal-body');
            
            let content = '';
            
            switch(type) {
                case 'privacy':
                    content = `
                        <h2>Privacy Policy</h2>
                        <p><strong>Last updated: January 2024</strong></p>
                        <h3>Information We Collect</h3>
                        <p>We collect information you provide directly to us, such as when you create an account, make a purchase, or contact us for support.</p>
                        <h3>How We Use Your Information</h3>
                        <p>We use the information we collect to provide, maintain, and improve our services, process transactions, and communicate with you.</p>
                        <h3>Information Sharing</h3>
                        <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy.</p>
                        <h3>Data Security</h3>
                        <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
                        <h3>Contact Us</h3>
                        <p>If you have questions about this Privacy Policy, please contact us at privacy@luntrixhub.com</p>
                    `;
                    break;
                case 'terms':
                    content = `
                        <h2>Terms of Service</h2>
                        <p><strong>Last updated: January 2024</strong></p>
                        <h3>Acceptance of Terms</h3>
                        <p>By accessing and using LuntrixHub, you accept and agree to be bound by the terms and provision of this agreement.</p>
                        <h3>Use License</h3>
                        <p>Permission is granted to temporarily download one copy of the materials on LuntrixHub for personal, non-commercial transitory viewing only.</p>
                        <h3>Disclaimer</h3>
                        <p>The materials on LuntrixHub are provided on an 'as is' basis. LuntrixHub makes no warranties, expressed or implied.</p>
                        <h3>Limitations</h3>
                        <p>In no event shall LuntrixHub or its suppliers be liable for any damages arising out of the use or inability to use the materials on LuntrixHub.</p>
                        <h3>Contact Information</h3>
                        <p>Questions about the Terms of Service should be sent to us at legal@luntrixhub.com</p>
                    `;
                    break;
                case 'shipping':
                    content = `
                        <h2>Shipping Information</h2>
                        <h3>Processing Time</h3>
                                                <p>Orders are processed within 1-2 business days. You will receive a confirmation email once your order ships.</p>
                        <h3>Shipping Options</h3>
                        <p><strong>Standard Shipping:</strong> 5-7 business days</p>
                        <p><strong>Express Shipping:</strong> 2-3 business days</p>
                        <p><strong>Overnight Shipping:</strong> 1 business day</p>
                        <h3>International Shipping</h3>
                        <p>We currently ship to select international destinations. Shipping times vary by location.</p>
                        <h3>Order Tracking</h3>
                        <p>Once your order ships, you'll receive a tracking number to monitor your package's progress.</p>
                    `;
                    break;
                case 'returns':
                    content = `
                        <h2>Returns & Exchanges</h2>
                        <h3>Return Policy</h3>
                        <p>We accept returns within 30 days of purchase. Items must be unworn, unwashed, and in original condition with tags attached.</p>
                        <h3>How to Return</h3>
                        <p>Contact our customer service team to initiate a return. We'll provide you with a prepaid return label.</p>
                        <h3>Exchanges</h3>
                        <p>We're happy to exchange items for a different size or color, subject to availability.</p>
                        <h3>Refund Processing</h3>
                        <p>Refunds are processed within 5-7 business days after we receive your returned item.</p>
                        <h3>Final Sale Items</h3>
                        <p>Some items marked as final sale are not eligible for return or exchange.</p>
                    `;
                    break;
                case 'faq':
                    content = `
                        <h2>Frequently Asked Questions</h2>
                        <h3>How do I determine my size?</h3>
                        <p>Please refer to our detailed size guide. If you're between sizes, we recommend sizing up for comfort.</p>
                        <h3>Do you offer gift cards?</h3>
                        <p>Yes! Gift cards are available in various denominations and never expire.</p>
                        <h3>How can I track my order?</h3>
                        <p>You'll receive a tracking number via email once your order ships.</p>
                        <h3>What payment methods do you accept?</h3>
                        <p>We accept all major credit cards, PayPal, and Apple Pay.</p>
                        <h3>Can I modify my order after placing it?</h3>
                        <p>Please contact us immediately if you need to modify your order. We'll do our best to accommodate changes before shipping.</p>
                    `;
                    break;
                case 'careers':
                    content = `
                        <h2>Careers at LuntrixHub</h2>
                        <h3>Join Our Team</h3>
                        <p>We're always looking for passionate individuals who share our vision of making fashion accessible and sustainable.</p>
                        <h3>Current Openings</h3>
                        <p>• Customer Service Representative</p>
                        <p>• Social Media Coordinator</p>
                        <p>• Warehouse Associate</p>
                        <p>• Fashion Buyer</p>
                        <h3>Benefits</h3>
                        <p>We offer competitive salaries, health benefits, employee discounts, and a collaborative work environment.</p>
                        <h3>How to Apply</h3>
                        <p>Send your resume and cover letter to careers@luntrixhub.com</p>
                    `;
                    break;
                case 'blog':
                    content = `
                        <h2>LuntrixHub Blog</h2>
                        <h3>Style Tips & Trends</h3>
                        <p>Discover the latest fashion trends, styling tips, and outfit inspiration on our blog.</p>
                        <h3>Recent Posts</h3>
                        <p>• "5 Ways to Style Your Favorite Cardigan"</p>
                        <p>• "Sustainable Fashion: Small Changes, Big Impact"</p>
                        <p>• "Building a Capsule Wardrobe That Works"</p>
                        <p>• "From Day to Night: Versatile Pieces for Busy Women"</p>
                        <h3>Subscribe</h3>
                        <p>Stay updated with our latest posts and exclusive content by subscribing to our newsletter.</p>
                    `;
                    break;
                case 'cookies':
                    content = `
                        <h2>Cookie Policy</h2>
                        <h3>What Are Cookies</h3>
                        <p>Cookies are small text files stored on your device when you visit our website. They help us provide you with a better browsing experience.</p>
                        <h3>How We Use Cookies</h3>
                        <p>We use cookies to remember your preferences, analyze site traffic, and personalize content.</p>
                        <h3>Types of Cookies</h3>
                        <p><strong>Essential Cookies:</strong> Necessary for the website to function properly</p>
                        <p><strong>Analytics Cookies:</strong> Help us understand how visitors use our site</p>
                        <p><strong>Marketing Cookies:</strong> Used to deliver relevant advertisements</p>
                        <h3>Managing Cookies</h3>
                        <p>You can control cookies through your browser settings, though this may affect site functionality.</p>
                    `;
                    break;
            }
            
            modalBody.innerHTML = content;
            modal.style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('modal-overlay').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('modal-overlay');
            if (event.target === modal) {
                closeModal();
            }
        }
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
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
        
        // Add some interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to cards
            const cards = document.querySelectorAll('.feature-card-h6g3, .review-card-q6n1, .collection-item-a9s4');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.transition = 'transform 0.3s ease';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Add click tracking for CTA buttons
            const ctaButtons = document.querySelectorAll('.cta-button-p7q1');
            ctaButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // This would typically send analytics data
                    console.log('CTA clicked:', this.textContent);
                });
            });
        });
        
        // Newsletter signup functionality
        function subscribeNewsletter() {
            const email = prompt('Enter your email address to subscribe to our newsletter:');
            if (email && email.includes('@')) {
                alert('Thank you for subscribing! You\'ll receive our latest updates and exclusive offers.');
            } else if (email) {
                alert('Please enter a valid email address.');
            }
        }
        
        // Add newsletter signup to footer
        document.addEventListener('DOMContentLoaded', function() {
            const footerContent = document.querySelector('.footer-content-u8y2');
            const newsletterColumn = document.createElement('div');
            newsletterColumn.className = 'footer-column-r4n6';
            newsletterColumn.innerHTML = `
                <h3 class="footer-title-g7s1">Stay Connected</h3>
                <p style="color: #ccc; margin-bottom: 1rem;">Subscribe to our newsletter for style tips and exclusive offers.</p>
                <button onclick="subscribeNewsletter()" class="cta-button-p7q1" style="padding: 8px 20px; font-size: 0.9rem;">Subscribe</button>
            `;
            footerContent.appendChild(newsletterColumn);
        });
    </script>
</body>
</html>

