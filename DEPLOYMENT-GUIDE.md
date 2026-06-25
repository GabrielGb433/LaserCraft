# 📦 Guia de Publicação (Deployment) - LaserCraft

## Visão Geral do Projeto

**LaserCraft** é um sistema de gerenciamento de produtos (Admin Panel) construído com **Laravel 13** e **Tailwind CSS**, com suporte completo a tema claro/escuro.

---

## 📋 Stack Tecnológico

### Backend
- **Framework**: Laravel 13.8+ (PHP 8.3+)
- **Banco de Dados**: SQLite (padrão) ou MySQL/PostgreSQL
- **Autenticação**: Laravel Breeze
- **ORM**: Eloquent

### Frontend
- **CSS Framework**: Tailwind CSS 3.1
- **JavaScript**: Alpine.js 3.4 + Axios
- **Build Tool**: Vite 8
- **Themes**: Light/Dark Mode com CSS Variables

### Dependências Principais
```json
{
  "php": "^8.3",
  "laravel/framework": "^13.8",
  "laravel/tinker": "^3.0",
  "tailwindcss": "^3.1.0",
  "alpinejs": "^3.4.2",
  "vite": "^8.0.0"
}
```

---

## 🗂️ Estrutura do Projeto

```
lasercraft/
├── app/
│   ├── Http/              # Controllers, Middleware, Requests
│   ├── Models/            # Eloquent Models (User, Product, Category, etc)
│   ├── Policies/          # Authorization Policies
│   └── Providers/         # Service Providers
├── database/
│   ├── migrations/        # Schema migrations (Users, Products, Categories, Images, etc)
│   ├── seeders/          # Data seeders (test data)
│   └── database.sqlite   # SQLite database file
├── resources/
│   ├── css/              # Stylesheet (app.css, theme.css)
│   ├── js/               # JavaScript (app.js, theme.js)
│   └── views/            # Blade templates
│       ├── auth/         # Authentication views (login, register)
│       ├── admin/        # Admin panel views
│       │   ├── dashboard.blade.php
│       │   ├── categories/
│       │   ├── products/
│       │   ├── layouts/
│       │   └── partials/
│       ├── components/   # Reusable components
│       └── layouts/      # Public layouts
├── routes/
│   ├── web.php          # Web routes
│   └── auth.php         # Authentication routes
├── config/
│   ├── database.php     # Database configuration
│   └── app.php          # App configuration
├── public/
│   ├── build/           # Compiled assets (CSS, JS)
│   └── index.php        # Entry point
├── storage/             # Logs, uploads, cache
├── tests/               # Unit and Feature tests
├── vendor/              # Composer dependencies
├── node_modules/        # NPM dependencies
├── .env                 # Environment variables
├── .env.example         # Example environment file
├── composer.json        # PHP dependencies
├── package.json         # Node dependencies
├── vite.config.js       # Vite configuration
└── tailwind.config.js   # Tailwind CSS configuration
```

---

## 🚀 Requisitos para Publicação

### Servidor Web
- **PHP**: 8.3 ou superior
- **Servidor Web**: Apache, Nginx, ou similar
- **Extensões PHP Necessárias**:
  - `bcmath`
  - `ctype`
  - `curl`
  - `dom`
  - `fileinfo`
  - `filter`
  - `hash`
  - `json`
  - `mbstring`
  - `openssl`
  - `pcre`
  - `pdo`
  - `pdo_sqlite` (ou `pdo_mysql` para MySQL)
  - `tokenizer`
  - `xml`
  - `zip`

### Banco de Dados
- **SQLite** (recomendado para começar) - Nenhuma configuração necessária
- **MySQL 5.7+** ou **PostgreSQL 12+** - Requer configuração

### Sistema Operacional
- Linux (recomendado)
- Windows Server (com suporte)
- macOS

### Espaço em Disco
- Mínimo: 500MB (incluindo dependências)
- Recomendado: 1GB+

---

## 📝 Variáveis de Ambiente (.env)

### Configuração Obrigatória

