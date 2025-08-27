<div class="mb-3">
    <label class="form-label">{{ $title }}</label>
    <input
        type="{{ $type ?? 'text' }}"
        class="form-control @error($name) is-invalid @enderror"
        name="{{ $name }}"
        placeholder="{{ $placeholder ?? '' }}"
        value="{{ old($name, $value ?? '') }}"
        {{ $attributes }}
    >
    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>