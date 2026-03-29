@php
    $orcamento = $orcamento ?? null;
@endphp

<div class="row g-4">
    <div class="col-md-6">
        <label for="servico_id" class="form-label">Serviço</label>
        <select class="form-select @error('servico_id') is-invalid @enderror" id="servico_id" name="servico_id" required>
            <option value="">Selecione um serviço</option>
            @foreach ($servicos as $servico)
                <option value="{{ $servico->id }}" @selected((string) old('servico_id', $orcamento?->servico_id) === (string) $servico->id)>
                    {{ $servico->nome }} - {{ $servico->categoria }}
                </option>
            @endforeach
        </select>
        @error('servico_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="material_id" class="form-label">Material</label>
        <select class="form-select @error('material_id') is-invalid @enderror" id="material_id" name="material_id" required>
            <option value="">Selecione um material</option>
            @foreach ($materiais as $material)
                <option value="{{ $material->id }}" @selected((string) old('material_id', $orcamento?->material_id) === (string) $material->id)>
                    {{ $material->nome }} - {{ $material->categoria }}
                </option>
            @endforeach
        </select>
        @error('material_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('orcamentos.web.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
