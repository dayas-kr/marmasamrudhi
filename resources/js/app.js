import Alpine from 'alpinejs'

Alpine.directive('reveal', (el, { expression }, { evaluate }) => {
    el.classList.add('rv');
    el.style.transitionDelay = (expression ? evaluate(expression) : 0) + 'ms';
    const io = new IntersectionObserver(([e]) => {
        if (e.isIntersecting) { el.classList.add('in'); io.disconnect(); }
    }, { threshold: 0.1 });
    io.observe(el);
});

const base = ['Full body massage', 'Herbal steam bath', 'Kizhi massage', 'Head oil, 300 ml', 'Dheharaksha rasungal, 300 ml', 'Face oil, 100 ml'];
const extra = ['Hand and leg massage', 'Marma tools massage', 'Dheharaksha oil, 2 L'];

Alpine.data('marma', () => ({
    open: false, menu: false, scrolled: false,
    // Placeholder photos from Pexels: replace with the client's own
    photo: (id, width) => `https://images.pexels.com/photos/${id}/pexels-photo-${id}.jpeg?auto=compress&cs=tinysrgb&w=${width}`,
    links: [{ label: 'Packages', href: '#packages' }, { label: 'About Marma', href: '#about' }, { label: 'FAQ', href: '#faq' }],
    stats: [{ value: '24', label: 'main therapy branches' }, { value: '12', label: 'sub branches' }, { value: '3BHK', label: 'villa stay' }],
    therapies: ['Uzhichil', 'Kizhi', 'Dhara', 'Pizhichil', 'Lepanam', 'Kettu-valy', 'Marma therapy'],
    concerns: [
        { name: 'Normal massage', url: '/normal-massage', img: 19641816, text: 'A full body massage to rest and renew.' },
        { name: 'Weight loss', url: '/weight-loss', img: 4085450, text: 'A residential course to help you manage excess weight.' },
        { name: 'Weight gain', url: '/weight-gain', img: 11011755, text: 'A residential course to help you build healthy weight.' },
        { name: 'Joint problems', url: '/joint-problems', img: 10894305, text: 'For elbow, hand, foot, neck, knee and rib trouble.' },
        { name: 'Nadu problems', url: '/nadu-problems', img: 6187653, text: 'For the lower back, planned after examination.' },
        { name: 'Peshi problems', url: '/peshi-problems', img: 6187638, text: 'For muscle trouble, planned after examination.' },
    ],
    plans: [
        { name: 'Normal massage', price: '₹9,500', hours: 3, days: '5, 7, 9 or 14', fee: '₹1,000', items: [...base, 'Kashaya head dhara', 'Dheharaksha oil, 1.5 L'] },
        { name: 'Weight care', price: '₹12,500', hours: 4, days: '7, 9, 14 or 21', fee: '₹1,500', items: [...base, ...extra, 'Kashaya head dhara'] },
        { name: 'Joint care', price: '₹18,500', hours: 4, days: '7, 9, 14 or 21', fee: '₹1,500', items: [...base, ...extra, 'Oushadha lepanam', 'Kettuvaly chikitsa'] },
    ],
    faqs: [
        { q: 'How is my treatment decided?', a: 'The Kalari master observes you and chooses the treatment and medicines to suit your body.' },
        { q: 'Where will I stay?', a: 'In an air-conditioned 3BHK villa, included with the package.' },
        { q: 'How do I confirm a booking?', a: 'Pay the booking fee for your package: ₹1,000 for normal massage, ₹1,500 for weight or joint care.' },
        { q: 'What about back or muscle problems?', a: 'Send us the details. We will explain the suitable treatment and its cost.' },
    ],
}));

window.Alpine = Alpine
Alpine.start()