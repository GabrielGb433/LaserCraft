# 🎯 LaserCraft - Documentação Completa

## O Que é LaserCraft?

**LaserCraft** é um **painel de administração (Admin Panel)** para gerenciar uma loja/catálogo de produtos. É como um **Shopify simplificado** onde você pode:

- ✅ Criar, editar e deletar produtos
- ✅ Organizar em categorias
- ✅ Fazer upload de imagens
- ✅ Gerenciar SEO
- ✅ Ver dashboard com resumo

---

## 🏗️ Como o Projeto Está Estruturado?

### Frontend (O que o usuário vê)
```
Página pública (landing page)
    ↓
Admin Panel (após login)
    ├── Dashboard
    ├── Produtos (CRUD)
    ├── Categorias (CRUD)
    └── Settings
```

### Backend (O que funciona por trás)
```
Laravel API
    ↓
Banco de Dados (SQLite/MySQL)
    ↓
Modelos & Validações
    ↓
Controllers (lógica)
```

---

## 🔧 Tecnologias Usadas

### Linguagens
- **PHP 8.3** - Backend
- **JavaScript** - Frontend interativo
- **HTML/CSS** - Interface

### Frameworks & Libraries
- **Laravel 13** - Backend framework
- **Tailwind CSS** - Styling
- **Alpine.js** - JavaScript reativo
- **Vite** - Build tool (compila CSS/JS)

### Banco de Dados
- **SQLite** - Local (desenvolvimento)
- **MySQL/PostgreSQL** - Produção (recomendado)

### Outros
- **Blade** - Template engine (Laravel)
- **Eloquent** - ORM (database)
- **Composer** - Gerenciador de pacotes PHP
- **NPM** - Gerenciador de pacotes Node

---

## 📦 O Que Foi Implementado

### 1. Admin Panel Completo
- ✅ Dashboard com resumo
- ✅ Gerenciar categorias (criar, editar, deletar)
- ✅ Gerenciar produtos com campos completos
- ✅ Upload de múltiplas imagens por produto
- ✅ SEO integrado (title, description, keywords)
- ✅ Sistema de status (ativo, destaque, mais vendido)

### 2. Sistema de Tema Claro/Escuro
- ✅ Toggle button no header
- ✅ CSS Variables dinâmicas
- ✅ Salva preferência no localStorage
- ✅ Sincroniza entre abas
- ✅ Detecta preferência do SO automaticamente

### 3. Segurança
- ✅ Autenticação de usuários
- ✅ Autorização (apenas admins)
- ✅ Proteção CSRF (tokens)
- ✅ Validação de dados
- ✅ Hash seguro de senhas

---

## 🚀 Como Colocar Online

### Opção 1: Hosting Compartilhado (cPanel)
**Tempo**: 1-2 horas
**Custo**: R$5-20/mês
**Recomendado para**: Pequenos projetos

```
1. Contratar hosting (Hostinger, Bluehost, etc)
2. Fazer upload via FTP
3. Criar banco de dados via cPanel
4. Configurar .env
5. Executar migrations
```

### Opção 2: VPS (DigitalOcean, Linode)
**Tempo**: 2-3 horas
**Custo**: R$25-50/mês
**Recomendado para**: Crescimento

```
1. Criar droplet (Ubuntu 22.04)
2. SSH e instalar PHP, Nginx, MySQL
3. Clonar repositório Git
4. Instalar dependências
5. Configurar domínio e SSL
```

### Opção 3: PaaS (Heroku, Railway, Render)
**Tempo**: 30 minutos
**Custo**: Grátis até certo ponto
**Recomendado para**: Prototipagem

```
1. Conectar repositório Git
2. Configurar variáveis de ambiente
3. Deploy automático
```

---

## 📊 Banco de Dados Explicado

### O Que é?
Um banco de dados é como um **arquivo Excel gigante** onde armazenamos dados da aplicação.

### Tabelas (Sheets no Excel)

#### `users` (Usuários)
```
ID | Nome   | Email              | Senha Hash | É Admin?
1  | Admin  | admin@example.com  | 123abc...  | Sim
2  | João   | joao@example.com   | 456def...  | Não
```

#### `categories` (Categorias)
```
ID | Nome      | Slug      | Descrição
1  | Madeiras  | madeiras  | Produtos em madeira
2  | Acrílicos | acrilicos | Produtos em acrílico
```

#### `products` (Produtos)
```
ID | Nome           | Preço | Categoria | Ativo? | Descrição
1  | Placa MDF 1m   | 50.00 | 1         | Sim    | Placa MDF...
2  | Acrílico 2mm   | 30.00 | 2         | Sim    | Acrílico...
```

#### `product_images` (Imagens)
```
ID | Produto ID | URL da Imagem        | É Principal?
1  | 1          | /storage/img-1.jpg   | Sim
2  | 1          | /storage/img-2.jpg   | Não
```

---

## 🔑 Chaves de Acesso

### Desenvolvimento (Local)
```
URL: http://localhost:8000
Login: admin@example.com
Senha: password
```

### Produção (Seu servidor)
```
URL: https://seu-dominio.com
Login: [configurado durante setup]
Senha: [configurado durante setup]
```

---

## 📝 Arquivos Importantes (O Que Fazer Com Eles)

### `.env` - CRÍTICO
- Arquivo de configuração
- NÃO commitar no Git
- Conter senhas e chaves privadas
- Exemplo:
  ```
  APP_URL=https://seu-dominio.com
  DB_PASSWORD=sua-senha-bd
  APP_KEY=base64:xxxxx
  ```

### `composer.json` - Dependências PHP
- Lista todas as libraries PHP que usa
- Quando alguém clona o projeto:
  ```bash
  composer install  # Baixa tudo automaticamente
  ```

