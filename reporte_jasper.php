<?php
$java8      = 'C:/Program Files/Eclipse Adoptium/jre-8.0.492.9-hotspot/bin/java.exe';
$jar        = __DIR__ . '/jasperstarter/lib/jasperstarter.jar';
$jasper     = __DIR__ . '/reportes_java/reportStudents.jasper';
$outputDir  = __DIR__ . '/reportes_java/output';
$outputFile = $outputDir . '/reporte';

if (!is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
}

$cmd = "\"$java8\" -jar \"$jar\" process \"$jasper\" -o \"$outputFile\" -f pdf -t mysql -H localhost -n cuarto -u root 2>&1";

exec($cmd, $output, $exitCode);

if ($exitCode !== 0 || !file_exists($outputFile . '.pdf')) {
    echo '<pre>Error al generar el reporte:<br>' . implode('<br>', $output) . '</pre>';
    exit;
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="reporte_estudiantes.pdf"');
readfile($outputFile . '.pdf');
