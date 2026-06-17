# Publicar no GitHub

Execute estes comandos após instalar o [Git](https://git-scm.com/download/win) e criar um repositório vazio no GitHub.

```powershell
cd c:\Users\guipe\Downloads\passaporte-io

git init
git add .
git commit -m "feat: implementa MVP Passaporte.io com autenticacao e ACL"
git branch -M main
git remote add origin https://github.com/SEU_USUARIO/passaporte-io.git
git push -u origin main
```

## Commits semânticos sugeridos (histórico incremental)

Se preferir simular a evolução do projeto em etapas:

```powershell
git init
git add database/migrations app/Models database/seeders
git commit -m "feat: adiciona migrations, models e seeders do banco"

git add app/Http/Middleware app/Policies bootstrap/app.php
git commit -m "feat: implementa middleware de ACL e EventPolicy"

git add app/Http/Controllers app/Http/Requests routes/web.php
git commit -m "feat: implementa controllers e rotas da aplicacao"

git add resources/views resources/css
git commit -m "feat: adiciona interface com DaisyUI e flash messages"

git add README.md .env.example package.json composer.json
git commit -m "docs: adiciona README com instrucoes de instalacao"

git branch -M main
git remote add origin https://github.com/SEU_USUARIO/passaporte-io.git
git push -u origin main
```

Substitua `SEU_USUARIO` pelo seu username do GitHub.
