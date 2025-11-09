<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maas Modern Int'l Group of Schools</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #022C6B;
            --secondary-orange: #FF7F11;
            --tertiary-black: #1A1A1A;
            --light-bg: #F8F9FA;
            --card-bg: #FFFFFF;
            --white-text: #FFFFFF; /* Added for clarity */
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--light-bg);
            color: var(--tertiary-black);
            overflow-x: hidden;
        }

        /* General Styling and Utilities */
        .text-primary-blue { color: var(--primary-blue) !important; }
        .bg-primary-blue { background-color: var(--primary-blue) !important; }
        .text-secondary-orange { color: var(--secondary-orange) !important; }
        .bg-secondary-orange { background-color: var(--secondary-orange) !important; }

        .rounded-3xl { border-radius: 2rem; }
        .shadow-custom { box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); }
        .section-padding { padding: 100px 0; }
        .main-heading { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: clamp(2rem, 6vw, 4.5rem); line-height: 1.2; }
        .sub-heading { font-family: 'Poppins', sans-serif; font-weight: 600; }

        /* Navigation Bar */
        .navbar-custom { transition: background-color 0.4s ease-in-out; }
        .navbar-custom.scrolled { background-color: rgba(2, 44, 107, 0.95); backdrop-filter: blur(5px); }
        .nav-link { color: rgba(255, 255, 255, 0.8) !important; transition: color 0.3s ease; }
        .nav-link:hover { color: var(--secondary-orange) !important; }
        .btn-portal {
            background-color: transparent;
            border: 2px solid var(--secondary-orange);
            color: var(--secondary-orange);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-portal:hover {
            background-color: var(--secondary-orange);
            color: var(--white-text);
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding-top: 72px; 
            background-image: url('https://4kwallpapers.com/images/walls/thumbs_3t/22210.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; 
        }
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        /* Animation Classes */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in-on-scroll { opacity: 0; transform: translateY(20px); transition: opacity 0.8s ease-out, transform 0.8s ease-out; }
        .fade-in-on-scroll.is-visible { opacity: 1; transform: translateY(0); }
        .animated-counter span { font-family: 'Poppins', sans-serif; }

        /* Card and Hover Effects */
        .feature-card {
            border: none;
            background-color: var(--card-bg);
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }
        .icon-circle {
            width: 70px;
            height: 70px;
            background-color: var(--secondary-orange);
            color: white;
            font-size: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            transition: transform 0.3s ease;
        }
        .feature-card:hover .icon-circle { transform: rotateY(180deg); }

        /* Testimonial and News */
        .testimonial-card {
            border: none;
            background-color: var(--card-bg);
            min-height: 250px;
        }
        .news-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .news-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); }
        .news-card img { height: 250px; object-fit: cover; }
        
        /* New: Events and Quick Links Styling */
        .events-list {
            list-style: none;
            padding: 0;
        }
        .events-list li {
            border-left: 3px solid var(--secondary-orange);
            padding-left: 15px;
            margin-bottom: 15px;
            transition: background-color 0.2s;
        }
        .events-list li:hover {
            background-color: #f0f0f5; /* Slight hover to draw attention */
        }
        .quick-link-box {
            background-color: var(--primary-blue);
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 0.5rem;
            transition: background-color 0.3s;
        }
        .quick-link-box:hover {
            background-color: #004d99; /* Darker blue on hover */
        }

        /* Contact Form and Map */
        .contact-card { background-color: white; border: none; }
        .form-control, .form-select { border-radius: 50px; padding: 0.75rem 1.5rem; border: 1px solid #ddd; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 0.25rem rgba(255, 127, 17, 0.25); border-color: var(--secondary-orange); }

        /* Footer */
        .footer { background-color: var(--tertiary-black); color: rgba(255, 255, 255, 0.7); }
        .social-icons a { color: rgba(255, 255, 255, 0.5); font-size: 1.5rem; transition: color 0.3s ease; }
        .social-icons a:hover { color: var(--secondary-orange); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top py-3 navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#">Maas Modern</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#admissions">Admissions</a></li> <li class="nav-item"><a class="nav-link" href="#academics">Academics</a></li>
                    <li class="nav-item"><a class="nav-link" href="#events-links">Events</a></li> <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <a href="#" class="btn btn-portal rounded-pill ms-lg-3">Login to Portal <i class="fas fa-sign-in-alt ms-2"></i></a>
            </div>
        </div>
    </nav>

    <header id="home" class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container text-center position-relative z-1">
            <h1 class="main-heading">Maas Modern Int'l Group of Schools</h1>
            <p class="lead mt-3 mb-4 fw-light">
                Where Excellence Meets Innovation in Every Child.
            </p>
            <a href="#admissions" class="btn btn-secondary-orange rounded-pill px-5 py-3 text-white">Apply Now <i class="fas fa-paper-plane ms-2"></i></a>
        </div>
    </header>

    <section id="why-us" class="section-padding fade-in-on-scroll">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="main-heading text-primary-blue mb-4">Why Maas Modern is the Right Choice</h2>
                    <p class="lead mb-4">
                        We don't just teach subjects; we inspire a love for learning. Our approach is built on three core pillars that ensure every student thrives.
                    </p>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-award fa-2x text-secondary-orange me-3 mt-1"></i>
                                <div>
                                    <h5 class="sub-heading text-primary-blue">Proven Academic Excellence</h5>
                                    <p class="small text-muted">Consistently ranked in the top 5% for national examination results over the past five years.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-user-friends fa-2x text-secondary-orange me-3 mt-1"></i>
                                <div>
                                    <h5 class="sub-heading text-primary-blue">Exceptional Student-Teacher Ratio</h5>
                                    <p class="small text-muted">A ratio of 10:1 ensures personalized attention for every student's unique needs.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-shield-alt fa-2x text-secondary-orange me-3 mt-1"></i>
                                <div>
                                    <h5 class="sub-heading text-primary-blue">Unwavering Commitment to Safety</h5>
                                    <p class="small text-muted">State-of-the-art security systems and dedicated staff ensure a safe learning environment.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-globe fa-2x text-secondary-orange me-3 mt-1"></i>
                                <div>
                                    <h5 class="sub-heading text-primary-blue">Global Perspective</h5>
                                    <p class="small text-muted">We prepare students for a globalized world through international exchange programs and a diverse curriculum.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1 text-center">
                    <img src="https://placehold.co/600x600/022C6B/FFFFFF?text=OUR+MISSION+IMAGE" class="img-fluid rounded-3xl shadow-custom" alt="Students in class">
                </div>
            </div>
        </div>
    </section>

    <section id="admissions" class="bg-primary-blue text-white py-5 fade-in-on-scroll">
        <div class="container text-center">
            <h2 class="sub-heading display-5 fw-bold mb-3">Ready to Join Maas Modern?</h2>
            <p class="lead mb-4">The future of your child starts here. Explore our admissions process and schedule a visit.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="#" class="btn btn-secondary-orange rounded-pill px-5 py-3 text-white fw-bold"><i class="fas fa-file-alt me-2"></i> Start Application</a>
                <a href="#" class="btn btn-outline-light rounded-pill px-5 py-3 fw-bold"><i class="fas fa-calendar-alt me-2"></i> Book a Tour</a>
            </div>
        </div>
    </section>

    <section class="bg-secondary-orange text-white text-center py-5 fade-in-on-scroll">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6 animated-counter">
                    <h3 class="display-4 fw-bold mb-0" data-target="1500">0</h3>
                    <p>Students</p>
                </div>
                <div class="col-md-3 col-6 animated-counter">
                    <h3 class="display-4 fw-bold mb-0" data-target="150">0</h3>
                    <p>Teachers</p>
                </div>
                <div class="col-md-3 col-6 animated-counter">
                    <h3 class="display-4 fw-bold mb-0" data-target="25">0</h3>
                    <p>Years of Excellence</p>
                </div>
                <div class="col-md-3 col-6 animated-counter">
                    <h3 class="display-4 fw-bold mb-0" data-target="100">0%</h3>
                    <p>University Admission</p>
                </div>
            </div>
        </div>
    </section>

    <section id="academics" class="section-padding fade-in-on-scroll">
        <div class="container">
            <h2 class="text-center main-heading text-primary-blue mb-5">Our Academic Programs</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card p-4 text-center rounded-3xl shadow-sm">
                        <div class="icon-circle"><i class="fas fa-baby"></i></div>
                        <h5 class="sub-heading">Early Years Foundation</h5>
                        <p class="text-muted small">A nurturing environment for play-based learning and early development.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card p-4 text-center rounded-3xl shadow-sm">
                        <div class="icon-circle"><i class="fas fa-book-reader"></i></div>
                        <h5 class="sub-heading">Primary School</h5>
                        <p class="text-muted small">Building strong literacy and numeracy foundations with a focus on critical thinking.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card p-4 text-center rounded-3xl shadow-sm">
                        <div class="icon-circle"><i class="fas fa-atom"></i></div>
                        <h5 class="sub-heading">High School & Science</h5>
                        <p class="text-muted small">Advanced curriculum preparing students for higher education and professional careers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="events-links" class="section-padding pt-0 fade-in-on-scroll">
        <div class="container">
            <h2 class="text-center main-heading text-primary-blue mb-5">Events & Essential Resources</h2>
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="card p-4 rounded-3xl shadow-custom h-100">
                        <h3 class="sub-heading text-primary-blue mb-4"><i class="fas fa-calendar-check me-2"></i> Upcoming Events</h3>
                        <ul class="events-list">
                            <li>
                                <p class="mb-0 fw-bold">PTA Meeting: Curriculum Review</p>
                                <small class="text-muted"><i class="fas fa-clock me-1"></i> Thursday, Dec 5th, 6:00 PM | <i class="fas fa-map-marker-alt me-1"></i> Main Auditorium</small>
                            </li>
                            <li>
                                <p class="mb-0 fw-bold">School Holiday: Founders' Day</p>
                                <small class="text-muted"><i class="fas fa-calendar-day me-1"></i> Monday, Dec 9th</small>
                            </li>
                            <li>
                                <p class="mb-0 fw-bold">End-of-Term Concert & Award Ceremony</p>
                                <small class="text-muted"><i class="fas fa-clock me-1"></i> Friday, Dec 13th, 10:00 AM | <i class="fas fa-map-marker-alt me-1"></i> School Hall</small>
                            </li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary mt-3 rounded-pill align-self-start">View Full Calendar</a>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card p-4 rounded-3xl shadow-custom h-100 bg-light-bg">
                        <h3 class="sub-heading text-primary-blue mb-4"><i class="fas fa-link me-2"></i> Important Links</h3>
                        <div class="row g-3">
                            <div class="col-12">
                                <a href="#" class="quick-link-box text-decoration-none d-block">
                                    <i class="fas fa-user-tie fa-2x mb-2"></i>
                                    <p class="fw-bold mb-0">Staff Directory</p>
                                </a>
                            </div>
                            <div class="col-12">
                                <a href="#" class="quick-link-box text-decoration-none d-block">
                                    <i class="fas fa-utensils fa-2x mb-2"></i>
                                    <p class="fw-bold mb-0">Lunch Menu</p>
                                </a>
                            </div>
                            <div class="col-12">
                                <a href="#" class="quick-link-box text-decoration-none d-block">
                                    <i class="fas fa-running fa-2x mb-2"></i>
                                    <p class="fw-bold mb-0">Athletics Schedules</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="section-padding bg-light-bg fade-in-on-scroll">
        <div class="container">
            <h2 class="text-center main-heading text-primary-blue mb-5">Moments at Maas Modern</h2>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <a href="https://placehold.co/1000x800/0A2E59/FFFFFF?text=Students+in+lab" data-bs-toggle="modal" data-bs-target="#imageModal">
                        <img src="https://placehold.co/600x480/0A2E59/FFFFFF?text=Students+in+lab" class="img-fluid rounded-3xl shadow-sm w-100" alt="Students in a laboratory">
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="https://placehold.co/1000x800/FF7F11/FFFFFF?text=Sports+Day" data-bs-toggle="modal" data-bs-target="#imageModal">
                        <img src="https://placehold.co/600x480/FF7F11/FFFFFF?text=Sports+Day" class="img-fluid rounded-3xl shadow-sm w-100" alt="Students at sports day">
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="https://placehold.co/1000x800/1A1A1A/FFFFFF?text=Art+Class" data-bs-toggle="modal" data-bs-target="#imageModal">
                        <img src="https://placehold.co/600x480/1A1A1A/FFFFFF?text=Art+Class" class="img-fluid rounded-3xl shadow-sm w-100" alt="Students in an art class">
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="https://placehold.co/1000x800/022C6B/FFFFFF?text=School+Hall" data-bs-toggle="modal" data-bs-target="#imageModal">
                        <img src="https://placehold.co/600x480/022C6B/FFFFFF?text=School+Hall" class="img-fluid rounded-3xl shadow-sm w-100" alt="School Hall">
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="https://placehold.co/1000x800/FF7F11/FFFFFF?text=Reading+Corner" data-bs-toggle="modal" data-bs-target="#imageModal">
                        <img src="https://placehold.co/600x480/FF7F11/FFFFFF?text=Reading+Corner" class="img-fluid rounded-3xl shadow-sm w-100" alt="Students reading">
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="https://placehold.co/1000x800/1A1A1A/FFFFFF?text=Robotics+Club" data-bs-toggle="modal" data-bs-target="#imageModal">
                        <img src="https://placehold.co/600x480/1A1A1A/FFFFFF?text=Robotics+Club" class="img-fluid rounded-3xl shadow-sm w-100" alt="Robotics Club">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="news" class="section-padding fade-in-on-scroll">
        <div class="container">
            <h2 class="text-center main-heading text-primary-blue mb-5">Latest News & Announcements</h2>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card news-card h-100 rounded-3xl overflow-hidden shadow-sm">
                        <img src="https://placehold.co/600x400/022C6B/FFFFFF?text=Career+Day" class="card-img-top" alt="Career Day Event">
                        <div class="card-body">
                            <h5 class="card-title sub-heading text-primary-blue">Career Day Inspires Future Leaders</h5>
                            <p class="card-text text-muted small">October 26, 2025</p>
                            <p class="card-text">Our students gained valuable insights from industry professionals at our annual career day event.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card news-card h-100 rounded-3xl overflow-hidden shadow-sm">
                        <img src="https://placehold.co/600x400/FF7F11/FFFFFF?text=Scholarship+Winners" class="card-img-top" alt="Scholarship Winners">
                        <div class="card-body">
                            <h5 class="card-title sub-heading text-primary-blue">Celebrating Our 2025 Scholarship Winners</h5>
                            <p class="card-text text-muted small">October 15, 2025</p>
                            <p class="card-text">We congratulate the deserving students who have been awarded scholarships for their outstanding achievements.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card news-card h-100 rounded-3xl overflow-hidden shadow-sm">
                        <img src="https://placehold.co/600x400/1A1A1A/FFFFFF?text=Admissions+Open" class="card-img-top" alt="Admissions announcement">
                        <div class="card-body">
                            <h5 class="card-title sub-heading text-primary-blue">Admissions for 2026/2027 Now Open!</h5>
                            <p class="card-text text-muted small">October 1, 2025</p>
                            <p class="card-text">We are now accepting applications for the new academic year. Secure a spot for your child in our thriving community.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-primary-blue text-white fade-in-on-scroll">
        <div class="container">
            <h2 class="text-center main-heading mb-5">Our Community's Voice</h2>
            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="d-flex flex-column align-items-center text-center px-4">
                            <div class="d-flex justify-content-center mb-3">
                                <img src="https://placehold.co/80x80/FF7F11/FFFFFF?text=P1" class="rounded-circle me-3" alt="Parent 1">
                                <div>
                                    <h5 class="fw-bold mb-0">Jane Doe</h5>
                                    <p class="small text-muted">Parent of a Primary School Student</p>
                                </div>
                            </div>
                            <blockquote class="blockquote fst-italic">
                                "Maas Modern's personalized approach has truly transformed my daughter's confidence. The teachers are not just educators; they are mentors who genuinely care."
                            </blockquote>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="d-flex flex-column align-items-center text-center px-4">
                            <div class="d-flex justify-content-center mb-3">
                                <img src="https://placehold.co/80x80/FF7F11/FFFFFF?text=P2" class="rounded-circle me-3" alt="Parent 2">
                                <div>
                                    <h5 class="fw-bold mb-0">John Smith</h5>
                                    <p class="small text-muted">Parent of a High School Student</p>
                                </div>
                            </div>
                            <blockquote class="blockquote fst-italic">
                                "The STEM program at Maas Modern is world-class. My son's passion for robotics has grown exponentially thanks to the school's state-of-the-art facilities and dedicated faculty."
                            </blockquote>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <section id="contact" class="section-padding bg-light-bg fade-in-on-scroll">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2 class="main-heading text-primary-blue mb-4">Get in Touch</h2>
                    <p class="lead mb-4">We'd love to hear from you. Fill out the form below or find us on the map.</p>
                    <div class="card contact-card p-4 rounded-3xl shadow-custom">
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-secondary-orange text-white rounded-pill px-5 py-3 mt-3">Send Message</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="main-heading text-primary-blue mb-4 d-none d-lg-block"></h2>
                    <div class="card contact-card h-100 p-0 rounded-3xl overflow-hidden shadow-custom">
                        <iframe src="https://maps.google.com/maps?q=School%20Lane,%20City&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Maas Modern</h5>
                    <p class="small">Building the future, one student at a time.</p>
                    <div class="social-icons">
                        <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled small">
                        <li><a href="#admissions" class="text-white text-decoration-none py-1 d-block">Admissions</a></li>
                        <li><a href="#academics" class="text-white text-decoration-none py-1 d-block">Academics</a></li>
                        <li><a href="#events-links" class="text-white text-decoration-none py-1 d-block">Events & Resources</a></li>
                        <li><a href="#gallery" class="text-white text-decoration-none py-1 d-block">Gallery</a></li>
                        <li><a href="#news" class="text-white text-decoration-none py-1 d-block">News</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Contact Info</h5>
                    <ul class="list-unstyled small">
                        <li><i class="fas fa-map-marker-alt me-2"></i>123 School Lane, City, State, 12345</li>
                        <li><i class="fas fa-envelope me-2"></i><a href="mailto:info@maasmodern.edu" class="text-white text-decoration-none">info@maasmodern.edu</a></li>
                        <li><i class="fas fa-phone-alt me-2"></i><a href="tel:+1234567890" class="text-white text-decoration-none">+1 (234) 567-890</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 border-secondary-orange">
            <div class="text-center small">
                <p class="mb-0">© 2024 Maas Modern Int'l Group of Schools. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0">
                    <img src="" class="img-fluid rounded-3xl" id="modalImage" alt="Gallery image">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Navbar transition on scroll
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Fade-in-on-scroll animation observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    // Only unobserve sections, not the animated counters which use their own observer
                    if (!entry.target.classList.contains('animated-counter')) {
                        observer.unobserve(entry.target);
                    }
                }
            });
        }, { threshold: 0.2 });

        document.querySelectorAll('.fade-in-on-scroll').forEach(section => {
            observer.observe(section);
        });

        // Animated counters
        const counters = document.querySelectorAll('.animated-counter h3');
        counters.forEach(counter => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const target = +counter.getAttribute('data-target');
                        const isPercentage = counter.textContent.includes('%');
                        let count = 0;
                        const updateCount = () => {
                            const increment = target / 200;
                            if (count < target) {
                                count += increment;
                                counter.textContent = Math.ceil(count) + (isPercentage ? '%' : '');
                                requestAnimationFrame(updateCount);
                            } else {
                                counter.textContent = target + (isPercentage ? '%' : '');
                            }
                        };
                        updateCount();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.8 });
            observer.observe(counter);
        });

        // Gallery Modal
        const imageModal = document.getElementById('imageModal');
        imageModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const imageUrl = button.getAttribute('href');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageUrl;
        });
    </script>
</body>
</html>