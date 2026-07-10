# Avaliação Prática Web I — 2026.1

## Enunciado da avaliação

O enunciado com as missões está disponível em:

- [Enunciado da avaliação](docs/enunciado-avaliacao.md)

Documentos complementares:

- [Instruções de submissão](docs/instrucoes-submissao.md)
- [Pontuação e critério de correção](docs/rubrica-correcao.md)

---

## Instalação e execução no Windows usando Git Bash

Estas instruções consideram que você está usando uma máquina Windows com terminal Bash, PHP, Composer e MySQL disponíveis pela linha de comando.

### 1. Clonar o projeto

Abra o terminal na pasta onde deseja salvar o projeto e execute:

```bash
git clone https://github.com/AlexandreSGV/avaliacao-pratica-web1-2026-1.git
cd avaliacao-pratica-web1-2026-1
```

### 2. Instalar as dependências

Na raiz do projeto, execute:

```bash
composer install
```

Esse comando cria a pasta `vendor/`, usada pelo Dompdf.

### 3. Importar o banco de dados

Ainda na raiz do projeto, execute:

```bash
mysql --default-character-set=utf8mb4 -u root -p < banco/banco.sql
```

Depois, digite a senha do MySQL quando ela for solicitada.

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
$pass = 'root';
```

### 5. Rodar o sistema

Na raiz do projeto, execute:

```bash
php -S localhost:8000
```

Depois acesse no navegador:

```text
http://localhost:8000
```

### 6. Usuário inicial

```text
Usuário: admin
Senha: 123456
```

Observação: o funcionamento do login faz parte das missões da avaliação.

---

## Submissão

Após realizar as correções e implementar o relatório em PDF, siga as instruções do documento:

- [Instruções de submissão](docs/instrucoes-submissao.md)
