# 🏪 Sistema ERP - Ponto de Venda

Sistema completo de ERP (Enterprise Resource Planning) desenvolvido em Laravel para gestão de pequenas e médias empresas, com foco em ponto de venda, controle de estoque e relatórios gerenciais.

## 📋 Funcionalidades

### 🔐 Autenticação e Autorização
- Sistema completo de login/logout
- Controle de acesso por perfis (Admin, Vendedor, Gerente)
- Gestão de usuários e permissões

### 💰 Gestão de Caixa
- Abertura e fechamento de caixa
- Controle de sangrias e reforços
- Histórico completo de movimentações
- Relatórios de caixa por período

### 🛒 Ponto de Venda (PDV)
- Interface intuitiva para vendas
- Suporte a múltiplos métodos de pagamento
- Cálculo automático de troco
- Impressão de cupons fiscais
- Cancelamento e devolução de vendas

### 📦 Gestão de Estoque
- Cadastro de produtos e ingredientes
- Controle de estoque mínimo
- Alertas de estoque baixo
- Movimentações de entrada e saída
- Relatórios de estoque

### 🏷️ Cadastros Básicos
- Categorias de produtos
- Fornecedores
- Métodos de pagamento
- Produtos e ingredientes

### 📊 Relatórios e Dashboards
- Dashboard com KPIs em tempo real
- Relatórios de vendas detalhados
- Relatórios financeiros
- Relatórios de desempenho
- Relatórios de estoque
- Exportação em PDF e Excel

## 🚀 Instalação

### Pré-requisitos

- PHP >= 8.1
- Composer
- Node.js >= 16
- MySQL >= 5.7 ou PostgreSQL >= 10
- Servidor web (Apache/Nginx)

### Passo a Passo

1. **Clone o repositório**
```bash
git clone https://github.com/seu-usuario/erp-v2.git
cd erp-v2
```

2. **Instale as dependências PHP**
```bash
composer install
```

3. **Instale as dependências JavaScript**
```bash
npm install
```

4. **Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configure o banco de dados**
Edite o arquivo `.env` com suas configurações:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_database
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

6. **Execute as migrações**
```bash
php artisan migrate
```

7. **Execute os seeders (opcional)**
```bash
php artisan db:seed
```

8. **Compile os assets**
```bash
npm run build
```

9. **Inicie o servidor**
```bash
php artisan serve
```

O sistema estará disponível em `http://localhost:8000`

## 🏗️ Arquitetura do Sistema

### Estrutura de Pastas

```
app/
├── Console/           # Comandos Artisan
├── Exceptions/        # Tratamento de exceções
├── Exports/          # Classes de exportação (Excel/PDF)
├── Helpers/          # Classes auxiliares
├── Http/
│   ├── Controllers/  # Controladores da aplicação
│   ├── Middleware/   # Middlewares personalizados
│   └── Requests/     # Form Requests
├── Models/           # Modelos Eloquent
├── Providers/        # Service Providers
└── Services/         # Serviços da aplicação

resources/
├── css/              # Estilos CSS
├── js/               # JavaScript
└── views/            # Templates Blade
    ├── auth/         # Autenticação
    ├── cash/         # Gestão de caixa
    ├── dashboard/    # Dashboard
    ├── exports/      # Templates PDF
    ├── layouts/      # Layouts base
    ├── products/     # Produtos
    ├── reports/      # Relatórios
    ├── sales/        # Vendas
    └── system/       # Sistema/Usuários

database/
├── migrations/       # Migrações do banco
├── seeders/         # Seeders
└── factories/       # Factories para testes
```

### Principais Modelos

- **User**: Usuários do sistema
- **Sale**: Vendas realizadas
- **SaleItem**: Itens de cada venda
- **Product**: Produtos cadastrados
- **Category**: Categorias de produtos
- **Supplier**: Fornecedores
- **Payment**: Métodos de pagamento
- **Cash**: Controle de caixa

## 🔧 Configuração

### Variáveis de Ambiente

```env
# Aplicação
APP_NAME="Sistema ERP"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost

# Banco de Dados
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_database
DB_USERNAME=usuario
DB_PASSWORD=senha

# Cache e Sessão
CACHE_DRIVER=file
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Exportação PDF
DOMPDF_ENABLE_REMOTE=true
DOMPDF_ENABLE_CSS_FLOAT=true
```

### Configurações Importantes

1. **Timezone**: Configure o timezone no arquivo `config/app.php`
2. **Locale**: Defina o idioma padrão (pt_BR)
3. **Currency**: Configure a moeda no sistema

## 📱 Uso do Sistema

### Primeiro Acesso

1. Acesse o sistema via navegador
2. Faça login com as credenciais padrão:
   - **Email**: admin@admin.com
   - **Senha**: password
3. Altere a senha padrão
4. Configure os dados da empresa

### Fluxo Básico de Operação

1. **Abertura de Caixa**: Inicie o dia abrindo o caixa
2. **Cadastros**: Configure produtos, categorias e fornecedores
3. **Vendas**: Realize vendas através do PDV
4. **Relatórios**: Acompanhe o desempenho via relatórios
5. **Fechamento**: Feche o caixa ao final do dia

## 🛠️ Desenvolvimento

### Comandos Úteis

```bash
# Executar testes
php artisan test

# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Gerar nova migration
php artisan make:migration create_table_name

# Gerar novo controller
php artisan make:controller ControllerName

# Gerar novo model
php artisan make:model ModelName -m
```

### Padrões de Código

- PSR-12 para formatação
- Eloquent ORM para banco de dados
- Blade para templates
- Bootstrap 5 para UI

## 📊 Dependências

### PHP (Composer)
- **laravel/framework**: ^10.0 - Framework principal
- **barryvdh/laravel-dompdf**: ^3.1 - Geração de PDFs
- **maatwebsite/excel**: ^3.1 - Exportação Excel
- **laravel/sanctum**: ^3.2 - Autenticação API

### JavaScript (NPM)
- **bootstrap**: ^5.3.0 - Framework CSS
- **jquery**: ^3.6.0 - Biblioteca JavaScript
- **chart.js**: ^4.0.0 - Gráficos e dashboards

## 🔒 Segurança

- Autenticação via Laravel Sanctum
- Proteção CSRF em formulários
- Validação de dados de entrada
- Sanitização de saídas
- Controle de acesso por rotas

## 📈 Performance

- Cache de configurações
- Otimização de queries
- Lazy loading de relacionamentos
- Compressão de assets
- CDN para recursos estáticos

## 🐛 Troubleshooting

### Problemas Comuns

1. **Erro 500**: Verifique logs em `storage/logs/laravel.log`
2. **Banco não conecta**: Confirme credenciais no `.env`
3. **Assets não carregam**: Execute `npm run build`
4. **Permissões**: Configure permissões das pastas `storage/` e `bootstrap/cache/`

### Logs

```bash
# Visualizar logs em tempo real
tail -f storage/logs/laravel.log

# Limpar logs antigos
php artisan log:clear
```

## 📞 Suporte

Para suporte técnico ou dúvidas:
- 📧 Email: suporte@sistema-erp.com
- 📱 WhatsApp: (11) 99999-9999
- 🌐 Site: https://sistema-erp.com

## 📄 Licença

Este projeto está licenciado sob a [MIT License](LICENSE).

---

**Desenvolvido com ❤️ para pequenas e médias empresas**
