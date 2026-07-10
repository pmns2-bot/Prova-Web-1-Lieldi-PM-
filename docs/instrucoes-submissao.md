# Instruções de Submissão — Avaliação Prática Web I

A entrega da avaliação deverá ser feita por Git, em um **repositório privado próprio** na conta do aluno.

Não envie a solução por Pull Request para o repositório base da avaliação. A solução deve ficar no seu repositório privado individual.

## 1. Finalize as correções no projeto

Antes de submeter, confira se você realizou as missões solicitadas no enunciado:

- correção do login;
- correção da proteção de páginas e logout;
- correção do cadastro e edição de pets;
- correção do vínculo entre consultas e procedimentos;
- correção da edição dos procedimentos da consulta;
- implementação do relatório de consulta em PDF.

Também confira se o sistema está rodando sem erros visíveis no navegador.

## 2. Crie um repositório privado no GitHub

Depois de fazer as correções no projeto, acesse sua conta do GitHub e crie um novo repositório.

Sugestão de nome:

```text
avaliacao-web1-2026-1-seu-nome
```

Configure o repositório como **Private**.

Não marque a opção para criar `README`, `.gitignore` ou licença, pois o projeto já existe na sua máquina.

## 3. Remova o remoto original

No Git Bash, dentro da pasta do projeto, execute:

```bash
git remote remove origin
```

Esse comando remove a ligação com o repositório base da avaliação.

## 4. Adicione o seu repositório privado como novo remoto

Copie a URL HTTPS do seu novo repositório privado no GitHub.

Ela terá um formato parecido com este:

```text
https://github.com/SEU-USUARIO/SEU-REPOSITORIO.git
```

Depois execute:

```bash
git remote add origin https://github.com/SEU-USUARIO/SEU-REPOSITORIO.git
```

Substitua `SEU-USUARIO` e `SEU-REPOSITORIO` pelos dados reais do seu repositório.

## 5. Faça o commit da sua solução

Confira os arquivos alterados:

```bash
git status
```

Adicione os arquivos modificados:

```bash
git add .
```

Crie um commit com sua solução:

```bash
git commit -m "Resolução da avaliação prática"
```

## 6. Envie o projeto para o seu repositório privado

Execute:

```bash
git push -u origin main
```

Se a branch principal do seu projeto se chamar `master`, use:

```bash
git push -u origin master
```

## 7. Adicione o professor como colaborador

No GitHub, acesse seu repositório privado e vá em:

```text
Settings > Collaborators
```

Adicione o professor como colaborador, ou siga a forma de compartilhamento indicada em sala.

## 8. Entregue o link e o hash do último commit

Após enviar o projeto, copie o link do seu repositório privado.

Depois, no Git Bash, execute:

```bash
git log --oneline -1
```

O comando mostrará algo parecido com:

```text
a1b2c3d Resolução da avaliação prática
```

Nesse exemplo, o hash do último commit é:

```text
a1b2c3d
```

Na entrega, informe:

```text
Nome:
Link do repositório privado:
Hash do último commit:
```

## 9. Sobre a pasta vendor

A pasta `vendor/` não precisa ser enviada manualmente, pois ela pode ser recriada com:

```bash
composer install
```

Mesmo assim, se ela aparecer no seu repositório, não apague arquivos importantes do projeto para tentar corrigir isso. Priorize entregar o sistema funcionando.

## 10. Como gerar um token para usar como senha no GitHub

Ao tentar executar `git push`, o GitHub pode pedir usuário e senha.

Atualmente, o GitHub não aceita mais a senha comum da conta para operações Git via HTTPS. No lugar da senha, você deve usar um **token de acesso pessoal**.

Esse token funciona como uma senha específica para o Git.

### Passo a passo para criar o token

1. Acesse sua conta no GitHub.
2. Clique na sua foto de perfil, no canto superior direito.
3. Acesse **Settings**.
4. No menu lateral, procure **Developer settings**.
5. Acesse **Personal access tokens**.
6. Escolha **Tokens (classic)** ou a opção equivalente disponível na sua conta.
7. Clique em **Generate new token**.
8. Defina um nome para o token, por exemplo:

```text
avaliacao-web1
```

9. Marque a permissão relacionada a repositórios, geralmente chamada de `repo`.
10. Gere o token.
11. Copie o token gerado e guarde temporariamente em local seguro.

Atenção: o GitHub mostra o token apenas uma vez. Se você fechar a página sem copiar, será necessário criar outro.

### Como usar o token no push

Quando executar:

```bash
git push -u origin main
```

O terminal poderá pedir:

```text
Username:
Password:
```

Em `Username`, digite seu usuário do GitHub.

Em `Password`, cole o token gerado.

O token não aparece na tela enquanto você cola ou digita. Isso é normal.

Depois pressione `Enter`.

Se tudo estiver correto, o projeto será enviado para o seu repositório privado.

## 11. Conferência final antes de entregar

Antes de enviar o link ao professor, confira:

- o repositório está privado;
- o professor tem acesso ao repositório;
- os arquivos corrigidos foram enviados;
- o último commit aparece no GitHub;
- o link entregue é do seu repositório privado, não do repositório base da avaliação;
- o hash informado corresponde ao último commit enviado.