```env
# APP
APP_NAME=LaserCraft
APP_ENV=production              # 'local' para dev, 'production' para prod
APP_KEY=base64:xxxxx            # Gerar com: php artisan key:generate
APP_DEBUG=false                 # NUNCA deixar 'true' em produção
APP_URL=https://seudominio.com  # URL real do seu site

# DATABASE (escolha uma)
# === SQLite ===
DB_CONNECTION=sqlite

# === MySQL ===
# DB_CONNECTION=mysql
# DB_HOST=localhost
# DB_PORT=3306
# DB_DATABASE=lasercraft
# DB_USERNAME=root
# DB_PASSWORD=senha

# SESSION
SESSION_DRIVER=database
SESSION_LIFETIME=120

# MAIL (para envios de email)
MAIL_MAILER=smtp
MAIL_HOST=seu-smtp-server.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@example.com
MAIL_PASSWORD=sua-senha
MAIL_FROM_ADDRESS=noreply@seudominio.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 🔧 Passo a Passo de Deployment

### 1. Preparar o Servidor

```bash
# SSH no servidor
ssh usuario@seu-dominio.com

# Atualizar sistema
apt update && apt upgrade -y

# Instalar PHP 8.3
apt install -y php8.3 php8.3-{cli,fpm,curl,mbstring,mysql,xml,zip,bcmath,pdo,sqlite3}

# Instalar Composer
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Instalar Node.js (para build front-end)
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
apt install -y nodejs
```

### 2. Fazer Upload do Projeto

```bash
# Opção A: Clonar do Git
cd /var/www
git clone https://github.com/seu-usuario/lasercraft.git
cd lasercraft

# Opção B: Enviar via SFTP/FTP
# Use FileZilla ou WinSCP para enviar os arquivos
```

### 3. Instalar Dependências

```bash
# Instalar dependências PHP
composer install --no-dev --optimize-autoloader

# Instalar dependências Node
npm install

# Build dos assets (CSS/JS)
npm run build
```

### 4. Configurar Variáveis de Ambiente

```bash
# Copiar arquivo de exemplo
cp .env.example .env

# Editar .env com suas configurações
nano .env  # ou use seu editor favorito

# Gerar APP_KEY
php artisan key:generate
```

### 5. Configurar Banco de Dados

```bash
# Se usar SQLite, garantir que existe:
touch database/database.sqlite

# Executar migrations
php artisan migrate --force

# (Opcional) Seedar dados de teste
php artisan db:seed
```

### 6. Configurar Permissões

```bash
# Mudar dono dos arquivos
sudo chown -R www-data:www-data /var/www/lasercraft

# Definir permissões
sudo chmod -R 755 /var/www/lasercraft
sudo chmod -R 775 /var/www/lasercraft/storage /var/www/lasercraft/bootstrap/cache

