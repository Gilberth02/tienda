<footer class="pie" id="contacto">
    <div class="caja">
        <div class="rejilla">
            <!-- Acerca de -->
            <section class="columna ancha">
                <h3 class="titulo">Acerca de nosotros</h3>
                <p class="texto">
                    Nuestra tienda se especializa en abarrotes, bebidas y gas con entrega a domicilio.
                    Queremos que cada compra sea simple, segura y rápida, superando las expectativas
                    de nuestros clientes.
                </p>
            </section>

            <!-- Enlaces -->
            <section class="columna">
                <h3 class="titulo">Enlaces</h3>
                <ul class="lista">
                    <li><a class="enlace" href="<?php echo $BASE; ?>/index.php">Inicio</a></li>
                    <li><a class="enlace" href="<?php echo $BASE; ?>/page/producto.php">Productos</a></li>
                </ul>
            </section>
        </div>

        <hr class="separador">

        <div class="abajo">
            <small>© 2025 Minimarket. Todos los derechos reservados.</small>
        </div>
    </div>
</footer>

<!-- Scripts globales -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo $BASE; ?>/Vista/js/navbar.js"></script>

<!-- Script específico de la página -->
<?php if(isset($js_especifico) && !empty($js_especifico)): ?>
    <script src="<?php echo $BASE; ?>/Vista/js/<?php echo $js_especifico; ?>"></script>
<?php endif; ?>

</body>
</html>