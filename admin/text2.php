<?php
// Subimos un nivel (../) para llegar a la carpeta vendor
require_once __DIR__ . '/../vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf();
$mpdf->WriteHTML('<h1>¡Éxito! mPDF funcionando en Admin</h1>');

// "I" para que se abra directamente en el navegador
$mpdf->Output('prueba_admin.pdf', 'I');