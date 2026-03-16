<?php
require_once __DIR__ . '/includes/db.php';
$stmt = $pdo->query("SELECT * FROM motorbikes ORDER BY created_at DESC LIMIT 3");
$featured_bikes = $stmt->fetchAll();

?>

<?php include __DIR__ . '/includes/header.php'; ?>

<section class="hero-section">
    <div class="container">
        <h1>Experience the Thrill with <span style="color: #e87722;">Pilot Power</span></h1>
        <p class="hero-subtitle">
            Premium motorbike rentals, custom parts, and repair services for both enthusiasts and everyday riders. Your adventure starts here.
        </p>
        <div class="hero-buttons">
            <a href="/pilot%20power/services.php">Book a Bike Now</a>
            <a href="#featured">Explore Fleet</a>
        </div>
    </div>
</section>

<style>
    .btn-primary:hover {
        background-color: #d55c1a !important;
    }
    .stats-card {
        background: var(--bg-card);
        padding: 2rem;
        border-radius: 10px;
        text-align: center;
        transition: transform 0.3s;
    }
    .stats-card:hover {
        transform: translateY(-5px);
    }
    .stats-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #e87722;
    }
</style>

<section class="container py-5">
    <div class="grid grid-stats-4">
        <div class="stats-card">
            <div class="stats-number">500+</div>
            <div style="color: var(--text-muted);">Happy Riders</div>
        </div>
        <div class="stats-card">
            <div class="stats-number">50+</div>
            <div style="color: var(--text-muted);">Premium Bikes</div>
        </div>
        <div class="stats-card">
            <div class="stats-number">10+</div>
            <div style="color: var(--text-muted);">Years Experience</div>
        </div>
        <div class="stats-card">
            <div class="stats-number">24/7</div>
            <div style="color: var(--text-muted);">Customer Support</div>
        </div>
    </div>
</section>
<section id="featured" class="container py-5">
    <h2 class="text-center text-primary mb-3 section-title">Featured Fleet</h2>
    <p class="text-center text-muted mb-4" style="max-width: 600px; margin: 0 auto 2rem;">Choose from our selection of premium, well-maintained motorbikes for your next adventure</p>
    
    <div class="grid">
        <?php foreach ($featured_bikes as $bike): ?>
            <div class="card">
                <img src="/pilot%20power/uploads/<?php echo htmlspecialchars($bike['image'] ?? 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($bike['name']); ?>" class="card-img" onerror="this.src='/images/pilotpower.jpg'">
                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($bike['name']); ?></h3>
                    <div class="card-price">$<?php echo htmlspecialchars($bike['price_per_day']); ?> / day</div>
                    <p class="card-desc"><?php echo htmlspecialchars(substr($bike['description'], 0, 100)) . '...'; ?></p>
                    
                    <?php if ($bike['availability'] === 'Available'): ?>
                        <span class="badge badge-available">Available</span>
                        <a href="/pilot%20power/booking.php?bike_id=<?php echo $bike['id']; ?>" class="btn btn-outline" style="text-align: center;">Book Now</a>
                    <?php else: ?>
                        <span class="badge badge-rented">Currently Rented</span>
                        <button class="btn btn-outline" disabled style="opacity: 0.5; cursor: not-allowed; text-align: center;">Unavailable</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($featured_bikes)): ?>
            <p class="text-center text-muted" style="grid-column: 1 / -1;">No motorbikes available at the moment. Please check back later.</p>
        <?php endif; ?>
    </div>
    
    <div class="text-center mt-3">
        <a href="/pilot%20power/services.php" class="btn btn-outline">View All Motorbikes</a>
    </div>
</section>
<section class="section-pad" style="background-color: var(--bg-card);">
    <div class="container">
        <h2 class="text-center text-primary mb-4 section-title">Our Services</h2>
        <div class="grid grid-3">
            <div class="card" style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏍️</div>
                <h3 class="mb-2">Bike Rentals</h3>
                <p class="text-muted mb-3">Flexible rental options from daily to monthly, with insurance included.</p>
                <a href="/pilot%20power/services.php" class="btn btn-outline" style="display: inline-block;">Browse Bikes</a>
            </div>
            <div class="card" style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🔧</div>
                <h3 class="mb-2">Repair & Maintenance</h3>
                <p class="text-muted mb-3">Expert mechanics, genuine parts, and quick turnaround times.</p>
                <a href="/pilot%20power/contact.php" class="btn btn-outline" style="display: inline-block;">Book Service</a>
            </div>
            <div class="card" style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">⚙️</div>
                <h3 class="mb-2">Custom Parts</h3>
                <p class="text-muted mb-3">Premium aftermarket parts and accessories for your bike.</p>
                <a href="/pilot%20power/about.php" class="btn btn-outline" style="display: inline-block;">Shop Parts</a>
            </div>
        </div>
    </div>
