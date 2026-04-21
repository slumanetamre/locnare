<?php
declare(strict_types=1);
mb_internal_encoding('UTF-8');

/**
 * لا يُرسل أي محتوى إلى تيلجرام أو أي خدمة خارجية.
 * بعد طلب POST من النموذج يتم إعادة التوجيه فقط إلى الصفحة التالية (PRG).
 */
header('Location: ../index2.html', true, 303);
exit;
