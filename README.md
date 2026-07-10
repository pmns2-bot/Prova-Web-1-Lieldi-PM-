# Avaliação Prática Web I — 2026.1

Projeto base para avaliação prática da disciplina **Desenvolvimento para Web I**.

## Contexto

Este repositório armazenará um sistema parcialmente construído para uma avaliação prática. A proposta é simular uma tarefa de manutenção e evolução de software em um sistema simples de clínica veterinária.

Os alunos receberão um projeto com funcionalidades incompletas e alguns bugs intencionais relacionados a autenticação, sessão, CRUDs, relacionamentos 1-N, relacionamentos N-N e geração de PDF com Dompdf.

## Tema do sistema

**Sistema PetVet — Controle de atendimentos veterinários**

O sistema permitirá gerenciar:

- tutores;
- pets;
- veterinários;
- procedimentos;
- consultas;
- associação entre consultas e procedimentos;
- relatório de consulta em PDF.

## Estrutura planejada

```text
avaliacao-pratica-web1-2026-1/
│
├── banco/
│   └── banco.sql
│
├── css/
│   └── style.css
│
├── php/
│   ├── db.php
│   ├── auth.php
│   ├── user-login.php
│   ├── user-register.php
│   ├── logout.php
│   │
│   ├── index-tutor.php
│   ├── create-tutor.php
│   ├── edit-tutor.php
│   ├── delete-tutor.php
│   │
│   ├── index-pet.php
│   ├── create-pet.php
│   ├── edit-pet.php
│   ├── delete-pet.php
│   │
│   ├── index-veterinario.php
│   ├── create-veterinario.php
│   ├── edit-veterinario.php
│   ├── delete-veterinario.php
│   │
│   ├── index-procedimento.php
│   ├── create-procedimento.php
│   ├── edit-procedimento.php
│   ├── delete-procedimento.php
│   │
│   ├── index-consulta.php
│   ├── create-consulta.php
│   ├── edit-consulta.php
│   ├── show-consulta.php
│   ├── delete-consulta.php
│   └── export-consulta-pdf.php
│
├── docs/
│   ├── enunciado-avaliacao.md
│   ├── rubrica-correcao.md
│   └── orientacoes-professor.md
│
├── index.php
├── composer.json
├── .gitignore
└── README.md
```

## Banco de dados

O script inicial está em:

```text
banco/banco.sql
```

Banco utilizado:

```text
petvet_web1
```

Usuário inicial para testes:

```text
Usuário: admin
Senha: 123456
```

## Dependências

O projeto utiliza Composer e Dompdf.

Após clonar o repositório, execute:

```bash
composer install
```

A pasta `vendor/` não deve ser versionada.

## Observação

A estrutura e o estilo de codificação deverão seguir uma abordagem simples, procedural e próxima ao projeto `crud-basico-06`, usado como referência durante a disciplina.
