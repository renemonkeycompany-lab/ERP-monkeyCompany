# 🚀 **Monkey Company ERP - Sistema Completo e Seguro**

Um sistema ERP moderno e seguro construído com **Vue.js 3 + Composition API + Laravel 12**, implementando as melhores práticas de segurança e experiência do usuário.

## 🛡️ **SISTEMA DE LOGIN COMPLETO E SEGURO**

### ✨ **Funcionalidades Implementadas**

#### **1️⃣ Campos Essenciais**
- ✅ **Usuário/Email**: Validação completa com mensagens de erro
- ✅ **Senha**: Forte, com validação de complexidade
- ✅ **Lembrar-me**: Opção segura para manter sessão
- ✅ **Botão "Entrar"**: Com validação e estados de loading

#### **2️⃣ Recursos de Segurança Avançados**
- ✅ **Recuperar Senha**: Sistema completo de reset via email
- ✅ **Mostrar/Ocultar Senha**: Toggle visual para melhor UX
- ✅ **Captcha Inteligente**: Ativado após 3 tentativas falhadas
- ✅ **Rate Limiting**: Bloqueio após 5 tentativas (5 min)
- ✅ **Validação de Email**: Suporte para verificação obrigatória

#### **3️⃣ Segurança no Backend**
- ✅ **Criptografia**: Bcrypt para senhas
- ✅ **Rate Limiting**: Proteção contra brute force
- ✅ **Logs de Segurança**: Rastreamento completo de eventos
- ✅ **Tokens JWT**: Laravel Sanctum com expiração
- ✅ **Validação Robusta**: Regras de senha complexas

#### **4️⃣ Segurança na Comunicação**
- ✅ **HTTPS Ready**: Configurado para produção
- ✅ **Headers de Segurança**: CSP, XSS Protection, etc.
- ✅ **CORS Configurado**: Proteção contra ataques cross-origin
- ✅ **CSRF Protection**: Laravel built-in
- ✅ **Sanitização**: Validação e limpeza de inputs

#### **5️⃣ Experiência do Usuário**
- ✅ **Feedback Claro**: Mensagens de erro específicas
- ✅ **Validação Visual**: Campos obrigatórios marcados
- ✅ **Estados de Loading**: Indicadores visuais
- ✅ **Responsividade**: Funciona em todos os dispositivos
- ✅ **Acessibilidade**: Labels e ARIA apropriados

## 🏗️ **ARQUITETURA TÉCNICA**

### **Frontend (Vue.js 3)**
```
src/
├── components/          # Componentes reutilizáveis
│   ├── SideBar.vue     # Sidebar colapsável e responsiva
│   └── common/         # Componentes comuns
├── views/              # Páginas da aplicação
│   ├── auth/
│   │   └── Login.vue  # Sistema de login completo
│   ├── Dashboard.vue  # Dashboard principal
│   └── Usuarios.vue   # Gestão de usuários
├── stores/             # Gerenciamento de estado (Pinia)
│   └── auth.js        # Store de autenticação
├── services/           # Serviços e APIs
│   └── api.js         # Configuração Axios
└── router/             # Roteamento (Vue Router)
    ├── index.js       # Configuração de rotas
    └── guards.js      # Guards de autenticação
```

### **Backend (Laravel 12)**
```
app/
├── Http/
│   ├── Controllers/
│   │   └── AuthController.php    # Autenticação completa
│   └── Middleware/
│       ├── AuthMiddleware.php    # Middleware de auth
│       └── SecurityHeadersMiddleware.php  # Headers de segurança
├── Models/
│   └── User.php                  # Modelo com campos de segurança
└── Providers/
    └── AppServiceProvider.php    # Configurações do Sanctum

config/
├── security.php                  # Configurações de segurança
├── cors.php                      # Configuração CORS
└── sanctum.php                  # Configuração Sanctum

database/
├── migrations/                   # Estrutura do banco
└── seeders/                     # Dados iniciais
```

## 🔒 **SISTEMA DE SEGURANÇA IMPLEMENTADO**

### **Rate Limiting**
- **Login**: 5 tentativas → 5 min bloqueio
- **Reset Senha**: 3 tentativas → 10 min bloqueio
- **Registro**: 5 tentativas → 15 min bloqueio

### **Validação de Senha**
- **Mínimo**: 8 caracteres
- **Obrigatório**: Maiúscula, minúscula, número, símbolo
- **Histórico**: Não reutilizar últimas 5 senhas
- **Expiração**: 90 dias (configurável)

### **Proteções Ativas**
- **Captcha**: Ativado após 3 tentativas falhadas
- **Logs**: Rastreamento de todos os eventos de segurança
- **IP Tracking**: Monitoramento de tentativas por IP
- **Token Expiration**: Tokens expiram em 30 dias
- **Session Security**: Headers de segurança HTTP

### **Headers de Segurança**
```http
X-Frame-Options: SAMEORIGIN
X-Content-Type-Options: nosniff
X-XSS-Protection: 1; mode=block
Content-Security-Policy: default-src 'self'
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: geolocation=(), microphone=(), camera=()
```

## 🚀 **INSTALAÇÃO E CONFIGURAÇÃO**

### **Pré-requisitos**
- PHP 8.2+
- Node.js 18+
- Composer
- SQLite/MySQL/PostgreSQL

### **1. Clone o Projeto**
```bash
git clone <repository-url>
cd monkey-company-project
```

