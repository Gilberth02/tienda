$(document).ready(function() {
    // Función para obtener parámetros de la URL
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    }

    // Función para actualizar los filtros
    function actualizarFiltros() {
        const categoriasSeleccionadas = [];
        $('.filtro-checkbox:checked').each(function() {
            categoriasSeleccionadas.push($(this).data('categoria'));
        });
        
        if (categoriasSeleccionadas.includes('todos')) {
            $('.tarjeta').show();
        } else {
            $('.tarjeta').hide();
            categoriasSeleccionadas.forEach(function(categoria) {
                $('.' + categoria).show();
            });
        }
    }
    
    // Obtener la categoría de la URL
    var categoriaUrl = getUrlParameter('categoria');

    if (categoriaUrl) {
        $('#todos').prop('checked', false);
        $('#' + categoriaUrl).prop('checked', true);
        actualizarFiltros();
    }
    
    // Manejar cambios en los checkboxes
    $('.filtro-checkbox').change(function() {
        const categoria = $(this).data('categoria');
        
        if (categoria === 'todos' && $(this).is(':checked')) {
            $('.filtro-checkbox').not(this).prop('checked', false);
        } else if (categoria !== 'todos' && $(this).is(':checked')) {
            $('#todos').prop('checked', false);
        }
        
        if ($('.filtro-checkbox:checked').length === 0) {
            $('#todos').prop('checked', true);
        }
        
        actualizarFiltros();
    });
    
    // Botón comprar
    $('.btn-comprar').click(function() {
        const productName = $(this).closest('.tarjeta').find('h3').text();
        alert('¡Producto agregado al carrito: ' + productName + '!');
    });
});