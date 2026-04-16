<?php
// Carrega o Autoloader (único require_once manual do projeto)
require_once __DIR__ . '/../src/Core/Autoloader.php';

use Core\Autoloader;

$loader = new Autoloader(__DIR__ . '/../src');
$loader->registrar();

// A partir daqui, todas as classes são carregadas automaticamente
use Domain\Entidade\{Tecnico, Cliente, Chamado};
use Infra\Repositorio\{UsuarioRepositorioMemoria, ChamadoRepositorioMemoria};

// ... seu código de teste aqui