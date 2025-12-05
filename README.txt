INSTALACIÓN (mantén el nombre de carpeta 'hotel')
1) Copia la carpeta 'hotel' a C:\xampp\htdocs\
2) phpMyAdmin → crea BD 'hotel_costa_azul' (utf8mb4_general_ci) → Importar db/setup.sql
3) Abre: Home http://localhost/hotel/index.php · Login http://localhost/hotel/login.php · Admin http://localhost/hotel/admin/index.php (rol admin/recepción)
Características: login/registro obligatorio para reservar; Contacto al final del Home + burbuja WhatsApp; Inicio y listado muestran "Reservada" (gris) si está ocupada hoy; Admin nuevo con panel desplegable, dashboard con métricas y gráficos, CRUD de habitaciones con subida de fotos, reservas con cambio de estado.
Usuarios demo: admin@hotel.com/admin123 · recepcion@hotel.com/recep123 · cliente@hotel.com/cliente123 (se hashean al login).
