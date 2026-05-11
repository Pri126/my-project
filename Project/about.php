<?php
include_once "header.php";
?>
<style>
body { 
    background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 25%, #16213e 50%, #0f3460 75%, #1a1a2e 100%); 
    min-height: 100vh; 
    position: relative;
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(229, 9, 20, 0.08) 0%, rgba(244, 6, 18, 0.05) 50%, rgba(229, 9, 20, 0.08) 100%);
    z-index: -1;
    pointer-events: none;
}

.about-container {
    position: relative;
    z-index: 1;
}

.about-hero {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 4rem 2rem;
    margin-bottom: 4rem;
    margin-top: 2rem;
    text-align: center;
}

.about-hero h1 {
    color: #ffffff;
    font-weight: 700;
    font-size: 3rem;
    margin-bottom: 1rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    animation: fadeInUp 1s ease-out;
}

.about-hero p {
    color: #ffffff;
    font-size: 1.2rem;
    margin-bottom: 0;
    animation: fadeInUp 1s ease-out 0.3s both;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}

.about-story {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 3rem;
    margin-bottom: 4rem;
    margin-top: 3rem;
}

.about-story h2 {
    color: #ffffff;
    font-weight: 700;
    font-size: 2.2rem;
    margin-bottom: 1.2rem;
    text-shadow: 0 3px 6px rgba(0, 0, 0, 0.4);
    letter-spacing: 1px;
    line-height: 1.2;
}

.about-story .text-primary {
    color: #e50914 !important;
}

.about-story .lead {
    color: #ffffff;
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.about-story p {
    color: #ffffff;
    font-size: 1rem;
    line-height: 1.5;
    margin-bottom: 1rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}

.about-stats {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 3rem;
    margin-bottom: 3rem;
    margin-top: 2rem;
}

.about-stat-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    transition: all 0.4s ease;
    height: 100%;
}

.about-stat-card:hover {
    transform: translateY(-8px) scale(1.05);
    background: rgba(255, 255, 255, 0.08);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.about-stat-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #e50914 0%, #f40612 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    color: white;
    box-shadow: 0 8px 25px rgba(229, 9, 20, 0.3);
}

.about-stat-card h5 {
    color: #ffffff;
    font-weight: 700;
    font-size: 1.25rem;
    margin-bottom: 0.5rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}

.about-stat-card p {
    color: #ffffff;
    font-size: 0.95rem;
    margin-bottom: 0;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}

.about-features {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 3rem;
    margin-top: 3rem;
}

.about-feature-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    transition: all 0.4s ease;
    height: 100%;
}

.about-feature-card:hover {
    transform: translateY(-8px) scale(1.02);
    background: rgba(255, 255, 255, 0.08);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.about-feature-card h5 {
    color: #ffffff;
    font-weight: 700;
    font-size: 1.25rem;
    margin-bottom: 0.5rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}

.about-feature-card p {
    color: #ffffff;
    font-size: 0.95rem;
    margin-bottom: 0;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<div class="about-container">
    <div class="about-hero">
        <h1>About Cinevo</h1>
        <p>Redefining the cinematic experience since 2024</p>
    </div>
</div>

<div class="about-story">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-stat-card">
                    <img src="images/image.png" class="w-100 rounded-3" alt="About Cinevo" style="object-fit: cover; height: 300px;">
                </div>
            </div>
            <div class="col-lg-6">
                <span class="text-primary fw-bold small text-uppercase">OUR STORY</span>
                <h2>Passion for Great Cinema</h2>
                <p class="lead">
                    Cinevo started with a simple mission: to make movie booking seamless, fast, and enjoyable. We believe that the magic of cinema starts the moment you decide to watch a film.
                </p>
                <p>
                    Our platform brings together the best theaters, the latest blockbusters, and an intuitive interface to help you find and book your favorite shows in seconds. From blockbuster hits to indie gems, we've got It All.
                </p>
                <div class="row g-4 mt-4">
                    <div class="col-6">
                        <h4 style="color: #ffffff; font-weight: 700; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);">100+</h4>
                        <span class="small" style="color: #ffffff; text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);">Partner Theaters</span>
                    </div>
                    <div class="col-6">
                        <h4 style="color: #ffffff; font-weight: 700; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);">1M+</h4>
                        <span class="small" style="color: #ffffff; text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);">Happy Moviegoers</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="about-stats">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="about-feature-card">
                    <div class="about-stat-icon">
                        <i class="fa fa-ticket"></i>
                    </div>
                    <h5>Easy Booking</h5>
                    <p>Book your tickets in just a few clicks with our streamlined checkout process.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="about-feature-card">
                    <div class="about-stat-icon">
                        <i class="fa fa-couch"></i>
                    </div>
                    <h5>Best Seats</h5>
                    <p>Choose from a wide variety of seat classes including Gold, Platinum, and Box Office.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="about-feature-card">
                    <div class="about-stat-icon">
                        <i class="fa fa-star"></i>
                    </div>
                    <h5>Real Reviews</h5>
                    <p>Read authentic reviews from fellow moviegoers before you book your show.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-primary-subtle { background-color: #dbeafe !important; }
</style>

<?php include_once "footer.php"; ?>