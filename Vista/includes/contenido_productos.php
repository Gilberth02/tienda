<main class="main-productos">
    <div class="container">
        <div class="contenedor-principal">
            <!-- Filtros a la izquierda -->
            <div class="filtros">
                <h3>Filtrar por categoría:</h3>
                <div class="categoria-filtro">
                    <input type="checkbox" id="todos" class="filtro-checkbox" data-categoria="todos" checked>
                    <label for="todos">Todos los productos</label>
                </div>
                <div class="categoria-filtro">
                    <input type="checkbox" id="gases" class="filtro-checkbox" data-categoria="gases">
                    <label for="gases">Gases</label>
                </div>
                <div class="categoria-filtro">
                    <input type="checkbox" id="bebidas" class="filtro-checkbox" data-categoria="bebidas">
                    <label for="bebidas">Bebidas Alcohólicas</label>
                </div>
                <div class="categoria-filtro">
                    <input type="checkbox" id="abarrotes" class="filtro-checkbox" data-categoria="abarrotes">
                    <label for="abarrotes">Abarrotes</label>
                </div>
                <div class="categoria-filtro">
                    <input type="checkbox" id="fertilizantes" class="filtro-checkbox" data-categoria="fertilizantes">
                    <label for="fertilizantes">Fertilizantes</label>
                </div>
                <div class="categoria-filtro">
                    <input type="checkbox" id="gaseosas" class="filtro-checkbox" data-categoria="gaseosas">
                    <label for="gaseosas">Gaseosas</label>
                </div>
            </div>

            <!-- Productos a la derecha -->
            <div class="contenedor-tarjetas">
                <!-- Producto 1 - Gas -->
                <div class="tarjeta gases">
                    <img src="<?php echo $BASE; ?>/img/gas10.jpg" alt="Balón de Gas">
                    <h3>Balón de Gas Solgas</h3>
                    <p>Gas doméstico de 10kg</p>
                    <button class="btn-comprar">Comprar</button>
                </div>

                <!-- Producto 2 - Viveres -->
                <div class="tarjeta abarrotes">
                    <img src="<?php echo $BASE; ?>/img/arroz.png" alt="Arroz">
                    <h3>Arroz Peru norte</h3>
                    <p>Saco de arroz de 50kg.</p>
                    <button class="btn-comprar">Comprar</button>
                </div>

                <!-- Producto 3 - Cerveza -->
                <div class="tarjeta bebidas">
                    <img src="<?php echo $BASE; ?>/img/pilsen.png" alt="Cerveza">
                    <h3>Cerveza Pilsen</h3>
                    <p>Caja con 12 unidades.</p>
                    <button class="btn-comprar">Comprar</button>
                </div>

                <div class="tarjeta gaseosas">
                    <img src="<?php echo $BASE; ?>/img/pilsen.png" alt="Cerveza">
                    <h3>Cerveza Pilsen</h3>
                    <p>Caja con 12 unidades.</p>
                    <button class="btn-comprar">Comprar</button>
                </div>

                <div class="tarjeta fertilizantes">
                    <img src="<?php echo $BASE; ?>/img/pilsen.png" alt="Cerveza">
                    <h3>Cerveza Pilsen</h3>
                    <p>Caja con 12 unidades.</p>
                    <button class="btn-comprar">Comprar</button>
                </div>
            </div>
        </div>
    </div>
</main>