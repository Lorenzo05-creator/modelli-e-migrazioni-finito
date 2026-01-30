<x-layout>
    {{-- Sezione Principale (Hero) --}}
    <div class="container py-5">
        <div class="row align-items-center g-5 py-5">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold lh-1 mb-3 text-dark">Racconta la tua storia digitale.</h1>
                <p class="lead text-muted">
                    Benvenuto su <strong>BLOG.OS</strong>, la piattaforma creata con Laravel per gestire i tuoi contenuti in modo semplice, veloce e professionale. Esplora le idee della nostra community.
                </p>
                <div class="d-grid gap-2 d-md-flex justify-content-md-start mt-4">
                    <a href="{{ route('posts.index') }}" class="btn btn-dark btn-lg px-4 me-md-2 rounded-pill shadow">Esplora Post</a>
                    <a href="{{ route('posts.create') }}" class="btn btn-outline-secondary btn-lg px-4 rounded-pill">Scrivi ora</a>
                </div>
            </div>
            <div class="col-10 col-sm-8 col-lg-6">
                {{-- Immagine placeholder professionale o un'illustrazione --}}
                <img src="https://img.freepik.com/free-vector/blogging-concept-illustration_114360-788.jpg" class="d-block mx-lg-auto img-fluid rounded-5 shadow-lg" alt="Blogging Illustration" width="700" height="500" loading="lazy">
            </div>
        </div>
    </div>

    {{-- Sezione Caratteristiche (Features) --}}
    <div class="container px-4 py-5" id="featured-3">
        <h2 class="pb-2 border-bottom fw-bold">Perché scegliere noi?</h2>
        <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">
            <div class="feature col">
                <div class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-primary bg-gradient fs-2 mb-3 rounded-3 p-2">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <h3 class="fs-4 fw-bold text-dark">Velocità</h3>
                <p class="text-secondary">Grazie a Vite e Laravel, l'esperienza utente è fluida e senza attese inutili. Tutto è ottimizzato.</p>
            </div>
            <div class="feature col">
                <div class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-dark bg-gradient fs-2 mb-3 rounded-3 p-2">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h3 class="fs-4 fw-bold text-dark">Sicurezza</h3>
                <p class="text-secondary">I tuoi dati sono protetti da migrazioni SQL robuste e una gestione delle sessioni sicura al 100%.</p>
            </div>
            <div class="feature col">
                <div class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-secondary bg-gradient fs-2 mb-3 rounded-3 p-2">
                    <i class="bi bi-phone"></i>
                </div>
                <h3 class="fs-4 fw-bold text-dark">Responsive</h3>
                <p class="text-secondary">Che tu sia su smartphone, tablet o PC, il design si adatta perfettamente ad ogni schermo.</p>
            </div>
        </div>
    </div>
</x-layout>