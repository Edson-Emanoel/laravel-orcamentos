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
        <label for="categoria_servico_id" class="form-label">Categoria</label>
        <select
            class="form-select @error('categoria_servico_id') is-invalid @enderror"
            id="categoria_servico_id"
            name="categoria_servico_id"
            required
        >
            <option value="">Selecione uma categoria</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected((string) old('categoria_servico_id', $servico?->categoria_servico_id) === (string) $categoria->id)>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>
        @error('categoria_servico_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="descricao" class="form-label">Descricao</label>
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
        <label for="unidade_cobranca" class="form-label">Unidade de cobranca</label>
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
        <label for="preco_sugerido" class="form-label">Preco sugerido</label>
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
            <label class="form-check-label" for="ativo">Servico ativo</label>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('servicos.web.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
