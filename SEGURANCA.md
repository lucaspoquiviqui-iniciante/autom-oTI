# 🔒 Melhorias de Segurança - Sistema de Helpdesk

## Resumo da Refatoração

Este documento descreve todas as melhorias de segurança implementadas na aplicação de gerenciamento de chamados (helpdesk).

---

## 1. **Separação de Responsabilidades (Controllers)**

### Antes
- Tudo em um único `ChamadoController` (monolítico)
- Difícil manutenção e controle de permissões

### Depois
- **`ChamadoListagemController`** - Listagem, visualização e consultas (somente leitura)
- **`ChamadoCriacaoController`** - Criação de novos chamados
- **`ChamadoAtendimentoController`** - Operações de negócio (assumir, transferir, finalizar, arquivar)
- **`ChamadoMensagemController`** - Gerenciamento de mensagens internas
- **`EstatisticasController`** - Relatórios e análises

**Benefício:** Cada controller tem uma responsabilidade única, facilitando testes, manutenção e auditoria.

---

## 2. **Autenticação Obrigatória**

### Implementação
```php
public function __construct()
{
    $this->middleware('auth');
}
```

**Todas as rotas agora requerem autenticação.**

---

## 3. **Autorização por Policies**

### Policy: `ChamadoPolicy`
Controla quem pode fazer o quê:

| Ação | Quem Pode |
|------|-----------|
| **view** | Todos autenticados |
| **create** | Todos autenticados |
| **assume** | Técnicos/Admin |
| **transfer** | Técnico responsável ou Admin |
| **finalize** | Técnico responsável ou Admin |
| **archive** | Admin ou Técnico responsável |
| **message** | Técnico responsável ou Admin |

### Uso nos Controllers
```php
$this->authorize('assume', $chamado);
$this->authorize('transfer', $chamado);
$this->authorize('finalize', $chamado);
$this->authorize('archive', $chamado);
$this->authorize('message', $chamado);
```

---

## 4. **Validação Centralizada (Form Requests)**

### Request Classes Criadas
- `StoreChamadoRequest` - Criação de chamados
- `AssuirChamadoRequest` - Assumir chamados
- `TransferirChamadoRequest` - Transferir para outro departamento
- `FinalizarChamadoRequest` - Finalizar chamados
- `CriarMensagemRequest` - Criar mensagens

### Benefícios
✅ Validação centralizada e reutilizável
✅ Mensagens de erro personalizadas em português
✅ Regex para validação de entrada
✅ Sanitização automática de inputs

### Exemplo
```php
'nome' => ['required', 'string', 'max:120', 'regex:/^[\p{L}\s\-.\'"]+$/u'],
'telefone' => ['nullable', 'string', 'max:30', 'regex:/^[\d\s\-\(\)]+$/'],
```

---

## 5. **Sanitização de Inputs**

### Implementação
```php
public function validated(): array
{
    $data = parent::validated();
    
    // Remover tags HTML e espaços em branco
    $data['nome'] = trim(strip_tags($data['nome']));
    $data['descricao'] = trim($data['descricao'] ?? '');
    
    return $data;
}
```

**Proteção contra:**
- XSS (Cross-Site Scripting)
- Injeção de HTML/JavaScript
- Espaços em branco desnecessários

---

## 6. **Rate Limiting**

### Por Controller
```php
// ChamadoCriacaoController - máximo 10 por minuto
$this->middleware('throttle:10,1');

// ChamadoAtendimentoController - máximo 30 por minuto
$this->middleware('throttle:30,1');

// ChamadoMensagemController - máximo 20 por minuto
$this->middleware('throttle:20,1');
```

**Proteção contra:**
- Ataque de força bruta
- DoS (Denial of Service)
- Spam de operações

---

## 7. **Logging de Auditoria**

### Implementação
Todas as operações sensíveis são registradas em log:

```php
Log::channel('auditoria')->info('Chamado criado', [
    'chamado_id' => $chamado->id,
    'usuario' => auth()->user()->email,
    'ip' => request()->ip(),
    'dados' => $data,
]);
```

### Operações Auditadas
- ✅ Criação de chamado
- ✅ Assunção de chamado
- ✅ Transferência de departamento
- ✅ Finalização de chamado
- ✅ Arquivamento de chamado
- ✅ Criação de mensagem

