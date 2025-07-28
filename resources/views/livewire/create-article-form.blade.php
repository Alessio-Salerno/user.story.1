<div class="bg-body-tertiary shadow rounded p-5 mb-5">
    @if(session()->has('success'))
        <div class="alert alert-success text-center mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="store">
        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" wire:model.blur="title">
            @error('title')
                <p class="mt-1 small text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descrizione</label>
            <textarea id="description" rows="5" 
                class="form-control @error('description') is-invalid @enderror" wire:model.blur="description"></textarea>
            @error('description')
                <p class="mt-1 small text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Prezzo</label>
            <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" wire:model.blur="price">
            @error('price')
                <p class="mt-1 small text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <select id="category" wire:model.blur="category" class="form-control @error('category') is-invalid @enderror">
                <option label disabled selected>Scegli una categoria</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category')
                <p class="mt-1 small text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary">Crea</button>
        </div>
    </form>
</div>