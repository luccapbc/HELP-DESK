<?php
// src/Infra/Log/SilenciosoLogger.php — para testes
namespace Infra\Log;

use Domain\Servico\LoggerInterface;

class SilenciosoLogger implements LoggerInterface
{
    public array $registros = [];
    public function info(string $msg): void
    {
        $this->registros[] = ['INFO', $msg];
    }
    public function aviso(string $msg): void
    {
        $this->registros[] = ['AVISO', $msg];
    }
    public function erro(string $msg): void
    {
        $this->registros[] = ['ERRO', $msg];
    }
}
