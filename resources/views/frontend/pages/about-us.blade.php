@extends('frontend.layouts.master')
@section('title','Sparsh Jewellery || About Us')

@section('main-content')

<style>
/* ===== ABOUT PAGE STYLES ===== */
.about-hero {
    background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url('/frontend/product/e11.jpg') center/cover no-repeat;
    padding: 120px 20px;
    text-align: center;
    color: #fff;
}

.about-hero h1 {
    font-size: 42px;
    font-weight: 700;
    letter-spacing: 1px;
}

.about-hero p {
    font-size: 18px;
    max-width: 700px;
    margin: 15px auto 0;
    line-height: 1.7;
    color: #fff;
}

/* CONTENT SECTION */
.about-content {
    padding: 70px 20px;
    background: #fafafa;
}

.about-wrapper {
    max-width: 1100px;
    margin: auto;
}

.about-box {
    background: #fff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.about-box h2 {
    font-size: 30px;
    margin-bottom: 20px;
    color: #222;
}

.about-box p {
    font-size: 16px;
    color: #555;
    line-height: 1.9;
    margin-bottom: 15px;
}

/* FEATURES */
.about-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    margin-top: 40px;
}

.feature-card {
    background: #fdf6f9;
    padding: 25px;
    border-radius: 8px;
    text-align: center;
    transition: 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.feature-card h4 {
    margin-top: 12px;
    font-size: 18px;
    color: #8F3D96;
}

.feature-card p {
    font-size: 14px;
    color: #666;
    margin-top: 8px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .about-hero h1 {
        font-size: 32px;
    }
    .about-box {
        padding: 25px;
    }
}
</style>

<!-- HERO SECTION -->
<section class="about-hero">
    <h1>About Sparsh Jewellery</h1>
    <p>
        Timeless elegance, crafted with passion — bringing meaningful jewellery
        to modern life across the UK.
    </p>
</section>

<!-- CONTENT SECTION -->
<section class="about-content">
    <div class="about-wrapper">
        <div class="about-box">
            <h2>Our Story</h2>
            <p>
                <strong>Sparsh Jewellery</strong> is a UK-based jewellery brand built on
                elegance, craftsmanship, and emotion. Jewellery is more than an
                accessory — it is a reflection of personal style, culture, and
                cherished moments.
            </p>
            <p>
                From everyday essentials to stunning designs for weddings,
                festivals, and celebrations, each Sparsh piece is thoughtfully
                created to add beauty and confidence to every occasion.
            </p>
            <p>
                Inspired by tradition and shaped by modern trends, our collections
                blend timeless artistry with contemporary sophistication, making
                Sparsh Jewellery perfect for today’s lifestyle.
            </p>

            <!-- FEATURES -->
            <div class="about-features">
                <div class="feature-card">
                    <h4>Premium Quality</h4>
                    <p>Crafted with high-quality materials and refined finishing.</p>
                </div>

                <div class="feature-card">
                    <h4>Elegant Designs</h4>
                    <p>A perfect balance of tradition and modern fashion.</p>
                </div>

                <div class="feature-card">
                    <h4>UK Inspired</h4>
                    <p>Designed to suit the lifestyle and elegance of the UK.</p>
                </div>

                <div class="feature-card">
                    <h4>Trusted Brand</h4>
                    <p>Commitment to authenticity, quality, and customer trust.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