### `package.json` - Dependências Node
- Lista libraries JavaScript
- Para build do frontend:
  ```bash
  npm install   # Baixa tudo
  npm run build # Compila CSS/JS
  ```

### `database/migrations/` - Schema do Banco
- Arquivos que definem estrutura das tabelas
- Quando publicar:
  ```bash
  php artisan migrate  # Cria as tabelas
  ```

---

## 🌐 URLs Após Publicação

| URL | O Quê |
|-----|-------|
| `https://seu-dominio.com` | Home pública |
| `https://seu-dominio.com/admin` | Dashboard admin |
| `https://seu-dominio.com/login` | Tela de login |
| `https://seu-dominio.com/admin/products` | Gerenciar produtos |
| `https://seu-dominio.com/admin/categories` | Gerenciar categorias |

---

## ⚡ Comandos Essenciais

### Desenvolvimento Local
```bash
# Iniciar servidor
php artisan serve

# Compilar CSS/JS (outra aba)
npm run dev

# Criar novo usuario/admin
php artisan tinker
>>> User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => bcrypt('123456'), 'is_admin' => true])
```

### Publicação em Produção
```bash
# Instalar/atualizar dependências
composer install --no-dev --optimize-autoloader
npm install && npm run build

# Configurar banco de dados
php artisan migrate --force

# Limpar caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Debugging
```bash
# Ver logs em tempo real
php artisan tail

# Console interativo
php artisan tinker

# Limpar tudo
php artisan cache:clear && php artisan view:clear
```

---

## 🎨 Tema Claro/Escuro - Como Funciona

### Fluxo
```
Usuário clica no botão "Tema"
    ↓
JavaScript chama window.themeManager.toggle()
    ↓
Adiciona classe "light" no <html>
    ↓
CSS Variables mudam cores
    ↓
Salva escolha no localStorage
    ↓
Próxima vez que abrir, aplica automaticamente
```

### Cores Usadas
```css
/* Dark Mode (padrão) */
Fundo: #0f172a (azul muito escuro)
Texto: #ffffff (branco)
Acento: #f59e0b (âmbar/amarelo)

/* Light Mode */
Fundo: #f8fafc (branco quase)
Texto: #0f172a (azul escuro)
Acento: #f59e0b (mesmo âmbar)
```

---

## 🔐 Segurança - O Que Lembrar

### Em Desenvolvimento
- APP_DEBUG = true ✅ (ok para ver erros)
- APP_KEY = pode ser qualquer coisa ✅

### Em Produção (CRÍTICO!)
- APP_DEBUG = false ❌ (nunca deixar true!)
- APP_KEY = chave aleatória única ❌ (usar php artisan key:generate)
- .env = nunca commitar ❌ (criar no servidor)
- SSL/HTTPS = obrigatório ❌
- Firewall = configurado ❌
- Backups = automáticos ❌

---

## 📈 Próximos Passos (Para Evoluir)

1. **E-commerce real**: Adicionar carrinho e pagamento
2. **Análises**: Dashboard com gráficos de vendas
3. **API**: Expor dados para apps mobile
4. **Notificações**: Enviar emails quando há novo pedido
5. **Relacionamentos**: Múltiplos usuários/empresas
6. **Testes**: Automatizados (PHPUnit)

---

## 📞 Problemas Comuns

### "Erro 404 em produção"
- Verificar se `.htaccess` existe em `/public`
- Verificar se `rewrite_mod` está ativado no Apache
- Verificar `try_files` no Nginx

### "Erro ao fazer upload de imagem"
- Verificar permissões da pasta `storage` (chmod 775)
- Verificar espaço em disco
- Verificar configuração de `max_upload_size` no PHP

### "Página em branco com erro"
- Verificar `storage/logs/laravel.log`
- Executar `php artisan config:cache`
- Verificar if arquivo `.env` existe

### "Database locked (SQLite)"
- Usar MySQL em produção em vez de SQLite
- SQLite é bom apenas para desenvolvimento

---

## 📚 Documentação Criada Para Você

| Arquivo | Para Quê |
|---------|----------|
| `DEPLOYMENT-GUIDE.md` | Guia completo de publicação |
| `QUICK-REFERENCE.md` | Referência rápida |
| `THEME-SYSTEM-GUIDE.md` | Guia do sistema Light/Dark |
| `PROJECT-ARCHITECTURE.md` | Arquitetura técnica (você está aqui) |

---

## 🎓 Próximas Ações Recomendadas

### Imediato (Hoje)
- [ ] Ler `DEPLOYMENT-GUIDE.md`
- [ ] Escolher onde publicar (Hosting/VPS)
- [ ] Criar conta e domínio

### Curto Prazo (Esta Semana)
- [ ] Publicar em produção
- [ ] Testar sistema completo
- [ ] Criar admin user
- [ ] Fazer backup

### Médio Prazo (Este Mês)
- [ ] Customizar cores/branding
- [ ] Adicionar seus produtos
- [ ] Convidar usuários
- [ ] Monitorar logs

---

## 👨‍💻 Suporte Técnico

Se tiver dúvidas:

1. **Verificar documentação** criada
2. **Procurar em**: 
   - Laravel Docs: https://laravel.com/docs
   - Tailwind Docs: https://tailwindcss.com
3. **Stack Overflow**: Procurar pelo erro exato
4. **GitHub Issues**: Se bug confirmado

---

**Parabéns! Seu projeto está pronto para publicação! 🚀**

Siga o guia `DEPLOYMENT-GUIDE.md` e estará online em poucas horas.

*Versão: 1.0 com Light/Dark Mode*
*Data: Junho 2026*
