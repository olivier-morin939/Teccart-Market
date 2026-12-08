<section class="order-confirmation" aria-labelledby="order-confirmation-title">
    <span class="order-confirmation-icon" aria-hidden="true">✓</span>
    <div>
        <h2 id="order-confirmation-title">Merci pour votre commande !</h2>
        <p>Votre achat a été confirmé.</p>
        <p>Commande n° {{ $order->id }} · {{ $order->listing?->article?->title ?? 'Article commandé' }}
            · <strong>{{ number_format($order->total_price, 2, ',', ' ') }}&nbsp;$</strong>
        </p>
    </div>
</section>
