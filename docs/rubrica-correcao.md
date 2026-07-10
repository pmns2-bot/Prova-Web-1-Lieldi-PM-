# Rubrica de Correção — Avaliação Prática Web I

**Valor total:** 10,0 pontos

Esta rubrica apresenta os critérios de correção da avaliação prática do **Sistema PetVet**.

## Distribuição geral dos pontos

| Item avaliado | Pontuação |
|---|---:|
| Missão 1 — Correção do login | 1,5 |
| Missão 2 — Correção da sessão e logout | 1,5 |
| Missão 3 — Correção do relacionamento tutor/pet | 1,5 |
| Missão 4 — Correção do relacionamento consulta/procedimentos | 2,0 |
| Missão 5 — Correção da edição dos procedimentos da consulta | 1,0 |
| Missão 6 — Implementação do relatório PDF | 2,0 |
| Organização geral, navegação e ausência de erros visíveis | 0,5 |
| **Total** | **10,0** |

---

## Missão 1 — Correção do login — 1,5 ponto

| Critério | Pontuação |
|---|---:|
| Valida corretamente a senha digitada em relação à senha armazenada no banco | 0,7 |
| Permite login com usuário e senha corretos | 0,3 |
| Impede login com senha incorreta | 0,2 |
| Grava corretamente os dados necessários na sessão após login | 0,2 |
| Redireciona adequadamente após login | 0,1 |
| **Total** | **1,5** |

---

## Missão 2 — Correção da sessão e logout — 1,5 ponto

| Critério | Pontuação |
|---|---:|
| Garante que as páginas protegidas só sejam acessadas por usuários autenticados | 0,4 |
| Usa corretamente `session_start()` nas páginas que dependem de sessão | 0,3 |
| Corrige o logout para encerrar a sessão | 0,4 |
| Impede acesso às páginas internas após logout | 0,2 |
| Mantém navegação coerente para usuário logado e não logado | 0,2 |
| **Total** | **1,5** |

---

## Missão 3 — Correção do relacionamento tutor/pet — 1,5 ponto

| Critério | Pontuação |
|---|---:|
| Corrige o cadastro de pet para salvar o tutor corretamente | 0,5 |
| Corrige a edição de pet para atualizar o tutor corretamente | 0,4 |
| Mantém o formulário com seleção de tutor funcionando | 0,2 |
| Mantém a listagem de pets exibindo dados do pet e do tutor | 0,2 |
| Preserva a integridade do relacionamento 1-N no banco de dados | 0,2 |
| **Total** | **1,5** |

---

## Missão 4 — Correção do relacionamento consulta/procedimentos — 2,0 pontos

| Critério | Pontuação |
|---|---:|
| Grava corretamente os procedimentos selecionados ao cadastrar consulta | 0,6 |
| Associa os procedimentos à consulta correta | 0,4 |
| Exibe corretamente os procedimentos na tela de detalhes | 0,3 |
| Calcula corretamente subtotais e valor total da consulta | 0,3 |
| Utiliza corretamente a tabela associativa `consulta_procedimentos` | 0,3 |
| Mantém a funcionalidade sem gerar erros no banco ou no PHP | 0,1 |
| **Total** | **2,0** |

---

## Missão 5 — Correção da edição dos procedimentos da consulta — 1,0 ponto

| Critério | Pontuação |
|---|---:|
| Atualiza corretamente os procedimentos associados à consulta | 0,4 |
| Remove vínculos antigos que não devem permanecer após a edição | 0,2 |
| Evita procedimentos duplicados após editar a consulta | 0,2 |
| Mantém a tela de detalhes coerente com a edição realizada | 0,2 |
| **Total** | **1,0** |

---

## Missão 6 — Implementação do relatório PDF — 2,0 pontos

| Critério | Pontuação |
|---|---:|
| Busca corretamente os dados principais da consulta | 0,3 |
| Busca corretamente os dados do pet, tutor e veterinário | 0,3 |
| Busca corretamente os procedimentos vinculados à consulta | 0,3 |
| Monta uma tabela no PDF com procedimento, valor unitário, quantidade e subtotal | 0,4 |
| Calcula e exibe corretamente o valor total | 0,2 |
| Gera o PDF corretamente com Dompdf | 0,3 |
| Organiza minimamente o layout do relatório | 0,2 |
| **Total** | **2,0** |

---

## Organização geral — 0,5 ponto

| Critério | Pontuação |
|---|---:|
| Sistema navegável e sem erros visíveis de PHP | 0,2 |
| Código organizado e compatível com o estilo trabalhado na disciplina | 0,1 |
| Uso adequado de `prepare()` e `execute()` em consultas com dados do usuário | 0,1 |
| Entrega completa, com arquivos necessários e sem dependências versionadas indevidamente | 0,1 |
| **Total** | **0,5** |

---

## Observações para a correção

A correção deve considerar o funcionamento prático do sistema, mas também a clareza da solução implementada.

Soluções diferentes podem ser aceitas, desde que:

- respeitem a estrutura geral do sistema;
- mantenham os relacionamentos corretamente;
- não removam funcionalidades importantes;
- não resolvam uma missão quebrando outra;
- preservem a proposta didática da disciplina.
