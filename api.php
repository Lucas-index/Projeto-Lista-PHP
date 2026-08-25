
<?php
/**
 * API REST de Tarefas (To-Do List)
 * -----------------------------------------------------------------
 * Rotas disponíveis:
 *   GET    /tasks        -> lista todas as tarefas
 *   GET    /tasks/{id}   -> retorna uma tarefa específica
 *   POST   /tasks        -> cria uma nova tarefa
 *   PUT    /tasks/{id}   -> atualiza uma tarefa existente
 *   DELETE /tasks/{id}   -> remove uma tarefa
 *
 * Para rodar (dentro desta pasta):
 *   php -S localhost:8000 index.php
 *
 * "Banco de dados": data/tasks.json (arquivo simples, sem precisar
 * instalar MySQL — ideal para focar no teste com Postman, Insomnia
 * e Thunder Client).
 */

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Requisições OPTIONS (preflight de CORS) recebem uma resposta vazia OK
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

define('ARQUIVO_DADOS', __DIR__ . '/data/tasks.json');

// -------------------------------------------------------------
// Funções auxiliares
// -------------------------------------------------------------

function lerTarefas(): array
{
    if (!file_exists(ARQUIVO_DADOS)) {
        return [];
    }
    $conteudo = file_get_contents(ARQUIVO_DADOS);
    $dados = json_decode($conteudo, true);
    return is_array($dados) ? $dados : [];
}

function salvarTarefas(array $tarefas): void
{
    file_put_contents(
        ARQUIVO_DADOS,
        json_encode($tarefas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

function responder(int $statusHttp, $dados): void
{
    http_response_code($statusHttp);
    echo json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

function corpoRequisicao(): array
{
    $conteudo = file_get_contents('php://input');

    if (trim($conteudo) === '') {
        return [];
    }

    $dados = json_decode($conteudo, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        responder(400, ['erro' => 'JSON inválido no corpo da requisição: ' . json_last_error_msg()]);
    }

    return is_array($dados) ? $dados : [];
}

function proximoId(array $tarefas): int
{
    $maior = 0;
    foreach ($tarefas as $tarefa) {
        if ($tarefa['id'] > $maior) {
            $maior = $tarefa['id'];
        }
    }
    return $maior + 1;
}

// -------------------------------------------------------------
// Roteamento
// -------------------------------------------------------------

$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$partes = array_values(array_filter(explode('/', trim($caminho, '/')), fn($p) => $p !== ''));

$recurso = $partes[0] ?? '';
$id = isset($partes[1]) ? (int) $partes[1] : null;

// Rota raiz: menu com os endpoints disponíveis (bom para abrir no navegador e mostrar que a API está no ar)
if ($recurso === '') {
    responder(200, [
        'mensagem' => 'API de Tarefas no ar',
        'endpoints' => [
            'GET /tasks' => 'Lista todas as tarefas',
            'GET /tasks/{id}' => 'Retorna uma tarefa específica',
            'POST /tasks' => 'Cria uma nova tarefa',
            'PUT /tasks/{id}' => 'Atualiza uma tarefa existente',
            'DELETE /tasks/{id}' => 'Remove uma tarefa',
        ],
    ]);
}

if ($recurso !== 'tasks') {
    responder(404, ['erro' => 'Recurso não encontrado. Use /tasks']);
}

$tarefas = lerTarefas();

switch ($metodo) {

    case 'GET':
        if ($id === null) {
            responder(200, $tarefas);
        }

        foreach ($tarefas as $tarefa) {
            if ($tarefa['id'] === $id) {
                responder(200, $tarefa);
            }
        }
        responder(404, ['erro' => "Tarefa com id {$id} não encontrada"]);
        break;

    case 'POST':
        $dados = corpoRequisicao();

        if (empty($dados['titulo'])) {
            responder(400, ['erro' => 'O campo "titulo" é obrigatório']);
        }

        $novaTarefa = [
            'id' => proximoId($tarefas),
            'titulo' => $dados['titulo'],
            'concluida' => $dados['concluida'] ?? false,
            'criada_em' => date('Y-m-d H:i:s'),
        ];

        $tarefas[] = $novaTarefa;
        salvarTarefas($tarefas);

        responder(201, $novaTarefa);
        break;

    case 'PUT':
        if ($id === null) {
            responder(400, ['erro' => 'Informe o id da tarefa na URL: /tasks/{id}']);
        }

        $dados = corpoRequisicao();

        foreach ($tarefas as $indice => $tarefa) {
            if ($tarefa['id'] === $id) {
                $tarefas[$indice]['titulo'] = $dados['titulo'] ?? $tarefa['titulo'];
                $tarefas[$indice]['concluida'] = $dados['concluida'] ?? $tarefa['concluida'];
                $tarefas[$indice]['atualizada_em'] = date('Y-m-d H:i:s');

                salvarTarefas($tarefas);
                responder(200, $tarefas[$indice]);
            }
        }

        responder(404, ['erro' => "Tarefa com id {$id} não encontrada"]);
        break;

    case 'DELETE':
        if ($id === null) {
            responder(400, ['erro' => 'Informe o id da tarefa na URL: /tasks/{id}']);
        }

        $totalAntes = count($tarefas);
        $tarefas = array_values(array_filter($tarefas, fn($t) => $t['id'] !== $id));

        if (count($tarefas) === $totalAntes) {
            responder(404, ['erro' => "Tarefa com id {$id} não encontrada"]);
        }

        salvarTarefas($tarefas);
        responder(200, ['mensagem' => "Tarefa {$id} removida com sucesso"]);
        break;

    default:
        responder(405, ['erro' => 'Método não permitido']);
}
