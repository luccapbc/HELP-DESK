<?php
// src/Infra/Notificacao/EmailNotificacao.php
namespace Infra\Notificacao;

use Domain\Servico\CanalNotificacaoInterface;

class EmailNotificacao implements CanalNotificacaoInterface
{
    public function enviar(string $para, string $assunto, string $corpo): bool
    {
        // Em produção: mail() ou PHPMailer
        echo "📧 [{$this->getNomeCanal()}] Para: {$para} | {$assunto}\n";
        return true;
    }
    public function getNomeCanal(): string
    {
        return 'E-mail';
    }
}
