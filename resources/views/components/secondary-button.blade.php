<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-secondary', 'data-ripple' => true]) }}>
    {{ $slot }}
</button>
