# Setup do Admin Panel - LaserCraft

## ✅ Arquivos Criados para Facilitar o Setup:

1. **public/setup-admin.php**
   - Acesse via navegador: http://localhost/setup-admin.php
   - Este arquivo criará toda a estrutura automaticamente
   - Execute APENAS UMA VEZ

2. **auto-setup.php**
   - Script alternativo que pode ser executado via CLI
   - Execute com: `php auto-setup.php`

3. **RUN-SETUP.bat** ou **SETUP-ADMIN.bat**
   - Scripts batch para Windows
   - Execute clicando duas vezes no arquivo

## 🚀 Como Usar:

### Opção 1: Via Navegador (RECOMENDADO)
```
1. Abra seu navegador
2. Acesse: http://localhost/setup-admin.php
3. Aguarde a conclusão
4. O setup criará todos os arquivos necessários
```

### Opção 2: Via CLI
```bash
cd C:\laragon\www\lasercraft
php auto-setup.php
```

### Opção 3: Via Batch Script (Windows)
```
1. Clique duas vezes em RUN-SETUP.bat
2. Aguarde a conclusão
```

## 📋 O que será criado:

### Estrutura de Diretórios:
- app/Http/Middleware/
- app/Policies/
- app/Http/Controllers/Admin/
- app/Http/Requests/
- resources/views/admin/layouts/
- resources/views/admin/categories/
- resources/views/admin/products/

### Arquivos Gerados:
- App\Http\Middleware\AdminMiddleware.php
- App\Policies\CategoryPolicy.php
- App\Policies\ProductPolicy.php
- App\Http\Controllers\Admin\AdminDashboardController.php
- App\Http\Controllers\Admin\CategoryController.php
- App\Http\Controllers\Admin\ProductController.php
- App\Http\Requests\StoreCategoryRequest.php
- App\Http\Requests\UpdateCategoryRequest.php
- App\Http\Requests\StoreProductRequest.php
- App\Http\Requests\UpdateProductRequest.php

### Database:
- Migration: add_is_admin_to_users_table (adicionará coluna is_admin)

## ⚠️ Importante:

Após executar o setup, você precisará:

1. **Configurar as rotas** em `routes/web.php`
2. **Implementar os controllers**
3. **Criar as views Blade**
4. **Registrar o middleware** em `app/Http/Kernel.php` (opcional, pois já existe)
5. **Testar o painel admin**

## 🔗 Próximos Passos:

Consulte o arquivo SETUP-INSTRUCTIONS.md para as instruções completas de configuração após o setup.
