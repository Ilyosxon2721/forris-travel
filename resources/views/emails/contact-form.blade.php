@include('emails._header', ['subject' => 'Новое сообщение с сайта'])

<h2>Новое сообщение</h2>
<p style="margin-bottom:24px">Получено сообщение через форму обратной связи на сайте.</p>

<div style="margin-bottom:24px">
  <div class="row"><span class="rl">Имя</span><span class="rv">{{ $data['name'] }}</span></div>
  <div class="row"><span class="rl">Телефон</span><span class="rv">{{ $data['phone'] }}</span></div>
  @if(!empty($data['email']))
  <div class="row"><span class="rl">E-mail</span><span class="rv">{{ $data['email'] }}</span></div>
  @endif
  @if(!empty($data['subject']))
  <div class="row">
    <span class="rl">Тема</span>
    <span class="rv">@php
      $subjects = ['tour'=>'Подбор тура','flight'=>'Авиабилеты','hotel'=>'Бронирование отеля','visa'=>'Визовая поддержка','other'=>'Другое'];
      echo $subjects[$data['subject']] ?? $data['subject'];
    @endphp</span>
  </div>
  @endif
</div>

<div style="background:#F8FAFD;border-radius:12px;padding:20px;margin-bottom:24px">
  <div style="font-size:12px;color:#64748B;margin-bottom:8px;text-transform:uppercase;font-weight:700;letter-spacing:0.05em">Сообщение</div>
  <p style="color:#1E293B;white-space:pre-line">{{ $data['message'] }}</p>
</div>

<div style="text-align:center;margin-bottom:16px">
  @if(!empty($data['phone']))
  <a href="tel:{{ preg_replace('/[^+\d]/', '', $data['phone']) }}" class="btn btn-gold">
    Позвонить
  </a>
  @endif
</div>

@include('emails._footer')
