# Avaliação Prática — Desenvolvimento para Web I

**Disciplina:** Desenvolvimento para Web I  
**Curso:** Técnico em Informática para Internet  
**Semestre:** 2026.1  
**Professor:** Alexandre Vianna  
**Valor:** 10,0 pontos

## 1. Contexto da atividade

Você foi contratado como programador júnior para atuar na manutenção e evolução de um sistema Web simples chamado **Sistema PetVet**, utilizado por uma clínica veterinária.

O sistema já foi parcialmente desenvolvido por outro programador, mas algumas funcionalidades não estão funcionando corretamente. Sua tarefa será analisar o código existente, identificar os problemas e realizar as correções necessárias.

Além das correções, a clínica solicitou uma nova funcionalidade: a geração de um relatório em PDF com o resumo de uma consulta veterinária.

A atividade simula situações comuns no trabalho de desenvolvimento de software, como:

- entender código já existente;
- corrigir bugs;
- trabalhar com banco de dados relacional;
- manipular formulários;
- corrigir relacionamentos entre tabelas;
- utilizar sessão para controle de login;
- utilizar dependências instaladas com Composer;
- gerar relatório em PDF.

## 2. Sistema utilizado na avaliação

O sistema possui as seguintes entidades principais:

| Entidade | Descrição |
|---|---|
| `usuarios` | Usuários que acessam o sistema |
| `tutores` | Donos dos animais |
| `pets` | Animais cadastrados na clínica |
| `veterinarios` | Profissionais que realizam atendimentos |
| `procedimentos` | Serviços realizados, como consulta, vacinação e exames |
| `consultas` | Atendimentos realizados ou agendados |
| `consulta_procedimentos` | Associação entre consultas e procedimentos |

## 3. Relacionamentos importantes

O sistema possui relacionamentos entre tabelas que devem funcionar corretamente.

### Relacionamento 1-N

Um tutor pode possuir vários pets.

```text
tutores 1 --- N pets
```

### Relacionamento N-N

Uma consulta pode possuir vários procedimentos, e um procedimento pode aparecer em várias consultas.

```text
consultas N --- N procedimentos
          via consulta_procedimentos
```

## 4. Referência permitida

Durante a avaliação, você poderá consultar o projeto desenvolvido durante a disciplina:

```text
crud-basico-06
```

Esse projeto pode ser utilizado como referência para:

- estrutura dos arquivos;
- conexão com banco de dados;
- CRUDs;
- uso de sessão;
- autenticação;
- relacionamentos entre tabelas;
- uso do Composer;
- geração de PDF com Dompdf.

Atenção: o sistema desta avaliação possui outra temática e outros nomes de tabelas, campos e arquivos. Portanto, não basta copiar diretamente o código do projeto de referência. É necessário adaptar corretamente a solução ao **Sistema PetVet**.

## 5. Instruções gerais

1. Clone o projeto disponibilizado pelo professor.
2. Importe o arquivo `banco/banco.sql` no MySQL.
3. Verifique as configurações de conexão em `php/db.php`.
4. Execute o comando abaixo para instalar as dependências:

```bash
composer install
```

5. Acesse o sistema pelo navegador.
6. Utilize o usuário inicial de teste:

```text
Usuário: admin
Senha: 123456
```

7. Corrija os problemas solicitados nas missões.
8. Ao final, entregue o projeto completo por Git, conforme orientação da seção **Entrega**.

## 6. Missões da avaliação

### Missão 1 — Corrigir o login do sistema

O sistema possui usuário cadastrado, mas o login não está funcionando corretamente.

Sua tarefa é corrigir a autenticação para que o usuário consiga acessar o sistema usando nome de usuário e senha.

Ao final, o sistema deve atender aos seguintes critérios:

- usuário cadastrado consegue fazer login com a senha correta;
- senha incorreta não permite acesso;
- a senha deve ser validada corretamente a partir do hash armazenado no banco;
- após login correto, o usuário deve ser redirecionado para a página inicial do sistema.

### Missão 2 — Corrigir a proteção de páginas e o logout

Algumas páginas internas devem ser acessadas apenas por usuários autenticados.

Além disso, o botão de logout deve encerrar corretamente a sessão do usuário.

Ao final, o sistema deve atender aos seguintes critérios:

- páginas internas não devem ser acessadas por usuários não autenticados;
- páginas que usam dados de sessão devem funcionar corretamente;
- ao clicar em logout, a sessão deve ser encerrada;
- após o logout, o usuário não deve continuar acessando páginas internas sem fazer login novamente.

### Missão 3 — Corrigir o cadastro de pets

