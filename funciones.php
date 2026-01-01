<?php

// Iniciamos la session, si no la estuviera ya
if (session_status() === PHP_SESSION_NONE) session_start();

/*
Función que recibe por parámetro:
  -$pieza: el nombre d ela pieza a comprobar los movimientos
  -$fila: la posición de la fila actual
  -$columna: la posición de la columna actual

Y retorna:
  -$movimientosPosibles: array bidimensional con las posiciona válidas para esa pieza
*/
function calcularMovimientosLegales($pieza, $fila, $columna)
{
  // Array que almacenara todas las posiciones validas
  $movimientosPosibles = [];

  // Según la pieza, calculamos sus movimientos posibles
  switch ($pieza) {

    // Si es un rey, este se mueve una casilla en cualquier dirección
    case 'rey':

      // Recorremos las 8 posiciones adyacentes (incluidas diagonales)
      for ($f = -1; $f <= 1; $f++) {
        for ($c = -1; $c <= 1; $c++) {
          // Saltamos la posicion actual (0,0)
          if ($f == 0 && $c == 0) continue;

          // Calculamos la nueva posicion
          $nueva_fila = $fila + $f;
          $nueva_columna = $columna + $c;

          // Si la posicion está dentro del tablero, la agregamos
          if ($nueva_fila >= 0 && $nueva_fila < 8 && $nueva_columna >= 0 && $nueva_columna < 8)
            $movimientosPosibles[] = [$nueva_fila, $nueva_columna];
        }
      }
      break;

    // Si es una reina, esta se mueve linealmente y diagonalmente
    case 'reina':
      // Usamos array_merge para unir ambos arrays de movimientos al array $movimientosPosibles
      $movimientosPosibles = array_merge(

        // Horizontal y vertical
        movimientosLineales($fila, $columna),

        // Diagonales
        movimientosDiagonales($fila, $columna)   
      );
      break;

    // Si es una torre, esta se mueve linealmente
    case 'torre':
      // Le asignamos 
      $movimientosPosibles = movimientosLineales($fila, $columna);
      break;

    case 'alfil':
      // El alfil solo se mueve en diagonales
      $movimientosPosibles = movimientosDiagonales($fila, $columna);
      break;

    case 'caballo':
      // El caballo tiene un movimiento unico en forma de "L"
      // Se mueve 2 casillas en una direccion y 1 en perpendicular
      // Definimos todos los 8 posibles saltos del caballo
      $saltos = [
        [-2, -1], // 2 arriba, 1 izquierda
        [-2, 1],  // 2 arriba, 1 derecha
        [-1, -2], // 1 arriba, 2 izquierda
        [-1, 2],  // 1 arriba, 2 derecha
        [1, -2],  // 1 abajo, 2 izquierda
        [1, 2],   // 1 abajo, 2 derecha
        [2, -1],  // 2 abajo, 1 izquierda
        [2, 1]    // 2 abajo, 1 derecha
      ];

      // Probamos cada salto posible
      foreach ($saltos as $salto) {
        // Calculamos la nueva posicion sumando el salto
        $nueva_fila = $fila + $salto[0];
        $nueva_columna = $columna + $salto[1];

        // Si la posicion está dentro del tablero, la agregamos
        if ($nueva_fila >= 0 && $nueva_fila < 8 && $nueva_columna >= 0 && $nueva_columna < 8)
          $movimientosPosibles[] = [$nueva_fila, $nueva_columna];
      }
      break;
  }

  // Retornamos el array con todos los movimientos validos
  return $movimientosPosibles;
}
/*
Función que recibe por parámetro:
   -$fila: la fila actual
   -$columna: la columna actual
Y retorna:
   -$movimientosPosibles: array con los movimientos posibles en líneas rectas
*/
function movimientosLineales($fila, $columna)
{
  // Array para los movimientos
  $movimientosPosibles = [];

  // Definimos las 4 direcciones lineales: derecha, izquierda, abajo, arriba
  $direccionesLineales = [
    [0, 1],   // Derecha: misma fila, columna aumenta
    [0, -1],  // Izquierda: misma fila, columna disminuye
    [1, 0],   // Abajo: fila aumenta, misma columna
    [-1, 0]   // Arriba: fila disminuye, misma columna
  ];

  // Para cada direccion
  foreach ($direccionesLineales as $dir) {

    // Avanzamos en esa dirección hasta salir del tablero
    for ($i = 1; $i < 8; $i++) {
      // Calculamos la nueva posicion (multiplicando la direccion por la distancia)
      $nueva_fila = $fila + ($dir[0] * $i);
      $nueva_columna = $columna + ($dir[1] * $i);

      // Si la posicion está dentro del tablero, la agregamos
      if ($nueva_fila >= 0 && $nueva_fila < 8 && $nueva_columna >= 0 && $nueva_columna < 8)
        $movimientosPosibles[] = [$nueva_fila, $nueva_columna];
      else {
        // Si salimos del tablero, dejamos de avanzar en esta direccion
        break;
      }
    }
  }

  // Retornamos todos los movimientos lineales validos posibles
  return $movimientosPosibles;
}

/*
Función que recibe por parámetro:
   -$fila: la fila actual
   -$columna: la columna actual
Y retorna:
   -$movimientosPosibles: array con los movimientos posibles en líneas diagonales
*/
function movimientosDiagonales($fila, $columna)
{
  // Array para los movimientos
  $movimientosPosibles = [];

  // Definimos las 4 direcciones diagonales
  $direccionesDiagonales = [
    [1, 1],    // Diagonal abajo-derecha
    [1, -1],   // Diagonal abajo-izquierda
    [-1, 1],   // Diagonal arriba-derecha
    [-1, -1]   // Diagonal arriba-izquierda
  ];

  // Para cada direccion diagonal
  foreach ($direccionesDiagonales as $dir) {

    // Avanzamos en esa dirección hasta salir del tablero
    for ($i = 1; $i < 8; $i++) {
      // Calculamos la nueva posicion (multiplicando la direccion por la distancia)
      $nueva_fila = $fila + ($dir[0] * $i);
      $nueva_columna = $columna + ($dir[1] * $i);

      // Si la posicion está dentro del tablero, la agregamos
      if ($nueva_fila >= 0 && $nueva_fila < 8 && $nueva_columna >= 0 && $nueva_columna < 8)
        $movimientosPosibles[] = [$nueva_fila, $nueva_columna];
      else {
        // Si salimos del tablero, dejamos de avanzar en esta direccion
        break;
      }
    }
  }

  // Retornamos todos los movimientos diagonales validos
  return $movimientosPosibles;
}

/*
Función que recibe por parámetro:
  -$pieza: nombre de la pieza a buscar la ruta
Y retorna la ruta (resultante de la concatenación del literal imagenes/el_nombre_de_la_pieza.png)
*/
function imagenDePieza($pieza)
{
  /*
  Construimos la ruta concatenando:
    -imagenes/: la carpeta donde se encuentran las imágenes
    -$pieza: nombre de la pieza que le han pasado por por parámetro
    -.png: terminación correspondiente al formato/extensión de la imagen
  */
  return 'imagenes/' . $pieza . '.png';
}

// Función para reiniciar el tablero (poner los valores iniciales)
function reiniciarTablero()
{

  // Asignamos el rey como pieza inicial
  $_SESSION['pieza'] = 'rey';

  // Asignamos su posición inicial: esquina superior izquierda [fila, columna]
  $_SESSION['posicion'] = [0, 0];
}
