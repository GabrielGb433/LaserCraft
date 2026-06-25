# ⚡ Quick Reference - LaserCraft

## Tecnologias Principais

```
Backend: Laravel 13 (PHP 8.3+)
Frontend: Tailwind CSS + Alpine.js
Build: Vite
DB: SQLite / MySQL / PostgreSQL
Theme: Light/Dark Mode com CSS Variables
```

## Arquivo: Resumo Rápido

### O que cada pasta faz:

| Pasta | O Quê |
|-------|-------|
| `app/Http` | Controllers, routes handlers |
| `app/Models` | Database models (Product, Category, User) |
| `resources/views` | HTML templates (Blade) |
| `resources/css` | Stylesheets (theme.css + Tailwind) |
| `resources/js` | JavaScript (theme manager, axios) |
| `database/migrations` | Database schema |
| `public/build` | Compiled CSS/JS (saída do Vite) |
| `storage` | Logs, uploads, cache |
| `routes` | URL routing |

---

## Primeiro Acesso (Local)

```bash
# 1. Setup inicial
composer install
npm install
php artisan migrate
php artisan key:generate

# 2. Iniciar servidor
php artisan serve

# 3. Iniciar build front-end (outra aba)
npm run dev

# 4. Acessar
http://localhost:8000
```

---

## Publicação (Production)

### Mínimo necessário no servidor:

```bash
# 1. SSH no servidor
ssh usuario@seu-dominio.com

# 2. Instalar dependências
composer install --no-dev
npm install --no-save
npm run build

# 3. Configurar .env
cp .env.example .env
# Editar .env com valores reais

# 4. Gerar chave
php artisan key:generate

# 5. Migrate banco
php artisan migrate --force

# 6. Permissões
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data .
```

---

## Modelos de Dados

### Estrutura do Banco:

```
Users (Admins)
├── id, name, email, password, is_admin, created_at, updated_at

Categories (Categorias)
├── id, name, slug, description, created_at, updated_at

Products (Produtos)
├── id, name, slug, category_id
├── price, description, short_description
├── material, height, width, thickness, production_days
├── active, is_featured, is_best_seller
├── seo_title, seo_description, seo_keywords
├── created_at, updated_at

Product_Images (Imagens)
├── id, product_id, image_url, is_primary, alt_text
```

---

## Routes Principais

```
GET  /                          Home pública
GET  /admin                     Dashboard admin
GET  /admin/products            Lista de produtos
POST /admin/products            Criar produto
GET  /admin/products/{id}/edit  Editar produto
POST /admin/products/{id}       Salvar edição
DELETE /admin/products/{id}    Deletar produto

GET  /admin/categories          Lista categorias
POST /admin/categories          Criar categoria
GET  /admin/categories/{id}/edit Editar categoria
```

---

## Sistema de Tema (Light/Dark)

### Como funciona:

1. **JavaScript** (`resources/js/theme.js`)
   - Lê preferência salva em localStorage
   - Detecta sistema preference (OS)
   - Adiciona classe `light` ou `dark` ao `<html>`

2. **CSS Variables** (`resources/css/theme.css`)
   ```css
   /* Dark Mode (padrão) */
   :root {
     --color-bg-primary: #0f172a;
     --color-text-primary: #ffffff;
   }
   
   /* Light Mode */
   html.light {
     --color-bg-primary: #f8fafc;
     --color-text-primary: #0f172a;
   }
   ```

3. **Toggle Button** (`resources/views/components/theme-toggle.blade.php`)
   - Botão no header que chama `window.themeManager.toggle()`
   - Sincroniza entre abas automaticamente
   - Salva preferência no localStorage

---

## Segurança Checklist

```
☐ APP_DEBUG = false em produção
☐ APP_KEY gerada e segura
☐ .env fora do repositório Git
☐ Permissões de arquivo: storage (775)
☐ HTTPS/SSL ativado
☐ CORS configurado se necessário
☐ Rate limiting em rotas públicas
☐ Backups regularmente agendados
☐ Logs monitorados
☐ Senhas admin fortes
```

---

## Performance

```bash
# Cache de configuração
php artisan config:cache

# Cache de rotas
php artisan route:cache

# Cache de views
php artisan view:cache

# Otimizar autoloader
composer install --optimize-autoloader
```

---

## Arquivos Importantes

| Arquivo | Para Quê |
|---------|----------|
| `.env` | Configurações (DB, APP_KEY, etc) |
| `app.php` | Config da aplicação |
| `database.php` | Config do banco |
| `tailwind.config.js` | Customizar cores Tailwind |
| `vite.config.js` | Build config (Vite) |
| `composer.json` | Dependências PHP |
| `package.json` | Dependências Node |

---

## Comandos Úteis

```bash
# Artisan commands
php artisan serve                  # Inicia servidor
php artisan migrate               # Executa migrations
php artisan db:seed              # Seedar dados
php artisan tinker               # Console interativo

# NPM commands
npm run dev                        # Watch mode (dev)
npm run build                      # Build production

# Composer
composer install                  # Instalar dependências
composer update                   # Atualizar versões
composer install --no-dev         # Sem dev dependencies
composer dump-autoload --optimize # Otimizar autoloader
```

---

## URLs Após Publicação

```
Site: https://seu-dominio.com
Admin: https://seu-dominio.com/admin
Login: https://seu-dominio.com/login
```

---

## Suporte e Debugging

```bash
# Ver últimos logs
tail -f storage/logs/laravel.log

# Ver erros em tempo real
php artisan tail

# Limpar cache
php artisan cache:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear
```

---

**Início rápido**: 5 minutos
**Setup completo**: 30 minutos
**Publicação**: 1-2 horas (incluindo DNS + SSL)
