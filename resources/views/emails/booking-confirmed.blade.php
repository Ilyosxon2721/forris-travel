@include('emails._header', ['subject' => 'Бронирование подтверждено'])

<h2>Бронирование подтверждено!</h2>
<p style="margin-bottom:24px">Здравствуйте! Ваше бронирование успешно оформлено. Ниже приведены детали.</p>

<div style="background:#F8FAFD;border-radius:12px;padding:20px;margin-bottom:24px">
  <div style="font-size:13px;color:#64748B;margin-bottom:4px">Номер бронирования</div>
  <div style="font-size:28px;font-weight:900;color:#0F1E3C;letter-spacing:2px">{{ $booking->booking_number }}</div>
</div>

<div style="margin-bottom:24px">
  <div class="row"><span class="rl">Статус</span><span class="badge b-warn">Ожидает оплаты</span></div>
  <div class="row"><span class="rl">Пассажиров</span><span class="rv">{{ $booking->passengers->count() }}</span></div>
  @if($booking->passengers->isNotEmpty())
    @php $lead = $booking->passengers->firstWhere('is_lead', true) ?? $booking->passengers->first(); @endphp
    <div class="row"><span class="rl">Основной пассажир</span><span class="rv">{{ strtoupper($lead->last_name) }} {{ strtoupper($lead->first_name) }}</span></div>
  @endif
  <div class="row"><span class="rl">Дата оформления</span><span class="rv">{{ $booking->created_at->format('d.m.Y H:i') }}</span></div>
  @if($booking->discount_amount > 0)
    <div class="row"><span class="rl">Скидка</span><span class="rv" style="color:#059669">−{{ number_format($booking->discount_amount, 0, '.', ' ') }} $</span></div>
  @endif
  <div class="row" style="padding-top:16px">
    <span class="rl" style="font-size:16px">Итого к оплате</span>
    <span style="font-size:24px;font-weight:900;color:#0F1E3C">{{ number_format($booking->total_price, 0, '.', ' ') }} $</span>
  </div>
</div>

<p style="margin-bottom:24px">Для оплаты перейдите в личный кабинет. Принимается <strong>Click</strong> и <strong>Payme</strong>.</p>

<div style="text-align:center;margin-bottom:24px">
  <a href="{{ config('app.url') }}/cabinet/bookings/{{ $booking->id }}#payment" class="btn btn-gold">
    Перейти к оплате
  </a>
</div>

<p style="font-size:13px;color:#94A3B8">По вопросам: <strong>+998 90 123-45-67</strong> (WhatsApp, Telegram)</p>

@include('emails._footer')
