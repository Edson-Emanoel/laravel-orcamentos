@php
    $material = $material ?? null;
@endphp

<div class="row g-4">
    <div class="col-md-6">
        <label for="nome" class="form-label">Nome</label>
        <input
            type="text"
            class="form-control @error('nome') is-invalid @enderror"
            id="nome"
            name="nome"
            value="{{ old('nome', $material?->nome) }}"
            required
        >
        @error('nome')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="categoria" class="form-label">Categoria</label>
        <input
            type="text"
            class="form-control @error('categoria') is-invalid @enderror"
            id="categoria"
            name="categoria"
            value="{{ old('categoria', $material?->categoria) }}"
            required
        >
        @error('categoria')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="unidade" class="form-label">Unidade</label>
        <input
            type="text"
            class="form-control @error('unidade') is-invalid @enderror"
            id="unidade"
            name="unidade"
            value="{{ old('unidade', $material?->unidade) }}"
            required
        >
        @error('unidade')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="quantidade" class="form-label">Quantidade</label>
        <input
            type="number"
            step="0.01"
            min="0"
            class="form-control @error('quantidade') is-invalid @enderror"
            id="quantidade"
            name="quantidade"
            value="{{ old('quantidade', $material?->quantidade) }}"
            required
        >
        @error('quantidade')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="preco_referencia" class="form-label">Preço de referência</label>
        <div class="input-group">
            <span class="input-group-text">R$</span>
            <input
                type="number"
                step="0.01"
                min="0"
                class="form-control @error('preco_referencia') is-invalid @enderror"
                id="preco_referencia"
                name="preco_referencia"
                value="{{ old('preco_referencia', $material?->preco_referencia) }}"
            >
            @error('preco_referencia')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch mt-3">
            <input
                type="checkbox"
                class="form-check-input"
                id="ativo"
                name="ativo"
                value="1"
                @checked(old('ativo', $material?->ativo ?? true))
            >
            <label class="form-check-label" for="ativo">Material ativo</label>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('materiais.web.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
