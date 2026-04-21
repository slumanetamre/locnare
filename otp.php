<?php
declare(strict_types=1);
mb_internal_encoding('UTF-8');

$company = isset($_GET['company']) ? trim((string)$_GET['company']) : '';
$companySafe = htmlspecialchars($company, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$hasCompany = $company !== '';

$logoRaw = isset($_GET['logo']) ? trim((string)$_GET['logo']) : '';
$logoSafe = '';
if ($logoRaw !== '' && preg_match('#^assets/[a-zA-Z0-9/_\-\.]+\.(png|jpg|jpeg|svg|webp)$#', $logoRaw)) {
    $logoSafe = htmlspecialchars($logoRaw, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>شكراً لك - Care</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{
      font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
      background:linear-gradient(160deg,#e8eef5 0%,#d4e0f0 45%,#c5d8ec 100%);
      min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px 16px;
    }
    .card{
      background:#fff;border-radius:24px;box-shadow:0 4px 6px rgba(26,84,144,.06),0 20px 50px rgba(26,84,144,.12);
      max-width:460px;width:100%;padding:0;overflow:hidden;border:1px solid rgba(26,84,144,.08);
    }
    /* نفس شريط الشعار في pay.html */
    .hd{
      background:linear-gradient(135deg,#1a5490 0%,#2d4a6b 100%);
      color:#fff;padding:20px;text-align:center;
    }
    .hd .brand{display:flex;gap:10px;justify-content:center;align-items:center}
    .brand .t{font-weight:800;font-size:18px}
    .brand .b{
      width:34px;height:34px;border-radius:50%;background:#fff;color:#1a5490;
      display:grid;place-items:center;font-weight:800;
    }
    .body{padding:32px 28px 36px;text-align:center}
    .success-wrap{
      width:72px;height:72px;margin:0 auto 24px;border-radius:50%;
      background:linear-gradient(145deg,#e8f7ef 0%,#d4edda 100%);
      border:2px solid #28a745;display:flex;align-items:center;justify-content:center;
      box-shadow:0 8px 24px rgba(40,167,69,.2);
    }
    .success-wrap svg{width:36px;height:36px;color:#1e7e34}
    .company-panel{
      background:linear-gradient(180deg,#f8fafc 0%,#f1f5f9 100%);
      border:1px solid #e2e8f0;border-radius:16px;padding:20px 18px;margin-bottom:22px;
    }
    .company-panel.has-img{padding-top:16px}
    .company-logo{
      max-width:140px;max-height:56px;width:auto;height:auto;object-fit:contain;
      margin:0 auto 14px;display:block;
    }
    h1{
      color:#1e3a5f;font-size:1.15rem;font-weight:800;line-height:1.65;margin:0;
    }
    .company-name{color:#1a5490;font-weight:800;display:inline}
    .lead{color:#64748b;font-size:.95rem;line-height:1.7;margin-top:10px}
    .foot-note{
      color:#94a3b8;font-size:.82rem;margin-top:20px;padding-top:18px;border-top:1px solid #eef2f7;
      line-height:1.6;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="hd">
      <div class="brand">
        <div class="t">Care</div>
        <div class="b">b</div>
      </div>
    </div>

    <div class="body">
      <div class="success-wrap" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
      </div>

      <?php if ($hasCompany): ?>
        <div class="company-panel<?php echo $logoSafe !== '' ? ' has-img' : ''; ?>">
          <?php if ($logoSafe !== ''): ?>
            <img class="company-logo" src="<?php echo $logoSafe; ?>" alt="" width="140" height="56" loading="lazy" decoding="async" />
          <?php endif; ?>
          <h1>شكراً على اختيار شركة<br><span class="company-name"><?php echo $companySafe; ?></span></h1>
          <p class="lead">تم استلام طلبك بنجاح</p>
        </div>
      <?php else: ?>
        <div class="company-panel">
          <h1>شكراً لثقتك بنا</h1>
          <p class="lead">تم استلام طلبك بنجاح</p>
        </div>
      <?php endif; ?>

      <p style="color:#475569;font-size:1.05rem;line-height:1.85;font-weight:500">سوف يتم التواصل معك بإقرب وقت ممكن</p>
      <p class="foot-note">فريق Care</p>
    </div>
  </div>
</body>
</html>
