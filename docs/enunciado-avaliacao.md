# Avaliação Prática — Desenvolvimento para Web I

**Disciplina:** Desenvolvimento para Web I  
**Curso:** Técnico em Informática para Internet  
**Semestre:** 2026.1  
**Professor:** Alexandre Vianna  
**Valor:** 10,0 pontos

## 1. Objetivo da avaliação

Você recebeu o **Sistema PetVet**, um sistema Web simples para uma clínica veterinária.

O sistema já está parcialmente desenvolvido, mas possui problemas que precisam ser corrigidos. Sua tarefa é atuar como programador responsável pela manutenção do projeto, corrigindo os erros indicados nas missões e implementando um relatório em PDF.

O sistema possui:

- login de usuários;
- CRUDs de tutores, pets, veterinários, procedimentos e consultas;
- relacionamento 1-N entre tutores e pets;
- relacionamento N-N entre consultas e procedimentos;
- uso do Composer e do Dompdf para geração de PDF.

As instruções para baixar, configurar o banco e executar o sistema estão no arquivo `README.md` do repositório.

As instruções de entrega estão no arquivo:

```text
docs/instrucoes-submissao.md
```

## 2. Referência permitida

Durante a avaliação, você poderá consultar o projeto desenvolvido durante a disciplina:

```text
crud-basico-06
```

Ele pode ser usado como referência para autenticação, sessão, CRUDs, relacionamentos, Composer e geração de PDF.

Atenção: o sistema da avaliação possui outros nomes de arquivos, tabelas e campos. Portanto, adapte a solução ao **Sistema PetVet**.

## 3. Missões da avaliação

### Missão 1 — Corrigir o login do sistema

O login do sistema não está funcionando corretamente.

Ao final, o sistema deve permitir que o usuário faça login com a senha correta e impedir o acesso com senha incorreta.

Critérios:

- validar corretamente a senha digitada usando o hash salvo no banco;
- gravar os dados necessários na sessão após login;
- redirecionar o usuário para a página inicial após login correto.

### Missão 2 — Corrigir a proteção de páginas e o logout

Algumas páginas internas devem ser acessadas apenas por usuários autenticados. Além disso, o logout deve encerrar corretamente a sessão.

Critérios:

- impedir acesso às páginas internas sem login;
- corrigir o uso de sessão nas páginas protegidas;
- fazer o logout encerrar a sessão corretamente;
- impedir que o usuário continue acessando páginas internas após sair.

### Missão 3 — Corrigir o cadastro e a edição de pets

Pets devem ficar vinculados aos seus respectivos tutores.

O formulário de cadastro e edição de pets já existe, mas o vínculo entre pet e tutor não está sendo salvo corretamente.

Critérios:

- permitir selecionar o tutor no formulário de pet;
- salvar o pet com o tutor correto;
- permitir alterar o tutor ao editar um pet;
- manter a listagem de pets exibindo os dados do pet e do tutor.

### Missão 4 — Corrigir o vínculo entre consultas e procedimentos

Uma consulta veterinária pode ter vários procedimentos.

O sistema permite selecionar procedimentos ao cadastrar uma consulta, mas eles não estão sendo associados corretamente à consulta.

Critérios:

- gravar corretamente os procedimentos selecionados ao cadastrar uma consulta;
- associar os procedimentos à consulta correta;
- exibir os procedimentos na tela de detalhes da consulta;
- calcular corretamente o total da consulta.

### Missão 5 — Corrigir a edição dos procedimentos da consulta

Ao editar uma consulta, os procedimentos associados não estão sendo atualizados corretamente.

Critérios:

- atualizar corretamente a lista de procedimentos da consulta;
- remover vínculos antigos que não foram selecionados novamente;
- evitar procedimentos duplicados após edição;
- manter a tela de detalhes coerente com a edição realizada.

### Missão 6 — Implementar o relatório de consulta em PDF

Complete o arquivo:

```text
php/export-consulta-pdf.php
```

O relatório deve ser gerado com Dompdf e deve conter:

- título: **Relatório de Consulta Veterinária**;
- data e hora da consulta;
- status;
- descrição ou observações;
- dados do pet: nome, espécie e raça;
- dados do tutor: nome, telefone e e-mail;
- dados do veterinário: nome, CRMV e especialidade;
- tabela com procedimentos realizados;
- valor unitário, quantidade, subtotal e total da consulta.

O relatório deve ser acessado pelo link disponível na tela de detalhes da consulta.

## 4. Cuidados esperados

Durante a implementação:

- mantenha o estilo simples e procedural usado nos exemplos da disciplina;
- use `require_once 'db.php';` quando precisar acessar o banco;
- use `prepare()` e `execute()` em comandos SQL que recebam dados do usuário;
- mantenha os nomes de campos coerentes com o banco de dados;
- teste as funcionalidades após cada correção;
- evite deixar mensagens de erro PHP aparecendo no navegador;
- não altere desnecessariamente a estrutura do banco.

## 5. Entrega

A entrega deverá ser realizada por Git, em um repositório privado próprio.

Siga as instruções disponíveis em:

```text
docs/instrucoes-submissao.md
```