### **2. Backend (Laravel)**
```bash
# Instalar dependências
composer install

# Configurar ambiente
cp env.example .env
# Editar .env com suas configurações

# Gerar chave da aplicação
php artisan key:generate

# Executar migrações
php artisan migrate

# Popular banco com dados iniciais
php artisan db:seed

# Iniciar servidor
php artisan serve --port=8000
```

### **3. Frontend (Vue.js)**
```bash
# Instalar dependências
npm install

# Configurar variáveis de ambiente
cp env.example .env.frontend
# Editar .env.frontend

# Iniciar servidor de desenvolvimento
npm run dev
```

### **4. Configurações de Segurança**
```bash
# Configurar variáveis de segurança no .env
LOGIN_MAX_ATTEMPTS=5
LOGIN_LOCKOUT_TIME=300
CAPTCHA_ENABLED=true
PASSWORD_MIN_LENGTH=8
SECURITY_LOGGING_ENABLED=true
```

## 🔧 **CONFIGURAÇÕES DE SEGURANÇA**

### **Variáveis de Ambiente (.env)**
```env
# Rate Limiting
LOGIN_MAX_ATTEMPTS=5
LOGIN_LOCKOUT_TIME=300
LOGIN_CAPTCHA_THRESHOLD=3

# Senhas
PASSWORD_MIN_LENGTH=8
PASSWORD_REQUIRE_UPPERCASE=true
PASSWORD_REQUIRE_SYMBOLS=true

# Captcha
CAPTCHA_ENABLED=true
CAPTCHA_DRIVER=simple

# Logs
SECURITY_LOGGING_ENABLED=true
SECURITY_LOGGING_CHANNEL=stack
```

### **Configuração de Captcha**
```php
// config/security.php
'captcha' => [
    'enabled' => env('CAPTCHA_ENABLED', true),
    'driver' => env('CAPTCHA_DRIVER', 'simple'),
    'threshold' => env('LOGIN_CAPTCHA_THRESHOLD', 3),
],
```

## 📱 **FUNCIONALIDADES DO SISTEMA**

### **Autenticação**
- ✅ Login seguro com validações
- ✅ Registro de usuários
- ✅ Recuperação de senha
- ✅ Logout seguro
- ✅ Sessões persistentes

### **Dashboard**
- ✅ Interface responsiva
- ✅ Sidebar colapsável
- ✅ Navegação intuitiva
- ✅ Informações do usuário

### **Gestão de Usuários**
- ✅ Listagem de usuários
- ✅ Perfis de usuário
- ✅ Controle de acesso
- ✅ Histórico de atividades

## 🧪 **TESTES DE SEGURANÇA**

### **Teste de Rate Limiting**
```bash
# Tentar login múltiplas vezes
for i in {1..6}; do
  curl -X POST http://localhost:8000/api/auth/login \
    -H "Content-Type: application/json" \
    -d '{"email":"test@test.com","password":"wrong"}'
done
```

### **Teste de Headers de Segurança**
```bash
curl -I http://localhost:8000/api/auth/login
# Verificar headers de segurança retornados
```

### **Teste de Validação de Senha**
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","email":"test@test.com","password":"weak"}'
# Deve retornar erro de validação
```

## 📊 **MONITORAMENTO E LOGS**

### **Logs de Segurança**
- ✅ Tentativas de login (sucesso/falha)
- ✅ Rate limiting excedido
- ✅ Mudanças de senha
- ✅ Atualizações de perfil
- ✅ Atividades suspeitas

### **Localização dos Logs**
```bash
# Logs do Laravel
tail -f storage/logs/laravel.log

# Logs de segurança específicos
grep "Security Event" storage/logs/laravel.log
```

## 🚀 **DEPLOY EM PRODUÇÃO**

### **Checklist de Segurança**
- [ ] HTTPS configurado
- [ ] Variáveis de ambiente seguras
- [ ] Headers de segurança ativos
- [ ] Rate limiting configurado
- [ ] Logs de segurança ativos
- [ ] Captcha configurado
- [ ] Validação de senhas forte
- [ ] CORS configurado corretamente

### **Configurações de Produção**
```env
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error
CAPTCHA_ENABLED=true
SECURITY_LOGGING_ENABLED=true
SESSION_SECURE_COOKIES=true
```

## 🤝 **CONTRIBUIÇÃO**

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📄 **LICENÇA**

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

## 📞 **SUPORTE**

- **Email**: suporte@monkeycompany.com
- **Documentação**: [Wiki do Projeto]
- **Issues**: [GitHub Issues]

---

## 🎯 **RESUMO DAS IMPLEMENTAÇÕES**

### **✅ COMPLETO E SEGURO**
- Sistema de login com todas as camadas de proteção
- Validações robustas no frontend e backend
- Rate limiting e proteção contra brute force
- Captcha inteligente e logs de segurança
- Headers de segurança HTTP
- Experiência do usuário otimizada

### **✅ ARQUITETURA MODERNA**
- Vue.js 3 + Composition API
- Laravel 12 + Sanctum
- Pinia para gerenciamento de estado
- Sistema de rotas protegidas
- Middleware de segurança

### **✅ PRONTO PARA PRODUÇÃO**
- Configurações de segurança completas
- Logs e monitoramento
- Responsividade e acessibilidade
- Documentação completa
- Testes de segurança

**🎉 Sistema ERP Monkey Company - Login Completo e Seguro Implementado com Sucesso!** 