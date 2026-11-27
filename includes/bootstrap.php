<?php
/**
 * Ponto de entrada comum a todas as páginas.
 * Carrega configuração e funções auxiliares.
 */

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));

$app = require ROOT_PATH . '/config/app.php';

require_once ROOT_PATH . '/includes/helpers.php';
require_once ROOT_PATH . '/includes/icons.php';
require_once ROOT_PATH . '/includes/components.php';
require_once ROOT_PATH . '/includes/finance.php';
