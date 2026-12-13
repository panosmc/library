// Εκτέλεση αφού φορτωθεί πλήρως το DOM της σελίδας
document.addEventListener('DOMContentLoaded', function () {
    // Εντοπισμός κουμπιού hamburger μενού και λίστας πλοήγησης
    const toggle = document.getElementById('nav-toggle');
    const nav = document.getElementById('main-nav');
    if (!toggle || !nav) return;

    // Άνοιγμα/κλείσιμο μενού
    toggle.addEventListener('click', function () {
        const isOpen = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
});