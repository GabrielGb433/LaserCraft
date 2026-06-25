# 📖 Índice de Documentação - LaserCraft

## 🎯 Comece Aqui

Se você **não sabe por onde começar**, leia nesta ordem:

1. **`PROJECT-DOCUMENTATION.md`** ← COMECE AQUI
   - O que é o projeto
   - Como funciona
   - Tecnologias usadas
   - Próximos passos

2. **`DEPLOYMENT-GUIDE.md`** ← Para PUBLICAR
   - Requisitos do servidor
   - Passo a passo completo
   - Segurança em produção
   - Troubleshooting

3. **`QUICK-REFERENCE.md`** ← Referência Rápida
   - Comandos essenciais
   - Arquivos importantes
   - URLs após publicação

4. **`THEME-SYSTEM-GUIDE.md`** ← Sistema de Tema
   - Como Light/Dark funciona
   - Teste e debug
   - Customizações

---

## 📋 Documentação por Necessidade

### "Preciso entender o projeto"
→ `PROJECT-DOCUMENTATION.md`

### "Quero publicar online"
→ `DEPLOYMENT-GUIDE.md`

### "Preciso de uma referência rápida"
→ `QUICK-REFERENCE.md`

### "Tema claro/escuro não funciona"
→ `THEME-SYSTEM-GUIDE.md`

### "Preciso rodar localmente"
→ `QUICK-REFERENCE.md` + `PROJECT-DOCUMENTATION.md`

### "Erro 404 em produção"
→ `DEPLOYMENT-GUIDE.md` → Seção "Troubleshooting"

### "Banco de dados locked"
→ `DEPLOYMENT-GUIDE.md` → Seção "SQLite vs MySQL"

### "Esqueci a senha do admin"
→ `QUICK-REFERENCE.md` → Comandos Úteis → `php artisan tinker`

---

## 🚀 Publicação em 3 Passos

### Passo 1: Escolher Hosting
- cPanel (fácil, barato)
- VPS (controle total)
- PaaS (rápido)

→ Ver: `DEPLOYMENT-GUIDE.md` → "Opções de Publicação"

### Passo 2: Fazer Upload
- Via FTP (cPanel)
- Via Git (VPS)
- Via CLI (PaaS)

→ Ver: `DEPLOYMENT-GUIDE.md` → "Passo a Passo"

### Passo 3: Configurar
- .env
- Database
- SSL
- Web server

→ Ver: `DEPLOYMENT-GUIDE.md` → Seções específicas

---

## 📁 Estrutura de Arquivos

```
lasercraft/
├── PROJECT-DOCUMENTATION.md    ← Você está aqui
├── DEPLOYMENT-GUIDE.md         ← Para publicar
├── QUICK-REFERENCE.md          ← Referência rápida
├── THEME-SYSTEM-GUIDE.md       ← Sistema de tema
├── .env                        ← Config (NÃO commitar)
├── .env.example                ← Exemplo de .env
├── composer.json               ← Dependências PHP
├── package.json                ← Dependências Node
├── tailwind.config.js          ← Config Tailwind
├── vite.config.js              ← Config Vite
├── app/                        ← Código (Controllers, Models)
├── resources/                  ← Views, CSS, JS
├── database/                   ← Migrations, Seeds
├── public/                     ← Arquivos públicos (CSS/JS compilados)
├── routes/                     ← Definição de rotas
├── config/                     ← Arquivos de configuração
├── storage/                    ← Logs, uploads, cache
└── vendor/                     ← Dependências (não editar)
```

---

## 🛠️ Tecnologias de Um Olhar

| Camada | Tecnologia | Para Quê |
|--------|-----------|----------|
| **Servidor** | PHP 8.3 | Processar requisições |
| **Framework** | Laravel 13 | Estrutura da app |
| **Banco** | SQLite/MySQL | Armazenar dados |
| **CSS** | Tailwind | Estilizar interface |
| **JS** | Alpine.js | Interatividade |
| **Build** | Vite | Compilar CSS/JS |
| **Package Manager (PHP)** | Composer | Gerenciar libs PHP |
| **Package Manager (Node)** | NPM | Gerenciar libs JS |

---

## ⚡ Comandos Mais Usados

```bash
# DESENVOLVIMENTO
php artisan serve              # Inicia servidor local
npm run dev                    # Modo watch (CSS/JS)
php artisan tinker            # Console interativo

# PUBLICAÇÃO
composer install --no-dev      # Instala dependências (prod)
npm run build                  # Compila assets (prod)
php artisan migrate --force    # Cria tabelas

# DEBUGGING
php artisan tail              # Ver logs em tempo real
php artisan cache:clear       # Limpar cache
php artisan view:clear        # Limpar cache de views
```

---

## 🔐 Security Checklist

- [ ] APP_DEBUG = false
- [ ] APP_KEY gerada
- [ ] .env não está no Git
- [ ] storage/ tem permissão 775
- [ ] SSL/HTTPS ativado
- [ ] Backups automáticos
- [ ] Logs monitorados

→ Ver: `DEPLOYMENT-GUIDE.md` → "Segurança em Produção"

---

## 🎯 Próximos Passos

**Hoje**:
1. Ler `PROJECT-DOCUMENTATION.md`
2. Entender o que o projeto faz
3. Explorar o código (app/, resources/)

**Esta Semana**:
1. Escolher hosting
2. Seguir `DEPLOYMENT-GUIDE.md`
3. Publicar em produção

**Próximas Semanas**:
1. Adicionar seus produtos
2. Customizar branding
3. Monitorar e manter

---

## 📞 Ainda com dúvidas?

### Verificar:
1. Se a documentação relevante cobre sua dúvida
2. Logs em `storage/logs/laravel.log`
3. Se há mensagem de erro (copiar e procurar no Google)

### Procurar em:
- Laravel Docs: https://laravel.com/docs
- Tailwind Docs: https://tailwindcss.com
- Stack Overflow: https://stackoverflow.com

### Se Bug Confirmado:
- Criar issue no GitHub
- Descrever erro com: versão PHP, versão Laravel, passos pra reproduzir

---

## 📈 Estat Rápidas do Projeto

- **Linhas de código**: ~2000+ (app + views)
- **Arquivos criados**: 40+
- **Dependências PHP**: 7
- **Dependências Node**: 6
- **Tabelas do banco**: 8
- **Páginas admin**: 6
- **Build time**: ~2 segundos

---

**Última atualização**: Junho 2026
**Versão**: 1.0 com Light/Dark Mode
**Status**: ✅ Pronto para Produção
