<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-danger', 'data-ripple' => true]) }}>
    {{ $slot }}
</button>
