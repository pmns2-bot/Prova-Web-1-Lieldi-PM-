# Avaliação Prática Web I — 2026.1

## Enunciado da avaliação

O enunciado com as missões está em:

[docs/enunciado-avaliacao.md](docs/enunciado-avaliacao.md)

A rubrica de correção está em:

[docs/rubrica-correcao.md](docs/rubrica-correcao.md)

---

## Instalação e execução no Windows usando Git Bash

Estas instruções consideram que o aluno está usando Windows com Git Bash, PHP, Composer e MySQL disponíveis pela linha de comando.

### 1. Clonar o projeto

```bash
git clone https://github.com/AlexandreSGV/avaliacao-pratica-web1-2026-1.git
cd avaliacao-pratica-web1-2026-1
```

### 2. Instalar as dependências

```bash
composer install
```

Esse comando cria a pasta `vendor/`, usada pelo Dompdf.

### 3. Importar o banco de dados

Na raiz do projeto, execute:

```bash
mysql --default-character-set=utf8mb4 -u root -p < banco/banco.sql
```

Depois informe a senha do MySQL quando ela for solicitada.

O script recria o banco `petvet_web1` e insere os dados iniciais.

### 4. Ajustar a conexão com o banco

Abra o arquivo:

```text
php/db.php
```

Confira os dados de conexão:

```php
$host = 'localhost';
$db = 'petvet_web1';
$user = 'root';
$pass = '';
```

Se o MySQL da sua máquina usa senha, preencha a variável `$pass` com a senha correta.

### 5. Testar o banco

Opcionalmente, entre no MySQL:

```bash
mysql --default-character-set=utf8mb4 -u root -p
```

E execute:

```sql
USE petvet_web1;
SHOW TABLES;
SELECT * FROM usuarios;
exit;
```

### 6. Rodar o sistema

Na raiz do projeto, execute:

```bash
php -S localhost:8000
```

Depois acesse:

```text
http://localhost:8000
```

### 7. Usuário inicial

```text
Usuário: admin
Senha: 123456
```

Observação: o funcionamento do login faz parte das missões da avaliação.
