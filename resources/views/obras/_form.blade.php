@php
    $obra = $obra ?? null;
@endphp

<div class="row g-4">
    <div class="col-md-6">
        <label for="cliente_id" class="form-label">Cliente</label>
        <select class="form-select @error('cliente_id') is-invalid @enderror" id="cliente_id" name="cliente_id" required>
            <option value="">Selecione um cliente</option>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected((string) old('cliente_id', $obra?->cliente_id) === (string) $cliente->id)>{{ $cliente->nome }}</option>
            @endforeach
        </select>
        @error('cliente_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" class="form-control @error('nome') is-invalid @enderror" id="nome" name="nome" value="{{ old('nome', $obra?->nome) }}" required>
        @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <input type="text" class="form-control @error('status') is-invalid @enderror" id="status" name="status" value="{{ old('status', $obra?->status ?? 'planejamento') }}">
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="endereco" class="form-label">Endereco</label>
        <input type="text" class="form-control @error('endereco') is-invalid @enderror" id="endereco" name="endereco" value="{{ old('endereco', $obra?->endereco) }}">
        @error('endereco')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="data_inicio" class="form-label">Data de inicio</label>
        <input type="date" class="form-control @error('data_inicio') is-invalid @enderror" id="data_inicio" name="data_inicio" value="{{ old('data_inicio', $obra?->data_inicio?->format('Y-m-d')) }}">
        @error('data_inicio')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="data_fim" class="form-label">Data de fim</label>
        <input type="date" class="form-control @error('data_fim') is-invalid @enderror" id="data_fim" name="data_fim" value="{{ old('data_fim', $obra?->data_fim?->format('Y-m-d')) }}">
        @error('data_fim')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="descricao" class="form-label">Descricao</label>
        <textarea class="form-control @error('descricao') is-invalid @enderror" id="descricao" name="descricao" rows="4">{{ old('descricao', $obra?->descricao) }}</textarea>
        @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">{{ $submitLabel }}</button><a href="{{ route('obras.web.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
