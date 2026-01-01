<?php
// Iniciamos la sesión, si no lo está ya
if (session_status() === PHP_SESSION_NONE) session_start();

// Añadimos el archivo con todas las funciones que necesitaremos
require_once 'funciones.php';

// INICIO DE LA PARTIDA
// Si las variables session pieza o session posición no están, es el inicio
if (!isset($_SESSION['pieza']) || !isset($_SESSION['posicion'])) {
  // Reiniciamos el tablero para poner los valores de inicio
  reiniciarTablero();
}

// Si el usuario ha realizado un envío por el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  // Si ha pulsado un botón para cambiar la pieza
  if (isset($_POST['cambiar_pieza'])) {
    // Guardamos la nueva pieza seleccionada en la sesión
    $_SESSION['pieza'] = $_POST['cambiar_pieza'];
  }

  // MOVER LA PIEZA
  // Si el usuario ha pulsado un botón de mover
  elseif (isset($_POST['mover'])) {
    // Separamos la fila de la columna
    $posicion = explode(',', $_POST['mover']);
    // Guardamos la nueva posición
    $_SESSION['posicion'] = [(int)$posicion[0], (int)$posicion[1]];
  }

  // REINICIAR TABLERO
  // Si el usuario ha pulsado el botón de reiniciar
  elseif (isset($_POST['reiniciar'])) {
    // Reiniciamos el tablero para poner los valores de inicio
    reiniciarTablero();
    // Marcamos que se ha reiniciado para activar la animación de giro
    $acaba_de_reiniciar = true;
  }
}

// Guardamos los valores de la sesión en variables
$pieza_actual = $_SESSION['pieza'];             // Pieza actual
$posicion_actual = $_SESSION['posicion'];       // Posición actual [fila, columna]
$fila_actual = $posicion_actual[0];             // Fila actual
$columna_actual = $posicion_actual[1];          // Columna actual

// Calculamos todos los movimientos legales para la pieza actual
$movimientos_legales = calcularMovimientosLegales($pieza_actual, $fila_actual, $columna_actual);

// Lista de piezas
$todas_piezas = ['rey', 'reina', 'torre', 'alfil', 'caballo'];

// Array de letras para las coordenadas
$letras = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
