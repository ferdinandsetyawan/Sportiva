<button {{ $attributes->merge(['type' => 'submit', 'class' => 'sp-btn sp-btn-primary']) }}>
    {{ $slot }}
</button>
