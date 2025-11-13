@php
$p = $producto ?? null;
@endphp

<div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
        value="{{ old('nombre', $p ? $p->nombre : '') }}" required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="col-md-3">
    <label class="form-label">Precio</label>
    <input type="number" step="0.01" min="0" name="precio" class="form-control @error('precio') is-invalid @enderror" 
        value="{{ old('precio', $p ? $p->precio : '') }}" required>
    @error('precio')
        <div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="col-md-3">
    <label class="form-label">Stock</label>
    <input type="number" min="0" name="stock" class="form-control @error('stock') is-invalid @enderror" 
        value="{{ old('stock', $p ? $p->stock : '') }}" required>
    @error('stock')
        <div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="col-md-12">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $p? $p->descripcion : '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="col">
    <label class="form-label">Categoria</label>
    <select name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror">
    <option value="">Seleccione...</option>
    @foreach($categorias as $c)
        <option value="{{ $c->id }}" {{ old('categoria_id', $producto->categoria_id ?? '') == $c->id ? 'selected' : '' }}>
          {{ $c->nombre }}
        </option>
      @endforeach
</select>

</div>