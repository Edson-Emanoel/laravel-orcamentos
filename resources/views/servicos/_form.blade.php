@php
    $servico = $servico ?? null;
@endphp

<div class="row g-4">
    <div class="col-md-6">
        <label for="nome" class="form-label">Nome</label>
        <input
            type="text"
            class="form-control @error('nome') is-invalid @enderror"
            id="nome"
            name="nome"
            value="{{ old('nome', $servico?->nome) }}"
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
            value="{{ old('categoria', $servico?->categoria) }}"
            required
        >
        @error('categoria')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea
            class="form-control @error('descricao') is-invalid @enderror"
            id="descricao"
            name="descricao"
            rows="4"
        >{{ old('descricao', $servico?->descricao) }}</textarea>
        @error('descricao')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="unidade_cobranca" class="form-label">Unidade de cobrança</label>
        <input
            type="text"
            class="form-control @error('unidade_cobranca') is-invalid @enderror"
            id="unidade_cobranca"
            name="unidade_cobranca"
            value="{{ old('unidade_cobranca', $servico?->unidade_cobranca) }}"
        >
        @error('unidade_cobranca')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="preco_sugerido" class="form-label">Preço sugerido</label>
        <div class="input-group">
            <span class="input-group-text">R$</span>
            <input
                type="number"
                step="0.01"
                min="0"
                class="form-control @error('preco_sugerido') is-invalid @enderror"
                id="preco_sugerido"
                name="preco_sugerido"
                value="{{ old('preco_sugerido', $servico?->preco_sugerido) }}"
            >
            @error('preco_sugerido')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch mt-3">
            <input
                type="checkbox"
                class="form-check-input"
                id="ativo"
                name="ativo"
                value="1"
                @checked(old('ativo', $servico?->ativo ?? true))
            >
            <label class="form-check-label" for="ativo">Serviço ativo</label>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('servicos.web.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
