<?php
// src/Domain/Servico/CanalNotificacaoInterface.php
namespace Domain\Servico;

interface CanalNotificacaoInterface
{
    public function enviar(string $para, string $assunto, string $corpo): bool;
    public function getNomeCanal(): string;
}

