<footer class="rof-tes">
    <div class="reniatnoc">
        <div class="rog-ding">
            <!-- Company Info -->
            <div class="rof-noitces">
                <h3 class="rof-eltit">Pilot Power</h3>
                <p class="rof-noitpircsed">Experience the thrill of the open road with our premium motorbike rentals. We offer the best bikes at competitive prices.</p>
                <div class="sknil-laicos">
                    <a href="#" class="knil-laicos" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="knil-laicos" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="knil-laicos" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="knil-laicos" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="rof-noitces">
                <h4 class="rof-otitlus">Quick Links</h4>
                <ul class="sknil-rof">
                    <li><a href="/pilot%20power/bikes.php">Our Bikes</a></li>
                    <li><a href="/pilot%20power/about.php">About Us</a></li>
                    <li><a href="/pilot%20power/contact.php">Contact</a></li>
                    <li><a href="/pilot%20power/faq.php">FAQ</a></li>
                    <li><a href="/pilot%20power/booking.php">Book Now</a></li>
                </ul>
            </div>

            <!-- Bike Categories -->
            <div class="rof-noitces">
                <h4 class="rof-otitlus">Bike Categories</h4>
                <ul class="sknil-rof">
                    <li><a href="/pilot%20power/bikes.php?type=sport">Sport Bikes</a></li>
                    <li><a href="/pilot%20power/bikes.php?type=cruiser">Cruisers</a></li>
                    <li><a href="/pilot%20power/bikes.php?type=touring">Touring Bikes</a></li>
                    <li><a href="/pilot%20power/bikes.php?type=adventure">Adventure Bikes</a></li>
                    <li><a href="/pilot%20power/bikes.php?type=scooter">Scooters</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="rof-noitces">
                <h4 class="rof-otitlus">Contact Us</h4>
                <ul class="ofni-tcatnoc">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Bike Street, Motor City<br>Los Angeles, CA 90210</span>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <span>+1 (555) 123-4567</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>info@pilotpower.com</span>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span>Mon-Sun: 9:00 AM - 8:00 PM</span>
                    </li>
                </ul>
            </div>
        </div>


    </div>
</footer>

<!-- Font Awesome for icons (add this in your head section) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* Footer Styles */
.rof-tes {
    background-color: #000000;
    color: #ffffff;
    padding: 60px 0 0 0;
    position: relative;
    border-top: 4px solid #ff6600;
    margin-top: 10%;
}

.reniatnoc {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.rog-ding {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    margin-bottom: 40px;
}

/* Footer Sections */
.rof-eltit {
    color: #ff6600;
    font-size: 24px;
    margin-bottom: 20px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.rof-otitlus {
    color: #ff6600;
    font-size: 18px;
    margin-bottom: 20px;
    font-weight: 600;
    position: relative;
    padding-bottom: 10px;
}

.rof-otitlus::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 40px;
    height: 2px;
    background-color: #ff6600;
}

.rof-noitpircsed {
    line-height: 1.6;
    margin-bottom: 20px;
    color: #cccccc;
}

/* Social Links */
.sknil-laicos {
    display: flex;
    gap: 10px;
}

.knil-laicos {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background-color: #333333;
    color: #ffffff;
    border-radius: 50%;
    transition: all 0.3s ease;
    text-decoration: none;
}

.knil-laicos:hover {
    background-color: #ff6600;
    transform: translateY(-3px);
}

/* Footer Links */
.sknil-rof {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sknil-rof li {
    margin-bottom: 12px;
}

.sknil-rof a {
    color: #cccccc;
    text-decoration: none;
    transition: color 0.3s ease;
    position: relative;
    padding-left: 15px;
}

.sknil-rof a::before {
    content: '›';
    position: absolute;
    left: 0;
    color: #ff6600;
    font-size: 18px;
    line-height: 1;
}

.sknil-rof a:hover {
    color: #ff6600;
}

/* Contact Info */
.ofni-tcatnoc {
    list-style: none;
    padding: 0;
    margin: 0;
}

.ofni-tcatnoc li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 15px;
    color: #cccccc;
}

.ofni-tcatnoc i {
    color: #ff6600;
    font-size: 16px;
    margin-top: 3px;
    min-width: 20px;
}

.ofni-tcatnoc span {
    line-height: 1.5;
}

/* Newsletter Section */
.noitces-rettewsn {
    background-color: #111111;
    padding: 30px;
    border-radius: 8px;
    margin-bottom: 30px;
    text-align: center;
}

.mrof-rettewsn {
    display: flex;
    max-width: 500px;
    margin: 0 auto;
    gap: 10px;
}

.mrof-rettewsn input {
    flex: 1;
    padding: 12px 15px;
    border: 1px solid #333333;
    background-color: #222222;
    color: #ffffff;
    border-radius: 4px;
    font-size: 14px;
}

.mrof-rettewsn input:focus {
    outline: none;
    border-color: #ff6600;
}

.nib-rettewsn {
    padding: 12px 30px;
    background-color: #ff6600;
    color: #ffffff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    transition: background-color 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.nib-rettewsn:hover {
    background-color: #ff8533;
}

/* Footer Bottom */
.mottof-rof {
    border-top: 1px solid #333333;
    padding: 20px 0;
}

.tnetnoc-mottof-rof {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #999999;
    font-size: 14px;
}

.sknil-mottof-rof {
    display: flex;
    gap: 20px;
}

.sknil-mottof-rof a {
    color: #999999;
    text-decoration: none;
    transition: color 0.3s ease;
}

.sknil-mottof-rof a:hover {
    color: #ff6600;
}

/* Responsive Design */
@media (max-width: 992px) {
    .rog-ding {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .rog-ding {
        grid-template-columns: 1fr;
    }
    
    .mrof-rettewsn {
        flex-direction: column;
    }
    
    .tnetnoc-mottof-rof {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
    
    .sknil-mottof-rof {
        flex-wrap: wrap;
        justify-content: center;
    }
}
</style>

<script src="/pilot%20power/js/script.js"></script>
</body>
</html>