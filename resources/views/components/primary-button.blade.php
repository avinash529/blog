<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-primary', 'data-ripple' => true]) }}>
    {{ $slot }}
</button>
