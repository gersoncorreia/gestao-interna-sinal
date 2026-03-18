# Guia de Deploy - HostGator (Subdomínio)

Siga estes passos para colocar o sistema **SINAL** no ar no subdomínio `gestao-interna.sinal.com.br`.

## 1. Preparação Local (Obrigatório)
Antes de subir os arquivos, certifique-se de que os assets compilados estão atualizados:
```powershell
cmd /c "npm run build"
```
*Isso gera o diretório `public/build`, que é essencial para o visual do sistema.*

## 2. Upload de Arquivos
Suba todos os arquivos do projeto para a pasta do subdomínio no HostGator (utilize FTP ou o Gerenciador de Arquivos do cPanel).
- **NÃO suba**: `node_modules/`, `.git/`, `tests/`, `phpunit.xml`.
- **Certifique-se de subir**: a pasta `vendor/` (se não for rodar composer install no servidor).

## 3. Banco de Dados (cPanel)
1. Vá em **Bancos de Dados MySQL®**.
2. Crie um novo banco (ex: `sinal_gestao`).
3. Crie um novo usuário e defina uma senha forte.
4. Adicione o usuário ao banco com **Todos os Privilégios**.
5. No arquivo `.env` no servidor, atualize:
   - `DB_DATABASE=nome_do_seu_banco`
   - `DB_USERNAME=nome_do_seu_usuario`
   - `DB_PASSWORD=sua_senha_forte`

## 4. Permissões de Pasta
Para que o Laravel funcione, o servidor precisa escrever nas pastas de cache e logs:
- `storage/` -> Permissão **775** (ou 777 se necessário)
- `bootstrap/cache/` -> Permissão **775**

## 5. Link de Armazenamento (Imagens e Uploads)
Como o HostGator não permite SSH em todos os planos, o comando `php artisan storage:link` pode ser difícil de rodar.
**Alternativa**: No cPanel, use o Terminal ou crie uma rota temporária no Laravel no arquivo `routes/web.php` para rodar o comando via navegador:
```php
Route::get('/link-storage', function () {
    Artisan::call('storage:link');
    return 'Link created';
});
```

---
> [!IMPORTANT]
> **Versão do PHP**: Certifique-se de que o subdomínio está configurado para usar o **PHP 8.2 ou 8.3** no MultiPHP Manager do cPanel.
