# API REST de Tarefas — PHP

API REST simples (CRUD completo) para gerenciar uma lista de tarefas, sem
dependências externas — só PHP puro. Feita para ser aberta no VS Code e
testada com **Postman**, **Insomnia** e **Thunder Client**.

## Estrutura do projeto

```
tarefas-api/
├── index.php        # Roteamento + regras da API (arquivo único)
├── data/
│   └── tasks.json    # "Banco de dados" em arquivo JSON
└── README.md
```

## Pré-requisitos

- PHP 7.4 ou superior instalado
- Visual Studio Code

Confira se o PHP já está instalado abrindo um terminal e rodando:

```
php -v
```

Se aparecer "comando não encontrado":

- **Windows**: instale o [XAMPP](https://www.apachefriends.org/) (inclui o PHP e é o mais comum em cursos) ou baixe o PHP em windows.php.net e adicione a pasta à variável PATH
- **macOS**: `brew install php`
- **Linux (Debian/Ubuntu)**: `sudo apt install php-cli`

Depois de instalar, feche e abra o terminal/VS Code de novo antes de testar `php -v`.

## Passo a passo para rodar

1. Abra a pasta `tarefas-api` no VS Code (`Arquivo > Abrir Pasta`)
2. Abra o terminal integrado (`Ctrl+'` ou `Terminal > Novo Terminal`)
3. Rode o servidor embutido do PHP, apontando o `index.php` como roteador:
   ```
   php -S localhost:8000 index.php
   ```
4. Deve aparecer algo como `PHP 8.x Development Server (http://localhost:8000) started`
5. Acesse **http://localhost:8000** no navegador — deve aparecer um JSON com a lista de endpoints, confirmando que a API está no ar
6. Deixe esse terminal aberto (o servidor roda enquanto ele estiver ativo) e teste os endpoints com Postman, Insomnia ou Thunder Client — veja o guia `guia-comparacao-ferramentas.md`

Para parar o servidor: `Ctrl+C` no terminal.

## Endpoints disponíveis

| Método | Rota | Descrição | Corpo (JSON) |
|--------|------|-----------|--------------|
| GET | `/tasks` | Lista todas as tarefas | — |
| GET | `/tasks/{id}` | Retorna uma tarefa específica | — |
| POST | `/tasks` | Cria uma nova tarefa | `{"titulo": "...", "concluida": false}` |
| PUT | `/tasks/{id}` | Atualiza uma tarefa existente | `{"titulo": "...", "concluida": true}` |
| DELETE | `/tasks/{id}` | Remove uma tarefa | — |

O campo `titulo` é obrigatório ao criar uma tarefa (`concluida` é opcional, padrão `false`).

## Testando rapidamente pelo terminal (opcional, antes de abrir as ferramentas gráficas)

```
curl http://localhost:8000/tasks

curl -X POST http://localhost:8000/tasks -H "Content-Type: application/json" -d "{\"titulo\":\"Nova tarefa\"}"
```

## Erros comuns

- **`php: command not found`** → o PHP não está no PATH. Reinstale marcando a opção de adicionar ao PATH ou reinicie o terminal.
- **`Failed to listen on localhost:8000 (reason: Address already in use)`** → a porta já está ocupada (outro servidor rodando, ou uma instância anterior ainda ativa). Use outra porta: `php -S localhost:8080 index.php` — e lembre de trocar a URL nas ferramentas de teste também.
- **Erro ao criar/editar tarefa, ou `data/tasks.json` não atualiza** → confirme que a pasta `data/` tem permissão de escrita no seu sistema.
- **Postman/Insomnia/Thunder Client retornam "connection refused"** → confirme que o terminal com `php -S ...` ainda está aberto e rodando.

---

Nota sobre este projeto: o código foi escrito e revisado manualmente com bastante
cuidado, mas não pôde ser executado dentro do ambiente que gerou este material
(não havia PHP instalado nesse ambiente). Ele usa apenas funções nativas do PHP,
sem nenhuma dependência externa — o passo a passo acima foi pensado para você
confirmar rapidinho, na sua máquina, que tudo funciona antes da apresentação.


Pré-requisito: API rodando

  Antes de tudo, a API precisa estar no ar. Abre o terminal na pasta
  tarefas-api e roda:

  php -S localhost:8000 index.php

  Deixa esse terminal aberto enquanto for testar.

  ---

  1) Criar uma task nova — POST /tasks

  Você precisa mandar um JSON no corpo da requisição com o campo titulo. O
  campo concluida é opcional (se não mandar, fica false).

  Pelo terminal (curl)

  curl -X POST http://localhost:8000/tasks ^
    -H "Content-Type: application/json" ^
    -d "{\"titulo\":\"Estudar PHP\", \"concluida\":false}"

  💡 Esse ^ é a quebra de linha do CMD do Windows. Se estiver no PowerShell,
  troca por `. No **Git Bash**, usa \.

  Resposta esperada (status 201):
  {
      "id": 1,
      "titulo": "Estudar PHP",
      "concluida": false,
      "criada_em": "2026-08-25 10:30:00"
  }

  Pelo Postman / Insomnia / Thunder Client

  1. Método: POST
  2. URL: http://localhost:8000/tasks
  3. Aba Headers: adiciona Content-Type: application/json
  4. Aba Body → escolhe raw → JSON:
  {
    "titulo": "Estudar PHP",
    "concluida": false
  }
  5. Clica em Send

  ---

  2) Atualizar uma task existente — PUT /tasks/{id}

  Aqui você passa o id da task na URL e, no corpo, os campos que quer mudar.
  Você pode mandar só concluida (pra marcar como feita/não feita) ou mandar
  titulo também.

  Exemplo A: marcar a task 1 como concluída (true)

  curl:
  curl -X PUT http://localhost:8000/tasks/1 ^
    -H "Content-Type: application/json" ^
    -d "{\"concluida\":true}"

  Resposta (status 200):
  {
      "id": 1,
      "titulo": "Estudar PHP",
      "concluida": true,
      "criada_em": "2026-08-25 10:30:00",
      "atualizada_em": "2026-08-25 10:35:12"
  }

  Exemplo B: desmarcar a task 1 (false)

  curl -X PUT http://localhost:8000/tasks/1 ^
    -H "Content-Type: application/json" ^
    -d "{\"concluida\":false}"

  Exemplo C: mudar o título E marcar como concluída

  curl -X PUT http://localhost:8000/tasks/1 ^
    -H "Content-Type: application/json" ^
    -d "{\"titulo\":\"Estudar PHP - concluído\", \"concluida\":true}"

  No Postman / Insomnia / Thunder Client

  1. Método: PUT
  2. URL: http://localhost:8000/tasks/1 (troca o 1 pelo id real)
  3. Header: Content-Type: application/json
  4. Body (raw/JSON), ex.:
  { "concluida": true }
  5. Send

  ---

  Atalhos úteis

  Antes de atualizar, geralmente você quer ver o id da task. Pra isso:

  curl http://localhost:8000/tasks

  Isso lista todas. O id de cada uma aparece no campo "id".
