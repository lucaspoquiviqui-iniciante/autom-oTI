# Helpdesk TI via WhatsApp

Sistema interno de helpdesk para uma central de TI. Os usuarios abrem chamados pelo WhatsApp; os tecnicos operam pelo painel web em Laravel, Bootstrap e AdminLTE.

## Recursos entregues

- Dashboard com chamados aguardando, em atendimento, finalizados hoje, chamados mensais, tempo medio e chamados por departamento.
- Cadastro manual de chamados reais para simular a futura entrada pelo WhatsApp.
- Listagens por status: aguardando, em atendimento, finalizados e arquivados.
- Listagens por departamento: Infraestrutura, Suporte, Desenvolvimento e Superintendencia.
- Tela do chamado com dados do solicitante, assumir chamado, transferir, finalizar e arquivar.
- Historico operacional do chamado.
- Chat interno em formulario, pronto para evoluir para integracao WhatsApp.
- Seed com chamados de exemplo.

## Stack

- Laravel 13
- PHP 8.3
- Bootstrap 5 via CDN
- AdminLTE 3.2 via CDN
- Banco local SQLite por padrao
- MySQL recomendado para hospedagem

## Rodar localmente

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Abra `http://127.0.0.1:8000`.

Neste ambiente, o servidor foi iniciado em `http://127.0.0.1:8015`.

## Banco MySQL / InfinityFree

No `.env`, ajuste as credenciais fornecidas pela hospedagem:

```env
DB_CONNECTION=mysql
DB_HOST=seu_host_mysql
DB_PORT=3306
DB_DATABASE=seu_banco
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

Depois execute as migrations no ambiente onde o PHP/Artisan estiver disponivel:

```bash
php artisan migrate --force
```

## Proxima integracao WhatsApp

A entrada futura do bot deve criar registros em `chamados` e mensagens em `mensagem_chamados`. O fluxo esperado e:

1. Receber nome, setor, telefone e departamento pelo WhatsApp.
2. Criar o chamado com status `aguardando`.
3. Registrar a mensagem inicial do usuario.
4. Responder: `Aguarde, um tecnico entrara em contato.`
