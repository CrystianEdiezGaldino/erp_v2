# 📋 CONTEXTO DO PROJETO ERP-V2

## 🎯 Visão Geral
Sistema ERP (Enterprise Resource Planning) desenvolvido em Laravel 10 com interface moderna usando Bootstrap 5.3.2. O sistema gerencia vendas, caixa, relatórios e métodos de pagamento para pequenas e médias empresas.

## 🏗️ Arquitetura Técnica

### Backend
- **Framework**: Laravel 10.x
- **PHP**: 8.1+
- **Banco de Dados**: MySQL/SQLite
- **Autenticação**: Laravel Auth (Sanctum para API)
- **Servidor**: PHP Artisan Serve (desenvolvimento)

### Frontend
- **CSS Framework**: Bootstrap 5.3.2 (local via npm)
- **Ícones**: Bootstrap Icons
- **JavaScript**: Vanilla JS + Axios
- **Build Tool**: Vite
- **Gráficos**: Chart.js
- **Interatividade**: SortableJS

### Dependências Principais
```json
{
  "dependencies": {
    "@popperjs/core": "^2.11.8",
    "bootstrap": "^5.3.2"
  },
  "devDependencies": {
    "axios": "^1.1.2",
    "laravel-vite-plugin": "^0.8.0",
    "vite": "^4.0.0"
  }
}
```

## 📁 Estrutura do Projeto

### Diretórios Principais
```
erp-v2/
├── app/
│   ├── Http/Controllers/
│   │   └── AuthController.php          # Autenticação
│   └── Models/
├── resources/
│   ├── views/
│   │   ├── auth/
│   │   │   └── login.blade.php         # Página de login
│   │   ├── layouts/
│   │   │   └── app.blade.php           # Layout principal
│   │   ├── cash/                       # Módulo Caixa
│   │   ├── sales/                      # Módulo Vendas
│   │   ├── payment-methods/            # Métodos de Pagamento
│   │   └── reports/                    # Relatórios
│   ├── js/
│   │   ├── app.js                      # Entry point JS
│   │   └── bootstrap.js                # Config Bootstrap/Axios
│   └── css/
│       └── app.css                     # Estilos customizados
├── routes/
│   ├── web.php                         # Rotas web
│   └── api.php                         # Rotas API
└── public/                             # Assets compilados
```

## 🔐 Sistema de Autenticação

### Credenciais Padrão
- **Email**: `admin@erp.com`
- **Senha**: `admin123`

### Rotas de Autenticação
- `GET /` → Redireciona para login
- `GET /login` → Formulário de login (credenciais pré-preenchidas)
- `POST /login` → Processa autenticação

### Middleware
- Todas as rotas principais protegidas por `auth` middleware
- Redirecionamento automático para login se não autenticado

## 🎨 Interface e UX

### Design System
- **Tema**: Bootstrap 5 com customizações
- **Cores Primárias**: Azul (#0d6efd)
- **Tipografia**: Sistema de fontes Bootstrap
- **Responsividade**: Mobile-first approach

### Componentes Principais
- Sidebar de navegação
- Cards informativos no dashboard
- Tabelas responsivas com paginação
- Formulários com validação
- Modais para ações rápidas
- Gráficos interativos

## 🚀 Módulos Implementados

### 1. Dashboard
- **Rota**: `/dashboard`
- **Funcionalidades**: Visão geral, métricas, gráficos
- **Arquivo**: `resources/views/dashboard.blade.php`

### 2. Caixa
- **Rotas**: `/cash`, `/cash/movements`, `/cash/close`
- **Funcionalidades**: Abertura, movimentações, fechamento
- **Arquivos**: `resources/views/cash/`

### 3. Vendas
- **Rota**: `/sales`
- **Funcionalidades**: Registro de vendas, histórico
- **Arquivo**: `resources/views/sales/index.blade.php`

### 4. Métodos de Pagamento
- **Rota**: `/payment-methods`
- **Funcionalidades**: CRUD de métodos de pagamento
- **Arquivo**: `resources/views/payment-methods/index.blade.php`

### 5. Relatórios
- **Rota**: `/reports/daily`
- **Funcionalidades**: Relatórios diários, exportação
- **Arquivo**: `resources/views/reports/daily.blade.php`

## 🛠️ Configurações de Desenvolvimento

### Servidor Local
```bash
# Iniciar servidor Laravel
php artisan serve
# URL: http://127.0.0.1:8000
```

### Build Assets
```bash
# Desenvolvimento (watch mode)
npm run dev

# Produção
npm run build
```

### Banco de Dados
```bash
# Executar migrações
php artisan migrate

# Seeders (se disponível)
php artisan db:seed
```

## 📊 Funcionalidades Técnicas

### API Endpoints
- Autenticação via Sanctum
- CRUD para todos os módulos
- Validação de dados
- Respostas JSON padronizadas

### Segurança
- CSRF Protection habilitado
- Validação de entrada
- Sanitização de dados
- Middleware de autenticação

### Performance
- Assets otimizados via Vite
- Lazy loading de componentes
- Cache de configurações
- Compressão de assets

## 🔧 Configurações Importantes

### Variáveis de Ambiente (.env)
```env
APP_NAME="ERP Sistema"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_v2
```

### Vite Configuration
- Entry points: `resources/js/app.js`, `resources/css/app.css`
- Bootstrap local configurado
- Hot reload habilitado

## 📝 Padrões de Código

### Laravel
- PSR-4 autoloading
- Eloquent ORM
- Blade templating
- Artisan commands

### Frontend
- Componentes reutilizáveis
- Nomenclatura BEM para CSS
- JavaScript modular
- Responsividade mobile-first

## 🚦 Status Atual

### ✅ Implementado
- [x] Estrutura base Laravel
- [x] Sistema de autenticação
- [x] Bootstrap 5.3.2 local
- [x] Layout responsivo
- [x] Módulos principais (Dashboard, Caixa, Vendas, etc.)
- [x] Rotas e middleware
- [x] Assets otimizados

### 🔄 Em Desenvolvimento
- [ ] Funcionalidades avançadas dos módulos
- [ ] Testes automatizados
- [ ] Documentação da API
- [ ] Deploy em produção

## 📞 Comandos Úteis

```bash
# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Gerar chave da aplicação
php artisan key:generate

# Verificar rotas
php artisan route:list

# Executar testes
php artisan test
```

## 🎯 Próximos Passos Sugeridos

1. **Implementar CRUDs completos** para cada módulo
2. **Adicionar validações** nos formulários
3. **Criar seeders** para dados de teste
4. **Implementar testes** unitários e de feature
5. **Configurar CI/CD** para deploy automático
6. **Adicionar logs** e monitoramento
7. **Otimizar performance** com cache Redis
8. **Implementar backup** automático do banco

---

**Última atualização**: {{ date('d/m/Y H:i') }}
**Versão**: 2.0.0
**Desenvolvedor**: Sistema ERP Team