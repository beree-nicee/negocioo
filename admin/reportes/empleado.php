<?php
// Evita que cualquier salida previa corrompa el PDF
ob_start(); 

// 1. Ajuste de rutas (Asegúrate de que lleguen a la carpeta raíz)
require_once(__DIR__ . '/../../vendor/autoload.php');
require_once(__DIR__ . '/../models/empleado.php');

// 2. Obtención de datos
$app = new Empleado();
//$app->checarRol('admin'); // Solo admin puede generar este reporte  
$empleados = $app->leer(); // Usamos tu función leer() que ya tiene los INNER JOINs

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4-L', // 'L' para formato Horizontal (Landscape), hay mucha info
    'margin_top' => 20
]);

// 3. Estilos CSS
$css = "
    body { font-family: sans-serif; color: #333; }
    header { text-align: center; border-bottom: 2px solid #1a5276; margin-bottom: 20px; }
    h1 { color: #1a5276; margin-bottom: 5px; }
    table { width: 100%; border-collapse: collapse; font-size: 10pt; }
    th { background-color: #1a5276; color: white; padding: 10px; text-align: left; }
    td { border: 1px solid #ddd; padding: 8px; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    .footer { text-align: right; font-size: 8pt; margin-top: 10px; color: #777; }
";

// 4. Construcción del HTML
$html = '
    <header>
        <h1>Reporte General de Empleados</h1>
        <p>Listado detallado de personal y adscripción</p>
    </header>

    <table>
        <thead>
            <tr>
                <th>Nombre Completo</th>
                <th>RFC / CURP</th>
                <th>Correo Electrónico</th>
                <th>Negocio</th>
                <th>Municipio</th>
            </tr>
        </thead>
        <tbody>';

if ($empleados) {
    foreach ($empleados as $e) {
        $nombreCompleto = $e['nombre'] . ' ' . $e['primer_apellido'] . ' ' . $e['segundo_apellido'];
        $html .= '
            <tr>
                <td>' . htmlspecialchars($nombreCompleto) . '</td>
                <td>
                    <strong>RFC:</strong> ' . $e['rfc'] . '<br>
                    <strong>CURP:</strong> ' . $e['curp'] . '
                </td>
                <td>' . $e['correo'] . '</td>
                <td>' . $e['negocio'] . '</td>
                <td>' . $e['municipio'] . '</td>
            </tr>';
    }
} else {
    $html .= '<tr><td colspan="5" style="text-align:center;">No se encontraron registros de empleados.</td></tr>';
}

$html .= '
        </tbody>
    </table>
    <div class="footer">Fecha de impresión: ' . date('d/m/Y H:i:s') . '</div>';

// 5. Generación del PDF
$mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
$mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

// Limpiamos el buffer y enviamos el PDF
ob_clean();
$mpdf->Output('Reporte_Empleados_' . date('dmY') . '.pdf', 'I');