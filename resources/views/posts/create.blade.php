<x-layout>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0 p-4">
                <h2 class="fw-bold mb-4">Crea un nuovo post</h2>
                <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Titolo dell'articolo</label>
                        <input type="text" name="title" class="form-control" placeholder="Inserisci titolo...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Contenuto</label>
                        <textarea name="body" class="form-control" rows="6" placeholder="Di cosa vuoi parlare?"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Immagine di copertina</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark btn-lg">Pubblica Post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>