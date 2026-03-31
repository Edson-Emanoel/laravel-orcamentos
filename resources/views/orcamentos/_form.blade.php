@php
    $orcamento = $orcamento ?? null;
@endphp

<div class="row g-4">
    <div class="col-md-6">
        <label for="cliente_id" class="form-label">Cliente</label>
        <select class="form-select @error('cliente_id') is-invalid @enderror" id="cliente_id" name="cliente_id" required>
            <option value="">Selecione um cliente</option>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected((string) old('cliente_id', $orcamento?->cliente_id) === (string) $cliente->id)>
                    {{ $cliente->nome }}{{ $cliente->telefone ? ' - '.$cliente->telefone : '' }}
                </option>
            @endforeach
        </select>
        @error('cliente_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="obra_id" class="form-label">Obra</label>
        <select class="form-select @error('obra_id') is-invalid @enderror" id="obra_id" name="obra_id">
            <option value="">Selecione uma obra</option>
            @foreach ($obras as $obra)
                <option value="{{ $obra->id }}" @selected((string) old('obra_id', $orcamento?->obra_id) === (string) $obra->id)>
                    {{ $obra->nome }}{{ $obra->cliente ? ' - '.$obra->cliente->nome : '' }}
                </option>
            @endforeach
        </select>
        @error('obra_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="servico_id" class="form-label">Servico</label>
        <select class="form-select @error('servico_id') is-invalid @enderror" id="servico_id" name="servico_id">
            <option value="">Selecione um servico</option>
            @foreach ($servicos as $servico)
                <option value="{{ $servico->id }}" @selected((string) old('servico_id', $orcamento?->servico_id) === (string) $servico->id)>
                    {{ $servico->nome }}{{ $servico->categoriaServico ? ' - '.$servico->categoriaServico->nome : '' }}
                </option>
            @endforeach
        </select>
        @error('servico_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="material_id" class="form-label">Material</label>
        <select class="form-select @error('material_id') is-invalid @enderror" id="material_id" name="material_id">
            <option value="">Selecione um material</option>
            @foreach ($materiais as $material)
                <option value="{{ $material->id }}" @selected((string) old('material_id', $orcamento?->material_id) === (string) $material->id)>
                    {{ $material->nome }}{{ $material->categoriaMaterial ? ' - '.$material->categoriaMaterial->nome : '' }}
                </option>
            @endforeach
        </select>
        @error('material_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <input
            type="text"
            class="form-control @error('status') is-invalid @enderror"
            id="status"
            name="status"
            value="{{ old('status', $orcamento?->status ?? 'rascunho') }}"
        >
        @error('status')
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
        >{{ old('descricao', $orcamento?->descricao) }}</textarea>
        @error('descricao')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('orcamentos.web.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
