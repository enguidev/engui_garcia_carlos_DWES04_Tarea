<?php

// Incluimos el controlador que tiene toda la lógica
require_once 'controlador.php';

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Titulo que aparece en la pestaña del navegador -->
  <title>Movimientos de fichas - DWES04</title>
  <!-- Enlace con archivo CSS -->
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <!-- Contenedor principal  -->
  <div class="container">
    <!-- Titulo principal -->
    <h1>
      <!-- Mostramos a cada momento la pieza actual -->
      <img src="<?php echo imagenDePieza($pieza_actual); ?>"
        alt="<?= ucfirst($pieza_actual); ?>"
        class="icono-titulo">
      Pieza Actual (<?= ucfirst($pieza_actual); ?>)
    </h1>

    <!-- TABLERO -->
    <div class="tablero-contenedor">
      <!-- Espacio vacío superior izquierdo -->
      <div class="coordenada-esquina-superior-izquierda"></div>

      <!-- Letras de la parte de arriba (A-H) -->
      <?php
      // Array de letras
      $letras = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
      // Recorremos el array de letras
      // Uso la forma alternativa de hacer un foreach dentro del HTML sin necesidad de llaves 
      foreach ($letras as $letra):
      ?>
        <!-- Creamos un contenedor con la letra correspondiente -->
        <div class="coordenada-superior"><?php echo $letra; ?></div>
      <?php endforeach; ?>

      <!-- Espacio vacío superior derecho -->
      <div class="coordenada-esquina-superior-derecha"></div>

      <?php
      // Recorremos las filas del tablero (8 del 0 a 7)
      // Uso la forma alternativa de hacer un for dentro del HTML sin necesidad de llaves 
      for ($fila = 0; $fila < 8; $fila++):
      ?>
        <!-- Número del lateral izquierdo (del 8 al 1) -->
        <div class="coordenada-izquierda"><?php echo 8 - $fila; ?></div>

        <?php
        // Para cada fila, recorremos las 8 columnas (del 0 a 7)
        // Uso la forma alternativa de hacer un for dentro del HTML sin necesidad de llaves 
        for ($columna = 0; $columna < 8; $columna++):
        ?>
          <?php
          // COLORES DEL TABLERO
          /*
          Sumamos fila + columna:
             -Si es par, asignamos el color de casilla blanca

             -Si es impar, asignamos el color negro
          */
          $color_casilla = ($fila + $columna) % 2 == 0 ? 'blanca' : 'negra';

          /*
          Comprobamos la posición actual con la de la pieza para verificar si la pieza está en 
          esa casilla (asignamos true o false si fila es la fila actual y columna es la columna actual)
          */
          $esta_en_la_posicion_actual = ($fila == $fila_actual && $columna == $columna_actual);

          // Nos aseguramos que es un movimiento legal

          // Inicializamos en false la variable boleana $es_un_movimiento_legal 
          $es_un_movimiento_legal = false;

          // Recorremos todos los movimientos legales calculados antes
          foreach ($movimientos_legales as $mov) {

            // Si encontramos esta posicion en los movimientos legales
            if ($mov[0] == $fila && $mov[1] == $columna) {

              // Asignamos true al $es_un_movimiento_legal
              $es_un_movimiento_legal = true;

              // No necesitamos ya seguir buscando
              break;
            }
          }
          ?>

          <!-- Creamos la casilla del tablero con su color correspondiente -->

          <!-- Asignamos el color negro o blanco a la casilla  -->
          <div class="casilla <?php echo $color_casilla; ?>">

            <!-- Si la pieza esta en esta casilla... -->
            <?php if ($esta_en_la_posicion_actual): ?>

              <!-- 
              Mostramos su imagen y un texto alternativo capitalizado 
              y le asignamos la clase "imagen-pieza"
               -->
              <img src="<?php echo imagenDePieza($pieza_actual); ?>"
                alt="<?= ucfirst($pieza_actual); ?>"
                class="imagen-pieza">

              <!-- Si es un movimiento legal, mostramos un boton para mover -->
              <!-- Uso la forma alternativa de hacer un if dentro del HTML sin necesidad de llaves -->
            <?php elseif ($es_un_movimiento_legal): ?>
              <form method="post" class="formulario">
                <!-- El boton envía la posicion (fila,columna) -->
                <button type="submit"
                  name="mover"
                  value="<?php echo $fila . ',' . $columna; ?>"
                  class="btn-movimiento">
                  <!-- Circulo que indica que se puede mover aquí -->
                  <span class="indicador-movimiento"></span>
                </button>
              </form>
            <?php endif; ?>
          </div>

        <?php endfor; // Fin del bucle de columnas 
        ?>

        <!-- Número derecho (8 a 1, invertido porque fila 0 = 8) -->
        <div class="coordenada-derecha"><?php echo 8 - $fila; ?></div>

      <?php endfor; // Fin del bucle de filas 
      ?>

      <!-- Espacio vacío inferior izquierdo -->
      <div class="coordenada-esquina-inferior-izquierda"></div>

      <!-- Letras inferiores (A-H) -->
      <?php foreach ($letras as $letra): ?>
        <div class="coordenada-inferior"><?php echo $letra; ?></div>
      <?php endforeach; ?>

      <!-- Espacio vacío inferior derecho -->
      <div class="coordenada-esquina-inferior-derecha"></div>
    </div>

    <!-- Botones para cambiar de pieza -->
    <div class="botones-piezas">
      <?php
      // Recorremos todas las piezas disponibles
      // Uso la forma alternativa de hacer un foreach dentro del HTML sin necesidad de llaves 
      foreach ($todas_piezas as $pieza):
        // Si la pieza es la actual, le agregamos la clase "activo"
        $clase_activa = ($pieza == $pieza_actual) ? 'activo' : '';
      ?>
        <!-- Formulario individual para cada boton de pieza -->
        <form method="post" style="display: inline;">
          <!-- Boton con la imagen de la pieza -->
          <button type="submit"
            name="cambiar_pieza"
            value="<?php echo $pieza; ?>"
            class="btn-pieza <?php echo $clase_activa; ?>"
            title="<?= ucfirst($pieza); ?>">
            <!-- Imagen de la pieza -->
            <img src="<?php echo imagenDePieza($pieza); ?>"
              alt="<?= ucfirst($pieza); ?>"
              class="imagen-boton-pieza">
            <!-- Nombre de la pieza debajo de la imagen -->
            <span><?= ucfirst($pieza); ?></span>
          </button>
        </form>
      <?php endforeach; // Fin del bucle de piezas 
      ?>
    </div>

    <!--Botón de reiniciar -->
    <form method="post">
      <!-- Boton que reinicia el tablero al estado inicial -->
      <button type="submit" name="reiniciar" class="btn-reiniciar">
        <img id="image-reiniciar"
          src="imagenes/reiniciar.png"
          alt="reiniciar"
          class="<?php echo isset($acaba_de_reiniciar) ? 'girando' : ''; ?>"> REINICIAR
      </button>
    </form>

    <!-- Información adicional -->
    <div class="info">
      <!-- 
      Mostramos la posicion actual usando notación de ajedrez profesional 
      y la cantidad de movimientos posibles de a pieza seleccionada -->
      <p>Posición actual: <span><?php echo $letras[$columna_actual] . (8 - $fila_actual); ?></span></p>
      <p>Movimientos posibles: <span><?php echo count($movimientos_legales); ?></span></p>
    </div>
  </div>
</body>

</html>