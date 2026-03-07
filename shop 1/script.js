/**
 * PharmaHub – Quick View Product Script
 * Used by: quick-view.html
 */

const PRODUCTS = {
    actilife:       { name: "ActiLife Premium",         category: "Supplements",  image: "img/actilife.jpg",         price: "200.00", description: "A complete nutritional supplement to boost vitality and support daily health." },
    amoxicillin:    { name: "Amoxicillin Pro",           category: "Antibiotics",  image: "img/amoxicillin.jpg",      price: "150.00", description: "Amoxicillin is a widely used broad-spectrum antibiotic that treats various bacterial infections such as ear, nose, throat, skin, urinary tract, and respiratory infections. It works by stopping the growth of bacteria and is commonly prescribed because of its effectiveness and mild side effects." },
    aspirin:        { name: "Aspirin Plus",              category: "Pain Relief",  image: "img/aspirin.jpg",          price: "200.00", description: "Aspirin is a time-tested pain reliever that also serves as an anti-inflammatory and antipyretic. In low doses it is used to reduce the risk of heart attack and stroke. It helps relieve pain from headaches, muscle aches, and arthritis. Not recommended for children." },
    "vitam-c":      { name: "Premium Vitamin C",         category: "Vitamins",     image: "img/vitam-c.webp",         price: "20.00",  description: "Vitamin C, also known as ascorbic acid, supports the immune system and helps the body fight infections. It is an antioxidant that aids tissue repair, skin health, and iron absorption." },
    paracetamol:    { name: "Premium Paracetamol",       category: "Pain Relief",  image: "img/paracetamol.webp",     price: "200.00", description: "Paracetamol relieves mild to moderate pain and reduces fever. Effective for headaches, muscle aches, backaches and menstrual cramps. Gentle on the stomach." },
    ibuprofen:      { name: "Premium Ibuprofen",         category: "Pain Relief",  image: "img/ibuprofen.png",        price: "200.00", description: "Ibuprofen is an NSAID used to relieve pain, reduce inflammation, and bring down fever. Commonly used for toothaches, muscle pain, arthritis and menstrual cramps. Take with food." },
    diclofenac:     { name: "Premium Diclofenac",        category: "Pain Relief",  image: "img/diclofenac.png",       price: "200.00", description: "Diclofenac is a powerful NSAID for moderate pain from inflammatory conditions such as arthritis, migraines and joint pain. Available in tablet, gel and injection form." },
    diphenhydramine:{ name: "Premium Diphenhydramine",   category: "Cold and Flu", image: "img/diphenhydramine.png",  price: "200.00", description: "Diphenhydramine is an antihistamine that relieves allergy symptoms, hay fever and the common cold. Also effective for nausea, motion sickness and insomnia." },
    lora:           { name: "Premium Loratadine",        category: "Cold and Flu", image: "img/lora.webp",            price: "200.00", description: "Loratadine is a non-drowsy antihistamine for allergic symptoms like sneezing and itchy eyes. Provides 24-hour relief without causing drowsiness." },
    pseudo:         { name: "Premium Pseudoephedrine",   category: "Cold and Flu", image: "img/pseudo.png",           price: "200.00", description: "Pseudoephedrine is a decongestant that relieves nasal and sinus congestion caused by colds, allergies or hay fever. Works by shrinking blood vessels in nasal passages." },
    azithromycin:   { name: "Premium Azithromycin",      category: "Antibiotics",  image: "img/azithromycin.jpg",     price: "200.00", description: "Azithromycin is a broad-spectrum antibiotic treating respiratory, ear, skin and sexually transmitted infections. Taken once daily with long-lasting effects." },
    metronidazole:  { name: "Premium Metronidazole",     category: "Antibiotics",  image: "img/metronidazole.jpg",    price: "200.00", description: "Metronidazole is an antibiotic effective against anaerobic bacteria and certain parasites. Used for stomach, liver, skin, joint and dental infections." },
    ciproflox:      { name: "Premium Ciprofloxacin",     category: "Antibiotics",  image: "img/ciproflox.png",        price: "200.00", description: "Ciprofloxacin is a fluoroquinolone antibiotic treating urinary tract, respiratory and gastrointestinal infections. Known for rapid and effective action." },
    angelherbal:    { name: "Angel Herbal Mixture",      category: "Herbal",       image: "img/angelherbal.jpg",      price: "200.00", description: "Angel Herbal Mixture is a natural tonic formulated to detoxify the body, boost the immune system and improve overall vitality. Traditionally used for malaria symptoms and general body wellness." },
    masada:         { name: "Masada Herbal Mixture",     category: "Herbal",       image: "img/masada.png",           price: "200.00", description: "Masada Herbal Mixture supports digestive health and strengthens the body's natural defences. Known for relieving stomach discomfort and providing energy." },
    mighty:         { name: "Mighty Herbal",             category: "Herbal",       image: "img/mighty.jpg",           price: "200.00", description: "Mighty Herbal is a premium blend of natural herbs for holistic wellness, energy restoration and immune support." }
};

document.addEventListener('DOMContentLoaded', () => {

    // ── Quick-View page logic ────────────────────────────────────────────────
    const productSection = document.getElementById('prodetails');
    if (productSection) {
        const urlParams = new URLSearchParams(window.location.search);
        const productId = urlParams.get('id');

        if (productId && PRODUCTS[productId]) {
            const p = PRODUCTS[productId];

            document.getElementById('product-name').textContent     = p.name;
            document.getElementById('product-category').textContent = p.category;
            document.getElementById('product-price').textContent    = 'Ghc' + p.price;

            const img = document.getElementById('product-image');
            img.src = p.image;
            img.alt = p.name;

            // Read-more description
            const SHORT = 120;
            const shortDesc = p.description.length > SHORT ? p.description.substring(0, SHORT) : p.description;
            const moreDesc  = p.description.length > SHORT ? p.description.substring(SHORT) : '';

            document.getElementById('short-desc').textContent = shortDesc;
            document.getElementById('more-desc').textContent  = moreDesc;

            const readMoreBtn = document.getElementById('read-more-btn');
            const dots        = document.getElementById('dots');
            if (!moreDesc) {
                readMoreBtn.style.display = 'none';
                if (dots) dots.style.display = 'none';
            }

            readMoreBtn.addEventListener('click', function () {
                const moreText = document.getElementById('more-desc');
                const isHidden = moreText.style.display === 'none' || moreText.style.display === '';
                moreText.style.display  = isHidden ? 'inline' : 'none';
                if (dots) dots.style.display = isHidden ? 'none' : 'inline';
                this.textContent = isHidden ? 'Read less' : 'Read more';
            });

            // Add-to-cart on quick-view page
            const addBtn = document.getElementById('add-to-cart-btn');
            if (addBtn) {
                addBtn.addEventListener('click', () => {
                    const qty = parseInt(document.querySelector('#prodetails input[type=number]')?.value || 1);
                    for (let i = 0; i < qty; i++) {
                        addToCart(productId, p.name, p.price, p.image);
                    }
                });
            }

        } else {
            productSection.innerHTML = '<h2 style="text-align:center;padding:40px">Product not found.</h2>';
        }
    }

    // ── Shop page – wire up Add-to-Cart buttons ──────────────────────────────
    document.querySelectorAll('.add-to-cart[data-id]').forEach(btn => {
        btn.addEventListener('click', () => {
            const { id, name, price, image } = btn.dataset;
            addToCart(id, name, price, image);
        });
    });

    updateCartCount();
});
