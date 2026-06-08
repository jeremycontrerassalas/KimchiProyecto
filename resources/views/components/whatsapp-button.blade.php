@props(['message' => 'Hola, quiero hacer un pedido en Kimchi Foods.'])

<a href="{{ whatsapp_link($message) }}" target="_blank" class="whatsapp-float shadow">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="visually-hidden">Pedir por WhatsApp</span>
</a>
