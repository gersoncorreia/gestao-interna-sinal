# Guia de Deploy em Produção — SINAL Gestão Interna (HostGator / cPanel)

Siga este roteiro para colocar o sistema **SINAL** no ar em produção (ex.: `gestao-interna.sinalac.com.br` ou domínio principal) já com **Landing Page + imagens oficiais + assets compilados + dados de demonstração + backup automático**.

> [!IMPORTANT]
> **Versão do PHP**: Certifique-se de configurar **PHP 8.2 ou 8.3** no *MultiPHP Manager* do cPanel (com as extensões `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zlib` ativas).

---

## 1. Clonar / Atualizar do GitHub no Servidor

No Terminal SSH do cPanel (ou via *Git™ Version Control* do cPanel), navegue até a pasta do projeto e baixe a versão mais recente:

```bash
git clone https://github.com/gersoncorreia/gestao-interna-sinal.git .
# Ou, se já existir o repositório:
git pull origin main
```

*Os assets compilados (`public/build/`) e todas as imagens oficiais (`public/images/landing/` e `public/images/logo-sinal.png`) já estão versionados no GitHub — não é necessário rodar `npm run build` no servidor.*

---

## 2. Instalar Dependências PHP

```bash
composer install --no-dev --optimize-autoloader
```

---

## 3. Configurar Banco de Dados e `.env` de Produção

1. No cPanel -> **Bancos de Dados MySQL®**:
   - Crie o banco (ex.: `sinal_gestao`), crie o usuário com senha forte e vincule com **Todos os Privilégios**.
2. Copie o arquivo de exemplo e edite o `.env`:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Configure obrigatoriamente no `.env`:
   ```env
   APP_NAME="SINAL Gestão Interna"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://SEU-DOMINIO-AQUI.com.br

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nome_do_seu_banco
   DB_USERNAME=nome_do_seu_usuario
   DB_PASSWORD=sua_senha_forte

   SESSION_DRIVER=database
   SESSION_SECURE_COOKIE=true
   SESSION_HTTP_ONLY=true
   SESSION_SAME_SITE=lax
   ```

---

## 4. Rodar Migrations, Seeds (Dados Demo + Usuários SINAL) e Storage Link

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan optimize
```

> [!TIP]
> Se o plano não tiver SSH para `storage:link`, crie o symlink pelo Terminal do cPanel (`ln -s /home/SEU_USUARIO/projeto/storage/app/public /home/SEU_USUARIO/projeto/public/storage`).

---

## 5. Usuários Oficiais Criados Automaticamente pela Seed

Todos os perfis oficiais abaixo são criados prontos para apresentação ao cliente com a senha **`Sinal#2025#`**:

| E-mail | Perfil / Papel | Acesso |
|---|---|---|
| `administracao@sinalac.com.br` | Proprietário / Diretoria | Acesso total (Equipe, Permissões, Site/CMS, Financeiro, Relatórios, Comercial, Fábrica) |
| `gerencia@sinalac.com.br` | Gerência | Operações, filas, qualidade, expedição e todos os relatórios (inclusive financeiros) |
| `vendas@sinalac.com.br` | Comercial / Vendas | CRM, Clientes, Catálogo, Orçamentos, Pedidos, Obras e Relatórios Comerciais |
| `artes@sinalac.com.br` | Design / Artes | Estação `/minhas-artes`, Folha de Figuras, Mockups e OS Técnicas (sem valores — Seção 110) |

---

## 6. Permissões de Pastas

Garanta permissão de escrita nas pastas de cache, logs e backups:

```bash
chmod -R 775 storage bootstrap/cache
```

---

## 7. Ativar Backup Automático do Banco de Dados (Cron Job no cPanel)

O sistema já possui o comando `php artisan db:backup --keep=14` agendado diariamente às **02:30** em `routes/console.php` (gera `.sql.gz` em `storage/app/backups/` via PDO puro, sem depender de `mysqldump`, e mantém automaticamente os últimos 14 dias).

Para ativá-lo no cPanel -> **Trabalhos Cron (Cron Jobs)**:
- Frequência: **Uma vez por minuto (`* * * * *`)**
- Comando:
  ```bash
  cd /home/SEU_USUARIO/caminho-do-projeto && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
  ```
- Para rodar um backup manual imediato a qualquer momento:
  ```bash
  php artisan db:backup --keep=14
  ```

---

## 8. Checklist Final de Segurança em Produção

1. Confirme `APP_ENV=production`, `APP_DEBUG=false` e `SESSION_SECURE_COOKIE=true` (com SSL/HTTPS ativo no domínio).
2. Confirme que o arquivo `public/hot` **NÃO existe** no servidor.
3. Confirme que o DocumentRoot do subdomínio/domínio aponta para a pasta **`/public`** (nunca para a raiz do projeto).
4. Após a apresentação ao cliente, recomenda-se suspender ou remover as contas `@demo.sinal.local` em **Administração -> Equipe & Permissões** e trocar a senha padrão das contas oficiais.
5. O middleware global `SecurityHeadersMiddleware` ativa automaticamente `HSTS`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy` e `Content-Security-Policy` sobre HTTPS.

---

## 9. Fluxo Oficial de Branches (`stage` -> `main` -> Produção)

Para proteger o sistema em produção (`https://sinalac.com.br`) enquanto novas melhorias e ajustes são desenvolvidos:

| Branch | Ambiente | Finalidade |
|---|---|---|
| `stage` | Desenvolvimento / Homologação | Branch padrão de trabalho diário. Todas as novas features, ajustes de layout e testes acontecem aqui primeiro. |
| `main` | **Produção (`sinalac.com.br`)** | Recebe apenas código já testado e aprovado vindo da `stage`. É a única branch puxada pelo servidor de produção (`/home1/fran0352/sinal-app`). |

### Rotina de Publicação (Stage -> Produção)
1. **Desenvolver e testar na `stage`:**
   ```bash
   git checkout stage
   # implementar, rodar npm run build e php artisan test
   git add . && git commit -m "feat: ..."
   git push origin stage
   ```
2. **Promover para Produção (`main`) somente após aprovação:**
   ```bash
   git checkout main
   git merge --no-ff stage -m "release: promove melhorias validadas de stage para producao"
   git push origin main
   git checkout stage
   ```
3. **Atualizar no servidor HostGator (SSH):**
   ```bash
   cd /home1/fran0352/sinal-app
   git pull origin main
   rm -rf /home1/fran0352/public_html/build
   cp -a /home1/fran0352/sinal-app/public/build /home1/fran0352/public_html/build
   /usr/local/bin/php artisan migrate --force
   /usr/local/bin/php artisan optimize:clear
   /usr/local/bin/php artisan optimize
   ```