</section>
<section class="section-pad">
    <div class="container">
        <h2 class="text-center text-primary mb-4 section-title">Why Choose Pilot Power?</h2>
        <div class="grid grid-3">
            <div class="stats-card">
                <div style="font-size: 2rem; margin-bottom: 1rem;">✓</div>
                <h3 class="mb-2">Premium Quality</h3>
                <p class="text-muted">All our bikes are strictly maintained to ensure safety and peak performance. Regular servicing and quality checks.</p>
            </div>
            <div class="stats-card">
                <div style="font-size: 2rem; margin-bottom: 1rem;">🛡️</div>
                <h3 class="mb-2">Expert Support</h3>
                <p class="text-muted">Our dedicated team is ready to assist you 24/7 with any issues or queries during your rental period.</p>
            </div>
            <div class="stats-card">
                <div style="font-size: 2rem; margin-bottom: 1rem;">🔒</div>
                <h3 class="mb-2">Secure Booking</h3>
                <p class="text-muted">Fast, transparent, and completely secure online reservation system with instant confirmation.</p>
            </div>
        </div>
    </div>
</section>  
<section class="section-pad" style="background-color: var(--bg-card);">
    <div class="container">
        <h2 class="text-center text-primary mb-4 section-title">What Our Riders Say</h2>
        <div class="grid grid-3">
            <div class="card" style="position: relative;">
                <div style="font-size: 4rem; position: absolute; top: 10px; left: 20px; opacity: 0.2;">"</div>
                <div style="padding: 2rem 1rem; position: relative; z-index: 1;">
                    <p style="margin-bottom: 1.5rem; font-style: italic;">"Amazing experience! The bike was in perfect condition and the staff was super helpful. Will definitely rent again."</p>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 50px; height: 50px; background: #e87722; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">JD</div>
                        <div>
                            <strong>John Doe</strong>
                            <div style="font-size: 0.9rem; color: var(--text-muted);">★ 5/5</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" style="position: relative;">
                <div style="font-size: 4rem; position: absolute; top: 10px; left: 20px; opacity: 0.2;">"</div>
                <div style="padding: 2rem 1rem; position: relative; z-index: 1;">
                    <p style="margin-bottom: 1.5rem; font-style: italic;">"Great selection of bikes and very professional service. The booking process was smooth and hassle-free."</p>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 50px; height: 50px; background: #e87722; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">JS</div>
                        <div>
                            <strong>Jane Smith</strong>
                            <div style="font-size: 0.9rem; color: var(--text-muted);">★ 5/5</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" style="position: relative;">
                <div style="font-size: 4rem; position: absolute; top: 10px; left: 20px; opacity: 0.2;">"</div>
                <div style="padding: 2rem 1rem; position: relative; z-index: 1;">
                    <p style="margin-bottom: 1.5rem; font-style: italic;">"Best rental service in town! Competitive prices and excellent customer support. Highly recommended!"</p>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 50px; height: 50px; background: #e87722; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">MW</div>
                        <div>
                            <strong>Mike Wilson</strong>
                            <div style="font-size: 0.9rem; color: var(--text-muted);">★ 5/5</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad cta-section" style="text-align: center;">
    <div class="container">
        <h2 style="margin-bottom: 1rem;">Ready to Hit the Road?</h2>
        <p style="font-size: 1.2rem; color: var(--text-muted); max-width: 600px; margin: 0 auto 2rem;">Join hundreds of satisfied riders and experience the freedom of the open road with Pilot Power.</p>
        <a href="/pilot%20power/register.php" class="btn btn-primary" style="font-size: 1.2rem; padding: 1rem 2rem;">Create Account & Get 10% Off</a>
    </div>
</section>


<?php include __DIR__ . '/includes/footer.php'; ?>