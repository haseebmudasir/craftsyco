<footer style="background: #2c3e50; color: #ecf0f1; padding: 40px 20px; margin-top: 60px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 30px;">
            <!-- Company Info -->
            <div>
                <h3 style="color: #fff; margin-bottom: 15px; font-size: 1.3rem;">CraftsyCo</h3>
                <p style="line-height: 1.6; color: #bdc3c7;">
                    Your one-stop shop for beautiful handmade crafts, customized gifts, and unique products made with passion and creativity.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 style="color: #fff; margin-bottom: 15px; font-size: 1.3rem;">Quick Links</h3>
                <ul style="list-style: none; padding: 0; line-height: 2;">
                    <li><a href="{{ route('home') }}" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Home</a></li>
                    <li><a href="{{ route('gifts') }}" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Gifts</a></li>
                    <li><a href="{{ route('customized') }}" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Customized</a></li>
                    <li><a href="{{ route('contact') }}" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Contact</a></li>
                    <li><a href="{{ route('cart.index') }}" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Shopping Cart</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 style="color: #fff; margin-bottom: 15px; font-size: 1.3rem;">Contact Us</h3>
                <ul style="list-style: none; padding: 0; line-height: 2; color: #bdc3c7;">
                    <li>📧 Email: info@craftsyco.com</li>
                    <li>📞 Phone: +92 300 1234567</li>
                    <li>📍 Address: Karachi, Pakistan</li>
                </ul>
            </div>

            <!-- Social Media -->
            <div>
                <h3 style="color: #fff; margin-bottom: 15px; font-size: 1.3rem;">Follow Us</h3>
                <div style="display: flex; gap: 15px;">
                    <a href="#" style="color: #bdc3c7; font-size: 1.5rem; text-decoration: none; transition: color 0.3s;" title="Facebook">📘</a>
                    <a href="#" style="color: #bdc3c7; font-size: 1.5rem; text-decoration: none; transition: color 0.3s;" title="Instagram">📷</a>
                    <a href="#" style="color: #bdc3c7; font-size: 1.5rem; text-decoration: none; transition: color 0.3s;" title="Twitter">🐦</a>
                </div>
            </div>
        </div>

        <div style="border-top: 1px solid #34495e; padding-top: 20px; text-align: center; color: #95a5a6;">
            <p>&copy; {{ date('Y') }} CraftsyCo. All rights reserved.</p>
        </div>
    </div>
</footer>
