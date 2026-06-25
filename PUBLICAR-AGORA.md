# 🚀 PARA PUBLICAR - Passo a Passo Simplificado

## O Que Você Tem

Um **Admin Panel** (painel administrativo) para gerenciar uma loja:
- ✅ Criar/editar/deletar produtos
- ✅ Gerenciar categorias
- ✅ Upload de imagens
- ✅ Sistema de tema claro/escuro
- ✅ Autenticação segura

---

## O Que Você Precisa Para Publicar

### 1. Um Domínio (ex: seu-site.com.br)
**Onde comprar**: GoDaddy, Namecheap, Registro.br, etc.
**Custo**: R$15-40/ano

### 2. Um Hosting (servidor para rodar sua app)
**Opções**:
- **Hosting Compartilhado** (cPanel) - R$10-20/mês - MAIS FÁCIL
- **VPS** (Virtual Private Server) - R$30-100/mês - MAIS CONTROLE
- **Cloud** (AWS, Google Cloud) - R$50+/mês - MAIS CARO

**Recomendação**: HostGator, Bluehost, ou DigitalOcean

### 3. Certificado SSL (HTTPS)
**Custo**: GRÁTIS (Let's Encrypt)
**Incluído em**: Praticamente todos os hostings

---

## 🎯 5 Passos Para Publicar

### Passo 1: Contratar Hosting
**Tempo**: 10 minutos
1. Ir em HostGator.com ou similar
2. Escolher plano "Hosting Compartilhado"
3. Preencher dados pessoais
4. Configurar domínio

### Passo 2: Acessar o Painel de Controle
**Tempo**: 5 minutos
1. Receber email com acesso cPanel
2. Entrar em: `seu-dominio.com/cpanel`
3. Login com dados recebidos

### Passo 3: Fazer Upload do Projeto
**Tempo**: 20 minutos
1. Abrir **File Manager** ou **FTP** no cPanel
2. Navegar até pasta `public_html/`
3. Enviar TODOS os arquivos do projeto (exceto `node_modules/`)

### Passo 4: Configurar Banco de Dados
**Tempo**: 10 minutos
1. Em cPanel, ir em **MySQL Databases**
2. Criar banco novo (ex: `lasercraft`)
3. Criar usuário novo (ex: `lasercraft_user`)
4. Dar permissão total

### Passo 5: Configurar Arquivo .env
**Tempo**: 5 minutos

Editar arquivo `.env` na raiz:

```env
APP_NAME=LaserCraft
APP_ENV=production
APP_KEY=base64:xxxxx (copiar a chave gerada)
APP_DEBUG=false
APP_URL=https://seu-dominio.com.br

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=lasercraft (o nome que criou)
DB_USERNAME=lasercraft_user (o usuário que criou)
DB_PASSWORD=sua_senha_bd

MAIL_MAILER=smtp
MAIL_HOST=seu-dominio.com.br
MAIL_PORT=587
```

---

## ⚙️ Comandos a Executar (via Terminal/SSH)

Se o hosting tiver SSH (terminal remoto):

```bash
# 1. Entrar na pasta
cd public_html

# 2. Instalar dependências
composer install --no-dev --optimize-autoloader
npm install --no-save
npm run build

# 3. Gerar chave de app
php artisan key:generate

# 4. Criar tabelas
php artisan migrate --force

# 5. Limpar caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Criar admin (opcional)
php artisan tinker
# Colar:
User::create(['name' => 'Admin', 'email' => 'admin@seu-dominio.com.br', 'password' => bcrypt('senha123'), 'is_admin' => true])
# Apertar: Ctrl+D para sair
```

---

## ✅ Checklist Final

- [ ] Domínio comprado
- [ ] Hosting contratado
- [ ] Código enviado
- [ ] Banco de dados criado
- [ ] .env configurado corretamente
- [ ] Migrations executadas (`php artisan migrate`)
- [ ] Admin user criado
- [ ] Acesso https://seu-dominio.com.br funcionando
- [ ] Login funcionando
- [ ] Tema claro/escuro funcionando
- [ ] Criar um produto de teste

---

## 🔧 Se Algo Dar Errado

### Erro: "Arquivo .env não encontrado"
```bash
# Criar .env copiando .env.example
cp .env.example .env
# Editar e colocar dados reais
nano .env
```

### Erro: "Database connection refused"
- Verificar credenciais no .env
- Verificar se banco foi criado
- Verificar host (geralmente localhost)

### Erro: "Permission denied"
```bash
# Dar permissão para storage
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data .
```

### Erro: "Class not found" ou "No application encryption key"
```bash
composer install
php artisan key:generate
php artisan cache:clear
```

### Erro: "No such file or directory: database.sqlite"
```bash
# Se usar SQLite (não recomendado em produção)
touch database/database.sqlite
php artisan migrate --force
```

### Página em branco com erro 500
1. Ver arquivo `/storage/logs/laravel.log`
2. Procurar a mensagem de erro
3. Se for "No application encryption key", rodar: `php artisan key:generate`

---

## 🎯 Próximo Acesso (Após Publicar)

**URL**: `https://seu-dominio.com.br`
**Acesso Admin**: `https://seu-dominio.com.br/admin`
**Login**: seu-email@seu-dominio.com.br / senha (a que criou)

---

## 📚 Se Tiver Dúvidas, Leia

1. **DOCUMENTATION-INDEX.md** - Índice de tudo
2. **DEPLOYMENT-GUIDE.md** - Guia detalhado
3. **PROJECT-DOCUMENTATION.md** - Explicação geral
4. **QUICK-REFERENCE.md** - Referência rápida

---

## 💡 Dicas Importantes

✅ **Faça backup regularmente**
```bash
# Backup do banco + arquivos
tar -czf backup.tar.gz /var/www/lasercraft
```

✅ **Monitore os logs**
```bash
# Ver erros em tempo real
tail -f storage/logs/laravel.log
```

✅ **Use HTTPS sempre**
- Let's Encrypt (grátis)
- Auto-renova a cada 90 dias

✅ **Senhas fortes**
- Admin: 12+ caracteres com números/símbolos
- Database: Aleatória

✅ **Segurança**
- APP_DEBUG=false em produção
- .env fora do Git
- Backups automáticos

---

## 🎉 Você Consegue!

Seguindo estes passos, seu site estará online em **2-3 horas**.

Se ficar preso em algum passo, procure a mensagem de erro no Google ou leia a documentação correspondente.

**Sucesso! 🚀**

---

*Versão: 1.0*
*Criado: Junho 2026*
*Status: Pronto para Produção ✅*