A clínica precisa cadastrar pets vinculados aos seus respectivos tutores.

O formulário de cadastro e edição de pets já existe, mas o vínculo entre pet e tutor não está sendo salvo corretamente.

Ao final, o sistema deve atender aos seguintes critérios:

- o formulário de pet deve permitir selecionar um tutor;
- o pet deve ser salvo com o tutor correto;
- a edição de pet deve permitir alterar o tutor;
- a listagem de pets deve continuar exibindo corretamente os dados do pet e do tutor.

### Missão 4 — Corrigir o vínculo entre consultas e procedimentos

Uma consulta veterinária pode possuir vários procedimentos.

O sistema permite selecionar procedimentos ao cadastrar uma consulta, mas os procedimentos selecionados não estão sendo associados corretamente à consulta.

Ao final, o sistema deve atender aos seguintes critérios:

- ao cadastrar uma consulta, os procedimentos selecionados devem ser gravados corretamente;
- a tela de detalhes da consulta deve exibir os procedimentos vinculados;
- os procedimentos devem estar associados à consulta correta;
- o total da consulta deve ser calculado corretamente com base nos procedimentos e quantidades.

### Missão 5 — Corrigir a edição dos procedimentos da consulta

Ao editar uma consulta, o sistema não está atualizando corretamente os procedimentos associados.

Ao final, o sistema deve atender aos seguintes critérios:

- ao editar uma consulta, os procedimentos escolhidos anteriormente devem ser atualizados corretamente;
- procedimentos antigos que não foram selecionados novamente não devem permanecer vinculados;
- procedimentos não devem aparecer duplicados após a edição;
- a tela de detalhes deve refletir exatamente os procedimentos escolhidos na edição.

### Missão 6 — Implementar o relatório de consulta em PDF

A clínica deseja gerar um relatório em PDF com o resumo completo de uma consulta veterinária.

O arquivo base está disponível em:

```text
php/export-consulta-pdf.php
```

Sua tarefa é completar esse arquivo usando o Dompdf.

O relatório deve conter:

- título: **Relatório de Consulta Veterinária**;
- data e hora da consulta;
- status da consulta;
- descrição ou observações da consulta;
- dados do pet: nome, espécie e raça;
- dados do tutor: nome, telefone e e-mail;
- dados do veterinário: nome, CRMV e especialidade;
- tabela com os procedimentos realizados;
- valor unitário de cada procedimento;
- quantidade;
- subtotal;
- valor total da consulta.

O relatório deve ser acessado a partir do link disponível na tela de detalhes da consulta.

## 7. Cuidados esperados no código

Durante a implementação, observe os seguintes cuidados:

- mantenha o estilo simples e procedural usado nos exemplos da disciplina;
- utilize `require_once 'db.php';` quando precisar acessar o banco;
- utilize sessão apenas quando necessário;
- use `prepare()` e `execute()` em comandos SQL que recebam dados do usuário;
- mantenha os nomes de campos coerentes com o banco de dados;
- teste as funcionalidades após cada correção;
- evite deixar mensagens de erro PHP aparecendo no navegador;
- não altere desnecessariamente a estrutura do banco, a menos que seja indispensável para corrigir a funcionalidade.

## 8. Entrega

A entrega deverá ser realizada por Git.

Cada aluno deverá criar um **novo repositório privado** em sua própria conta do GitHub para armazenar a solução da avaliação.

Fluxo recomendado:

1. Clone o repositório base da avaliação.
2. Crie um novo repositório privado em sua conta do GitHub.
3. Remova o remoto original do projeto clonado.
4. Adicione o seu repositório privado como novo remoto.
5. Faça commits com as correções e implementações realizadas.
6. Envie o projeto corrigido para o seu repositório privado.
7. Adicione o professor como colaborador do repositório privado ou garanta que o professor tenha acesso ao código entregue.
8. Entregue o link do repositório e o hash do último commit dentro do prazo definido pelo professor.

Comandos de referência:

```bash
git clone https://github.com/AlexandreSGV/avaliacao-pratica-web1-2026-1.git
cd avaliacao-pratica-web1-2026-1

git remote remove origin
git remote add origin https://github.com/SEU-USUARIO/SEU-REPOSITORIO.git

git add .
git commit -m "Resolução da avaliação prática"
git push -u origin main
```

A pasta `vendor/` não precisa ser enviada, pois ela pode ser recriada com:

```bash
composer install
```

Não envie a solução por Pull Request para o repositório base da avaliação. A solução deve ficar no repositório privado individual do aluno.

O professor poderá executar o projeto, importar o banco e testar as funcionalidades solicitadas nas missões.