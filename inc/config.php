<?php
define('DB_HOST','127.0.0.1');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','hotel_costa_azul');
define('DB_CHARSET','utf8mb4');
define('REQUIRE_LOGIN_FOR_BOOKING', true);
define('UPLOAD_DIR', __DIR__.'/../assets/img/uploads');
define('UPLOAD_URL', 'assets/img/uploads');

// Configuración para notificaciones por correo (SMTP Gmail)
define('MAIL_NOTIFICATIONS_ENABLED', true);
define('MAIL_SMTP_HOST','smtp.gmail.com');
define('MAIL_SMTP_PORT',465);
define('MAIL_SMTP_ENCRYPTION','ssl');
define('MAIL_SMTP_USER','paolopiero122@gmail.com');
define('MAIL_SMTP_PASS','nkgibjkmgujxbvag');
define('MAIL_FROM_EMAIL','paolopiero122@gmail.com');
define('MAIL_FROM_NAME','Hotel Costa Azul');