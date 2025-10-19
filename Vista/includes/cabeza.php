<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap PRIMERO -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS global SOLO si no se excluye -->
    <?php if(!isset($excluir_css_global) || !$excluir_css_global): ?>
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE; ?>/css/estilos.css">
    <?php endif; ?>
    
    <!-- CSS específico de la página -->
    <?php if(isset($css_especifico) && !empty($css_especifico)): ?>
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE; ?>/css/<?php echo $css_especifico; ?>">
    <?php endif; ?>
    
    <!-- SweetAlert para página de sesión -->
    <?php if(isset($pagina_actual) && $pagina_actual == 'sesion'): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php endif; ?>
    
    <title><?php echo $titulo; ?></title>
</head>
<body>
    