# Garantir que a pasta database.sqlite é gravável
sudo chmod 666 /var/www/lasercraft/database/database.sqlite
```

### 7. Configurar Web Server (Nginx)

```nginx
# /etc/nginx/sites-available/lasercraft
server {
    listen 80;
    server_name seudominio.com www.seudominio.com;
    root /var/www/lasercraft/public;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
# Ativar configuração Nginx
sudo ln -s /etc/nginx/sites-available/lasercraft /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 8. Configurar SSL (Certificado HTTPS)

```bash
# Instalar Certbot
apt install -y certbot python3-certbot-nginx

# Gerar certificado grátis (Let's Encrypt)
certbot certonly --nginx -d seudominio.com -d www.seudominio.com

# Auto-renovar
systemctl enable certbot.timer
```

### 9. Otimizar Performance

```bash
# Cache de configuração
php artisan config:cache

# Cache de rotas
php artisan route:cache

# Cache de views
php artisan view:cache

# Otimizar autoloader
composer install --optimize-autoloader --no-dev
```

### 10. Configurar Supervisor (Queue Jobs - Opcional)

Se usar filas (queue):

```bash
# Instalar Supervisor
apt install -y supervisor

# Criar arquivo de configuração
nano /etc/supervisor/conf.d/lasercraft-worker.conf
```

```ini
[program:lasercraft-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/lasercraft/artisan queue:work database --sleep=3 --tries=3
autostart=true
autorestart=true
stderr_logfile=/var/log/lasercraft-worker.err.log
stdout_logfile=/var/log/lasercraft-worker.out.log
numprocs=4
user=www-data
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start lasercraft-worker:*
```

---

## 🔐 Segurança em Produção

### Verificação de Segurança

```bash
# Garantir APP_DEBUG=false
grep "APP_DEBUG=true" .env  # Não deve retornar nada

# Remover arquivos desnecessários
rm -rf .git .gitignore .env.example README.md
rm -rf node_modules  # Se não for necessário em runtime
rm -rf tests storage/logs/*  # Opcional
```

### Backups

```bash
# Backup do banco de dados SQLite
cp database/database.sqlite database/database.backup.sqlite
tar -czf lasercraft-backup.tar.gz /var/www/lasercraft

# Fazer backup automático (cron)
# Adicionar ao crontab (crontab -e):
0 2 * * * tar -czf /backups/lasercraft-$(date +\%Y\%m\%d).tar.gz /var/www/lasercraft
```

### Monitoramento

```bash
# Ver logs
tail -f storage/logs/laravel.log

# Ver erros
php artisan tail

# Verificar espaço em disco
df -h
```

---

## 📊 Modelos de Dados

### Tabelas Criadas

| Tabela | Descrição |
|--------|-----------|
| `users` | Usuários do sistema (admin) |
| `categories` | Categorias de produtos |
| `products` | Produtos (com campos: nome, slug, descrição, preço, specs, seo, etc) |
| `product_images` | Imagens dos produtos |
| `settings` | Configurações do sistema |
| `sessions` | Sessões de usuários |
| `cache` | Cache de dados |
| `jobs` | Fila de trabalhos (jobs) |

---

## 🌐 Ficar Online (Make Site Live)

### Passos Finais

1. **Comprar Domínio**
   - GoDaddy, Namecheap, Registro.br, etc

2. **Contratar Hosting**
   - Recomendado: DigitalOcean, Linode, AWS ou painel cPanel

3. **Apontar DNS**
   - Ir em seu registrador e apontar NS para o servidor

4. **Certificado SSL**
   - Usar Let's Encrypt (grátis) via Certbot

5. **Teste Final**
   - Acessar `https://seudominio.com`
   - Fazer login com admin
   - Testar criar produto, categoria, etc

---

## 🐛 Troubleshooting

### Erro: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Erro: "Permission denied" em storage/
```bash
chmod -R 775 storage bootstrap/cache
```

### Erro: "404 Not Found"
```bash
# Verificar se rewrite_mod está ativo (Apache)
a2enmod rewrite
systemctl restart apache2

# Ou verificar try_files no Nginx
```

### Erro: "Database file not found"
```bash
touch database/database.sqlite
php artisan migrate --force
```

### Erro: "Compiled assets missing"
```bash
npm install
npm run build
```

---

## 📚 Documentação Adicional

- **Laravel Docs**: https://laravel.com/docs
- **Tailwind CSS**: https://tailwindcss.com/docs
- **Alpine.js**: https://alpinejs.dev/docs
- **Vite**: https://vitejs.dev/guide/

---

## ✅ Checklist de Publicação

- [ ] Servidor preparado (PHP 8.3+, Node.js)
- [ ] Código enviado via Git ou FTP
- [ ] Dependências instaladas (`composer install`, `npm install`)
- [ ] Assets compilados (`npm run build`)
- [ ] `.env` configurado com dados reais
- [ ] `APP_KEY` gerado
- [ ] Banco de dados migrado (`php artisan migrate`)
- [ ] Permissões configuradas (775 para storage)
- [ ] Web server configurado (Nginx/Apache)
- [ ] SSL/HTTPS configurado (Let's Encrypt)
- [ ] Logs apontam para diretório correto
- [ ] Backups automatizados
- [ ] Monitoramento ativo
- [ ] Admin user criado
- [ ] Teste de login funcionando
- [ ] Tema claro/escuro funcionando

---

**Última atualização**: Junho 2026
**Versão**: 1.0 com Light/Dark Mode
