<x-layout>
    <div class="row">
        <div class="col-12 mb-4">
            <h1 class="display-5 fw-bold text-dark">Ultime Notizie</h1>
            <p class="text-muted">Esplora i post caricati nel database.</p>
        </div>

        @foreach($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    @if($post->image)
                        <img src="{{ Storage::url($post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="placeholder">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $post->title }}</h5>
                        <p class="card-text text-secondary">{{ Str::limit($post->body, 100) }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="#" class="btn btn-outline-dark btn-sm">Leggi di più</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-layout>