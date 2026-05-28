# 📋 Guia de Implementação - Refatoração de Segurança

## Checklist de Implementação

- [x] Criar Request classes para validação
  - [x] `StoreChamadoRequest.php`
  - [x] `AssuirChamadoRequest.php`
  - [x] `TransferirChamadoRequest.php`
  - [x] `FinalizarChamadoRequest.php`
  - [x] `CriarMensagemRequest.php`

- [x] Criar Policy para autorização
  - [x] `ChamadoPolicy.php`
  - [x] Registrar em `AppServiceProvider.php`

- [x] Criar controllers separados
  - [x] `ChamadoListagemController.php`
  - [x] `ChamadoCriacaoController.php`
  - [x] `ChamadoAtendimentoController.php`
  - [x] `ChamadoMensagemController.php`
  - [x] `EstatisticasController.php`

- [x] Atualizar rotas
  - [x] `routes/web.php` - agrupar rotas autenticadas

- [ ] Testar localmente
  - [ ] Testar criação de chamado
  - [ ] Testar assumir chamado
  - [ ] Testar transferência
  - [ ] Testar finalização
  - [ ] Testar autorização
  - [ ] Testar rate limiting

- [ ] Configurar logging de auditoria
  - [ ] Adicionar canal em `config/logging.php`
  - [ ] Criar pasta `storage/logs/` se não existir

- [ ] Deploy em produção
  - [ ] Fazer backup do banco de dados
  - [ ] Testar em staging
  - [ ] Executar migrações (se houver)
  - [ ] Limpar cache
  - [ ] Monitorar logs

---

## Instruções Passo a Passo

### 1️⃣ Backup do Banco de Dados
```bash
# Windows
php artisan backup:run

# Ou manualmente
mysqldump -u root -p helpdesk > helpdesk_backup.sql
```

### 2️⃣ Copiar Arquivos Novos
Certifique-se de que os seguintes arquivos foram criados:

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ChamadoListagemController.php      ✓ Novo
│   │   ├── ChamadoCriacaoController.php       ✓ Novo
│   │   ├── ChamadoAtendimentoController.php   ✓ Novo
│   │   ├── ChamadoMensagemController.php      ✓ Novo
│   │   └── EstatisticasController.php         ✓ Novo
│   └── Requests/
│       ├── StoreChamadoRequest.php            ✓ Novo
│       ├── AssuirChamadoRequest.php           ✓ Novo
│       ├── TransferirChamadoRequest.php       ✓ Novo
│       ├── FinalizarChamadoRequest.php        ✓ Novo
│       └── CriarMensagemRequest.php           ✓ Novo
└── Policies/
    └── ChamadoPolicy.php                      ✓ Novo
```

### 3️⃣ Atualizar AppServiceProvider
✅ Já feito! O arquivo foi atualizado com:
```php
use App\Models\Chamado;
use App\Policies\ChamadoPolicy;

public function boot(): void
{
    Gate::policy(Chamado::class, ChamadoPolicy::class);
}
```

### 4️⃣ Configurar Logging de Auditoria

Editar `config/logging.php` e adicionar ao array `'channels'`:
```php
'auditoria' => [
    'driver' => 'daily',
    'path' => storage_path('logs/auditoria.log'),
    'level' => 'info',
    'days' => 30, // Manter logs por 30 dias
],
```

### 5️⃣ Limpar Cache
```bash
php artisan cache:clear
php artisan config:cache
php artisan route:cache
```

### 6️⃣ Testar Localmente
```bash
php artisan serve

# Em outro terminal
php artisan tinker
# Testar chamadas diretas
```

### 7️⃣ Monitorar Logs
```bash
# Ver logs em tempo real
tail -f storage/logs/auditoria-2026-05-26.log

# Ver logs gerais
tail -f storage/logs/laravel.log
```

---

## Testes de Segurança

### ✅ Teste 1: Autenticação Obrigatória
```bash
# Sem autenticação - deve recusar
curl -X GET http://localhost:8000/chamados

# Esperado: Redirect para /login
```

### ✅ Teste 2: Autorização por Policy
```bash
# Usuário comum tentando assumir chamado
# Esperado: AuthorizationException (403 Forbidden)
```

### ✅ Teste 3: Rate Limiting
```bash
# 15 requisições POST em 1 minuto
for i in {1..15}; do
  curl -X POST http://localhost:8000/chamados \
    -H "Authorization: Bearer $TOKEN" \
    -d '{"nome":"Test","departamento":"Infraestrutura","setor_usuario":"TI"}' \
    -w "\n"
done

# Esperado: Status 429 após 10 requisições
```

### ✅ Teste 4: Sanitização
```bash
# Tentar injetar HTML
POST /chamados
{
  "nome": "<script>alert('xss')</script>Nome",
  "departamento": "Infraestrutura",
  "setor_usuario": "TI"
}

# Esperado: Tags removidas, nome limpo
```

### ✅ Teste 5: Validação de Entrada
```bash
# Tentativa com departamento inválido
POST /chamados
{
  "nome": "João",
  "departamento": "DepartamentoFalso",
  "setor_usuario": "TI"
}

# Esperado: Erro de validação
```

---

## Rollback (Se Necessário)

Se precisar reverter para a versão anterior:

### Opção 1: Restaurar Banco de Dados
```bash
mysql -u root -p helpdesk < helpdesk_backup.sql
```

### Opção 2: Usar Git
```bash
# Ver histórico
git log --oneline

# Reverter para commit anterior
git revert COMMIT_ID

# Ou hard reset (CUIDADO!)
git reset --hard COMMIT_ID
```

### Opção 3: Restaurar Controllers
Se apenas os controllers tiverem problemas, reutilize o `ChamadoController` original (se estiver em outro branch).

---

## Troubleshooting

### ❌ Erro: "Class Not Found"
```
Solution: Rodar composer autoload
php artisan dump-autoload
```

### ❌ Erro: "Policy not found"
```
Solution: Verificar se ChamadoPolicy está registrada em AppServiceProvider
php artisan tinker
> Gate::policies()
```

### ❌ Erro: "Route not found"
```
Solution: Limpar cache de rotas
php artisan route:clear
php artisan route:cache
```

### ❌ Erro: "Permission denied" em logs
```
Solution: Ajustar permissões de pasta
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

---

## Monitoramento Contínuo

### Verificar Logs de Auditoria
```bash
# Buscar todas as criações de chamado
grep "Chamado criado" storage/logs/auditoria-*.log

# Buscar tentativas falhadas
grep "403\|Unauthorized" storage/logs/laravel.log

# Buscar rate limiting
grep "429\|Too Many Requests" storage/logs/laravel.log
```

### Alertas Recomendados
- ⚠️ Múltiplas tentativas de acesso não autorizado
- ⚠️ Muitas requisições em pouco tempo (rate limiting acionado)
- ⚠️ Erros de validação repetidos do mesmo IP
- ⚠️ Tentativas de acesso a recursos que não existem

---

## Documentação Adicional

Leia mais em: [SEGURANCA.md](./SEGURANCA.md)

---

**Status:** ✅ Implementação concluída
**Data:** 26 de maio de 2026
**Próximo Passo:** Executar testes de segurança
