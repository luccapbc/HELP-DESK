<?php
// src/Domain/Servico/LoggerInterface.php
namespace Domain\Servico;

interface LoggerInterface
{
    public function info(string $mensagem): void;
    public function aviso(string $mensagem): void;
    public function erro(string $mensagem): void;
}
