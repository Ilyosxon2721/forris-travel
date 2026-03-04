@include('emails._header', ['subject' => 'Оплата получена'])

<h2>Оплата получена!</h2>
<p style="margin-bottom:24px">Спасибо! Ваш платёж по бронированию <strong>{{ $payment->booking->booking_number }}</strong> успешно обработан.</p>

<div style="background:#D1FAE5;border-radius:12px;padding:20px;margin-bottom:24px;text-align:center">
  <div style="font-size:13px;color:#065F46;margin-bottom:4px">Сумма оплаты</div>
  <div style="font-size:36px;font-weight:900;color:#059669">{{ number_format($payment->amount, 0, '.', ' ') }} $</div>
  <div style="font-size:12px;color:#065F46;margin-top:4px">{{ strtoupper($payment->method) }} · {{ $payment->paid_at?->format('d.m.Y H:i') }}</div>
</div>

<div style="margin-bottom:24px">
  <div class="row"><span class="rl">Номер бронирования</span><span class="rv">{{ $payment->booking->booking_number }}</span></div>
  <div class="row"><span class="rl">ID транзакции</span><span class="rv" style="font-size:12px;font-family:monospace">{{ $payment->transaction_id ?? '—' }}</span></div>
  <div class="row"><span class="rl">Метод оплаты</span><span class="rv">{{ strtoupper($payment->method) }}</span></div>
  <div class="row"><span class="rl">Статус бронирования</span>
    <span class="badge {{ $payment->booking->status === 'paid' ? 'b-ok' : 'b-warn' }}">
      {{ $payment->booking->status === 'paid' ? 'Полностью оплачен' : 'Оплачен частично' }}
    </span>
  </div>
  @if($payment->booking->remainingAmount() > 0)
  <div class="row"><span class="rl">Остаток к оплате</span>
    <span class="rv" style="color:#DC2626">{{ number_format($payment->booking->remainingAmount(), 0, '.', ' ') }} $</span>
  </div>
  @endif
</div>

@if($payment->booking->status === 'paid')
<p style="margin-bottom:24px">🎉 Бронирование полностью оплачено! Наш менеджер свяжется с вами для передачи документов.</p>
@else
<p style="margin-bottom:24px">Для оплаты остатка перейдите в личный кабинет.</p>
<div style="text-align:center;margin-bottom:24px">
  <a href="{{ config('app.url') }}/cabinet/bookings/{{ $payment->booking_id }}#payment" class="btn btn-blue">
    Доплатить остаток
  </a>
</div>
@endif

<p style="font-size:13px;color:#94A3B8">По вопросам оплаты: <strong>+998 90 123-45-67</strong></p>

@include('emails._footer')