### Localização dos Logs
```
storage/logs/auditoria-YYYY-MM-DD.log
```

---

## 8. **Proteção CSRF**

Automaticamente incluída pelo Laravel em todos os formulários POST/PUT/DELETE.

### No Blade
```blade
<form method="POST" action="{{ route('chamados.store') }}">
    @csrf
    <!-- campos do formulário -->
</form>
```

---

## 9. **Rotas Organizadas**

### Estrutura de Rotas
```
✓ Rotas públicas (logout)
✓ Rotas autenticadas (middleware 'auth')
  - Listagem (GET)
  - Criação (POST)
  - Atendimento (POST)
  - Mensagens (POST)
```

---

## 10. **Melhorias Adicionais**

### Validação Mínima de Conteúdo
```php
'solucao' => ['required', 'string', 'max:3000', 'min:10'],
'mensagem' => ['required', 'string', 'max:3000', 'min:5'],
```

### Sanitização de Departamentos
```php
'departamento' => ['required', 'in:' . implode(',', Chamado::DEPARTAMENTOS)],
```
**Previne injeção de departamentos inválidos.**

---

## 🚀 Como Usar

### 1. Criar um Chamado
```
POST /chamados
Middleware: auth
Body: {
    "nome": "João Silva",
    "telefone": "(11) 99999-9999",
    "setor_usuario": "TI",
    "departamento": "Infraestrutura",
    "descricao": "Erro ao conectar na rede wireless"
}
```

### 2. Assumir um Chamado (apenas técnicos)
```
POST /chamados/{id}/assumir
Middleware: auth, throttle:30,1
Policy: assume
Body: {
    "tecnico": "Carlos Técnico"
}
```

### 3. Transferir para Outro Departamento
```
POST /chamados/{id}/transferir
Middleware: auth, throttle:30,1
Policy: transfer
Body: {
    "departamento": "Suporte",
    "tecnico": "Maria Silva",
    "motivo": "Fora da minha expertise"
}
```

### 4. Finalizar Chamado
```
POST /chamados/{id}/finalizar
Middleware: auth, throttle:30,1
Policy: finalize
Body: {
    "tecnico": "Carlos Técnico",
    "solucao": "Resetei o roteador e o acesso foi restaurado com sucesso."
}
```

### 5. Registrar Mensagem
```
POST /chamados/{id}/mensagens
Middleware: auth, throttle:20,1
Policy: message
Body: {
    "autor_nome": "Carlos Técnico",
    "mensagem": "Aguardando feedback do usuário..."
}
```

---

## ⚙️ Configuração

### Configurar Canal de Log de Auditoria

Em `config/logging.php`, adicione:
```php
'auditoria' => [
    'driver' => 'daily',
    'path' => storage_path('logs/auditoria.log'),
    'level' => 'info',
],
```

---

## 🔍 Verificação

### Testar Autenticação
```bash
# Deve redirecionar para login
curl -X GET http://localhost:8000/chamados
```

### Testar Rate Limiting
```bash
# Depois de 10 requisições em 1 minuto, receberá erro 429
for i in {1..15}; do
    curl -X POST http://localhost:8000/chamados \
        -H "Authorization: Bearer TOKEN" \
        -d '...'
done
```

### Verificar Logs de Auditoria
```bash
tail -f storage/logs/auditoria-2026-05-26.log
```

---

## 📝 Próximas Melhorias (Sugeridas)

- [ ] Implementar roles de usuário (Admin, Técnico, Usuário)
- [ ] Adicionar 2FA (Two-Factor Authentication)
- [ ] Implementar soft deletes para chamados
- [ ] Adicionar permissões granulares por departamento
- [ ] Criptografia de dados sensíveis
- [ ] API com autenticação OAuth2
- [ ] Webhooks para notificações
- [ ] Dashboard de auditoria

---

## 📚 Referências

- [Laravel Authentication](https://laravel.com/docs/11.x/authentication)
- [Laravel Authorization (Policies)](https://laravel.com/docs/11.x/authorization)
- [Laravel Validation](https://laravel.com/docs/11.x/validation)
- [Laravel Rate Limiting](https://laravel.com/docs/11.x/routing#rate-limiting)
- [Laravel Logging](https://laravel.com/docs/11.x/logging)

---

**Data:** 26 de maio de 2026
**Versão:** 1.0
