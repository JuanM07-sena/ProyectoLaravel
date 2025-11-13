@php
$c = $categoria ?? null;
@endphp

<div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
        value="{{ old('nombre', $c ? $c->nombre : '') }}" required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="col-md-12">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $c ? $c->descripcion : '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>@enderror
</div>