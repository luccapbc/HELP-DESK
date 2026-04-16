<?php

namespace Infra\Log;

use Domain\Servico\LoggerInterface;

class ConsoleLogger implements LoggerInterface
{
    public function info(string $msg): void
    {
        echo "[INFO] {$msg}\n";
    }
    public function aviso(string $msg): void
    {
        echo "[AVISO] {$msg}\n";
    }
    public function erro(string $msg): void
    {
        echo "[ERRO] {$msg}\n";
    }
}
