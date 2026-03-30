<?php 
require_once('config.php');
require_once(__DIR__ . "/sistema.class.php");
include_once(__DIR__.'/models/negocio.php');
include_once(__DIR__.'/views/header.php');

$app = new Sistema();
$objNegocio = new Negocio();
$app->checarRol("Administrador");
$datosGrafica = $objNegocio->graficar(); 
?>

<div class="container-fluid mt-4" style="background-color: #f8f9fc; padding-bottom: 50px;">
    <div class="text-center mb-5">
        <h1 class="display-4 font-weight-bold text-primary">Dashboard</h1>
        <p class="lead text-secondary">Visualización de capital humano por unidad de negocio</p>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow border-0 h-100" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Participación Porcentual</h5>
                    <div id="chart_pie" style="width: 100%; height: 300px;"></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow border-0 h-100" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Concentración de Personal</h5>
                    <div id="chart_donut" style="width: 100%; height: 300px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow border-0 h-100" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Comparativa Vertical</h5>
                    <div id="chart_column" style="width: 100%; height: 300px;"></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow border-0 h-100" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Densidad de Datos</h5>
                    <div id="chart_area" style="width: 100%; height: 300px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow border-0 h-100" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Ranking de Negocios</h5>
                    <div id="chart_bar" style="width: 100%; height: 400px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load("current", {packages:["corechart"]});
    google.charts.setOnLoadCallback(drawAllCharts);
    
    function drawAllCharts() {
        // Preparar los datos básicos
        var dataArray = [["Negocio", "Empleados", { role: "style" }]];
        <?php
        $colores = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#5a5c69', '#858796'];
        $i = 0;
        foreach($datosGrafica as $n){
            $color = $colores[$i % count($colores)];
            echo "dataArray.push(['".addslashes($n['negocio'])."', ".$n['cantidad'].", '".$color."']);";
            $i++;
        }
        ?>
        var data = google.visualization.arrayToDataTable(dataArray);

        // Opciones Comunes
        var commonOptions = {
            fontName: 'Nunito',
            chartArea: {width: '85%', height: '75%'},
            legend: { position: 'bottom' },
            animation: { startup: true, duration: 1000, easing: 'out' }
        };

        // 1. Pastel
        var chart1 = new google.visualization.PieChart(document.getElementById('chart_pie'));
        chart1.draw(data, {...commonOptions, is3D: true});

        // 2. Donut
        var chart2 = new google.visualization.PieChart(document.getElementById('chart_donut'));
        chart2.draw(data, {...commonOptions, pieHole: 0.4});

        // 3. Columnas
        var chart3 = new google.visualization.ColumnChart(document.getElementById('chart_column'));
        chart3.draw(data, {...commonOptions, legend: {position: 'none'}});

        // 4. Áreas
        var chart4 = new google.visualization.AreaChart(document.getElementById('chart_area'));
        chart4.draw(data, {...commonOptions, legend: {position: 'none'}, colors: ['#4e73df']});

        // 5. Barras Horizontales
        var chart5 = new google.visualization.BarChart(document.getElementById('chart_bar'));
        chart5.draw(data, {...commonOptions, legend: {position: 'none'}});
    }

    // Responsividad
    window.onresize = drawAllCharts;
</script>

<?php include_once(__DIR__.'/views/footer.php'); ?>