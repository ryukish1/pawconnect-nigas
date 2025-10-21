<x-app-layout>
    <x-slot name="title">About - PawConnect</x-slot>
    
    <div class="about-container">
        <div class="about-hero">
            <h1>About PawConnect</h1>
            <p class="about-subtitle">Connecting loving families with rescue pets in need</p>
        </div>
        
        <div class="about-content">
            <div class="about-section">
                <h2>Our Mission</h2>
                <p>PawConnect is dedicated to finding loving homes for rescue pets and providing a platform where families can discover their perfect furry companion. We believe every pet deserves a second chance at happiness.</p>
            </div>
            
            <div class="about-section">
                <h2>What We Do</h2>
                <ul>
                    <li>Rescue and rehabilitate abandoned pets</li>
                    <li>Provide medical care and vaccinations</li>
                    <li>Match pets with loving families</li>
                    <li>Support the adoption process</li>
                    <li>Promote responsible pet ownership</li>
                </ul>
            </div>
            
            <div class="about-section">
                <h2>Our Partners</h2>
                <p>We work closely with local animal shelters and rescue organizations to ensure the best care for our pets. Our partner network includes:</p>
                <ul>
                    <li>Quezon City Animal Shelter</li>
                    <li>Philippine Animal Welfare Society (PAWS)</li>
                    <li>Manila Animal Rescue Foundation</li>
                    <li>Local veterinary clinics and pet stores</li>
                </ul>
            </div>
            
            <div class="about-section">
                <h2>Pet Care Resources</h2>
                <p>We provide comprehensive resources for new pet parents:</p>
                <ul>
                    <li>Adoption guides and checklists</li>
                    <li>Pet care tips and best practices</li>
                    <li>Training resources and behavioral advice</li>
                    <li>Emergency contact information</li>
                    <li>Community support groups</li>
                </ul>
            </div>
            
            <div class="about-section">
                <h2>Contact Us</h2>
                <p>If you have any questions or would like to get involved, please don't hesitate to reach out to us.</p>
                <div class="contact-info">
                    <p><strong>Email:</strong> info@pawconnect.com</p>
                    <p><strong>Phone:</strong> (02) 123-4567</p>
                    <p><strong>Address:</strong> 123 Pet Street, Quezon City, Philippines</p>
                    <p><strong>Hours:</strong> Monday - Friday, 9:00 AM - 6:00 PM</p>
                </div>
            </div>
        </div>
    </div>

    <style>
    .about-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
    }

    .about-hero {
        text-align: center;
        margin-bottom: 3rem;
    }

    .about-hero h1 {
        font-size: 2.5rem;
        color: var(--brown-900);
        margin-bottom: 1rem;
    }

    .about-subtitle {
        font-size: 1.2rem;
        color: var(--brown-500);
    }

    .about-section {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: var(--beige-50);
        border-radius: 10px;
        border-left: 4px solid var(--gold-400);
    }

    .about-section h2 {
        color: var(--brown-900);
        margin-bottom: 1rem;
    }

    .about-section p {
        line-height: 1.6;
        color: var(--text);
    }

    .about-section ul {
        padding-left: 1.5rem;
    }

    .about-section li {
        margin-bottom: 0.5rem;
        color: var(--text);
    }

    .contact-info {
        background: white;
        padding: 1rem;
        border-radius: 8px;
        margin-top: 1rem;
    }

    .contact-info p {
        margin-bottom: 0.5rem;
    }
    </style>
</x-app-layout>
