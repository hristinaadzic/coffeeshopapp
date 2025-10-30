@csrf

<div class="mb-3">
    <label for="name" class="form-label fw-bold">Product Name</label>
    <input type="text" name="name" id="name" class="form-control"
           value="{{ old('name', $product->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="description" class="form-label fw-bold">Description</label>
    <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="category_id" class="form-label fw-bold">Category</label>
    <select name="category_id" id="category_id" class="form-select">
        <option value="">-- Select Category --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Price (if no sizes)</label>
    <input type="number" step="0.01" name="price" class="form-control"
           value="{{ old('price', $product->price ?? '') }}">
    <small class="text-muted">Leave empty if product has prices by size.</small>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Sizes & Prices</label>
    <div class="row">
        @foreach($sizes as $size)
            @php
                // pokušaj da uzmemo pivot cenu ako postoji
                $sizePivot = $product->sizes->firstWhere('id', $size->id);
                $sizePrice = $sizePivot ? $sizePivot->pivot->price : '';
            @endphp
            <div class="col-md-4 mb-2">
                <label class="form-label">{{ $size->name }}</label>
                <input type="number" step="0.01"
                       name="sizes[{{ $size->id }}]"
                       class="form-control"
                       value="{{ old("sizes.$size->id", $sizePrice) }}">
            </div>
        @endforeach
    </div>
    <small class="text-muted">If product uses sizes, enter prices here.</small>
</div>

<div class="mb-3">
    <label for="image" class="form-label fw-bold">Image</label>
    <input type="file" name="image" id="image" class="form-control">
    @if(!empty($product->image))
        <div class="mt-2">
            <img src="{{ asset('assets/img/' . $product->image) }}" alt="Product image" class="img-thumbnail" width="150">
        </div>
    @endif
</div>

<div class="mb-3 form-check">
    <input type="checkbox" name="is_active" id="is_active" class="form-check-input"
           value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
    <label for="is_active" class="form-check-label">Active</label>
</div>

<button type="submit" class="btn btn-coffee">Save</button>
<a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
