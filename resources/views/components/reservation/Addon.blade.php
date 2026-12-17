@props(['code', 'addon', 'draft' => []])

@php
    $oldAddons = old('addons', $draft['addon_codes'] ?? []);
    $checked = is_array($oldAddons) && in_array($code, $oldAddons, true);
@endphp

<div class="addon {{ $checked ? 'is-active' : '' }}"
     data-addon="{{ $code }}"
     data-label="{{ $addon['label'] }}"
     data-price="{{ $addon['price'] }}">

    <label class="addon-check">
        <input type="checkbox" name="addons[]" value="{{ $code }}"
               class="form-check-input addon-toggle" @checked($checked)>
        <span>{{ $addon['label'] }}: ₱{{ number_format($addon['price']) }} / {{ $addon['unit'] }}</span>
    </label>

    @isset($addon['note'])
        <small class="addon-note">({{ $addon['note'] }})</small>
    @endisset

    <div class="addon-qty">
        @foreach ($addon['fields'] as $field => $label)
            <label class="addon-qty-field">
                <span>{{ $label }}</span>
                <input type="number" min="1" inputmode="numeric"
                       name="{{ $code }}_{{ $field }}"
                       data-unit="{{ strtolower($label) }}"
                       class="form-control form-control-sm addon-input @error($code . '_' . $field) is-invalid @enderror"
                       value="{{ old($code . '_' . $field, $draft['addon_quantities'][$code . '_' . $field] ?? 1) }}"
                       @disabled(! $checked)>
            </label>
        @endforeach

        <span class="addon-subtotal">= <span data-subtotal>₱0</span></span>
    </div>

    @foreach (array_keys($addon['fields']) as $field)
        @error($code . '_' . $field)
            <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
        @enderror
    @endforeach
</div>
