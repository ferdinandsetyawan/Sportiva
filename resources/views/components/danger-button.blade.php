<button {{ $attributes->merge(['type' => 'submit', 'class' => 'sp-btn sp-btn-danger']) }}>
    {{ $slot }}
</button>
