<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $subject ?? 'FORRIS TRAVEL' }}</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#F0F4FB;font-family:Arial,sans-serif;font-size:15px;color:#1E293B;line-height:1.6}
.wrap{max-width:600px;margin:0 auto;padding:32px 16px}
.hd{background:#0F1E3C;border-radius:16px 16px 0 0;padding:28px 32px;text-align:center}
.logo{font-size:26px;font-weight:800;letter-spacing:3px;text-transform:uppercase}
.bd{background:#fff;padding:36px 32px}
.ft{background:#F8FAFD;border-top:1px solid #E8EDF7;padding:20px 32px;text-align:center;font-size:12px;color:#94A3B8;border-radius:0 0 16px 16px}
.ft a{color:#1D56CE;text-decoration:none}
.btn{display:inline-block;padding:14px 28px;border-radius:10px;font-weight:700;text-decoration:none;font-size:15px}
.btn-blue{background:linear-gradient(135deg,#1D56CE,#2D6EF0);color:#fff}
.btn-gold{background:linear-gradient(135deg,#C9932A,#F0B943);color:#0F1E3C}
.badge{display:inline-block;padding:4px 10px;border-radius:6px;font-size:12px;font-weight:700;text-transform:uppercase}
.b-warn{background:#FEF3C7;color:#92400E}
.b-ok{background:#D1FAE5;color:#065F46}
.row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #F0F4FF;font-size:14px}
.row:last-child{border-bottom:none}
.rl{color:#64748B}
.rv{font-weight:600;color:#0F1E3C}
h2{font-size:22px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#0F1E3C;margin-bottom:4px}
p{color:#475569;margin-bottom:0}
</style>
</head>
<body>
<div class="wrap">
<div class="hd">
  <div class="logo"><span style="color:#fff">FORRIS</span> <span style="color:#F0B943">TRAVEL</span></div>
</div>
<div class="bd">
