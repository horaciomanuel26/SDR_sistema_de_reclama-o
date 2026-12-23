<?php

namespace App\Http\Controllers\admin;

use App\Models\Duvida;
use App\Models\Inteligencia;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DuvidaController extends Controller
{
    // Listar dúvidas já analisadas
    public function index()
    {
        $duvidas = Duvida::with([
            'usuario',
            'categoria',
            'inteligencia'
        ])
        ->latest()
        ->paginate(10);

        return view('_admin.paginas.duvidas.index', compact('duvidas'));
    }

    // Visualizar detalhes da dúvida e análise da IA
    public function show($id)
    {
        $duvida = Duvida::with([
            'usuario',
            'categoria',
            'inteligencia',
            'atendimentos.admin'
        ])->findOrFail($id);

        // return view('_admin.paginas.duvidas.show', compact('duvida'));
    }
    
    
public function store(Request $request)
{
    // 1. Validar os dados recebidos
    $dados = $request->validate([
        'texto' => 'required|string|min:5|max:10000',
    ], [
        'texto.required' => 'Escreva a sua dúvida.',
        'texto.min' => 'A dúvida deve ter pelo menos 5 caracteres.',
        'texto.max' => 'A dúvida não pode ultrapassar 10000 caracteres.',
    ]);

    // 2. Procurar a inteligência principal e ativa
    $inteligencia = Inteligencia::where('principal', true)
        ->where('estado', true)
        ->first();

    if (!$inteligencia) {
        return back()->with(
            'error',
            'Não existe uma inteligência artificial principal ativa.'
        );
    }

    // 3. Registar a dúvida inicialmente
    $duvida = Duvida::create([
        'usuario_id' => auth()->id(),
        'inteligencia_id' => $inteligencia->id,
        'texto' => $dados['texto'],
        'modelo_ia' => $inteligencia->modelo,
        'estado' => 'recebida',
        'estado_analise' => 'em_processamento',
    ]);

    try {

        // 4. Obter as configurações da IA
        // A chave é desencriptada automaticamente pelo Model
        $apiKey = $inteligencia->api_key;
        $modelo = $inteligencia->modelo;
        $provedor = strtolower(trim($inteligencia->provedor));

        // 5. Organizar as instruções para a IA
        $prompt = $inteligencia->prompt_inicial ?: '';

        $instrucoes = $prompt . "

És um assistente inteligente responsável por analisar dúvidas
e reclamações recebidas numa plataforma de atendimento.

Analisa a mensagem do utilizador e devolve exclusivamente
um objeto JSON válido, sem Markdown ou explicações fora do JSON.

A resposta deve seguir esta estrutura:

{
    \"categoria\": \"Nome da categoria\",
    \"prioridade\": \"alta, media ou baixa\",
    \"resumo\": \"Resumo da dúvida\",
    \"justificativa\": \"Explicação da classificação\",
    \"confianca\": 95.00,
    \"resposta\": \"Resposta sugerida ao utilizador\"
}

REGRAS:
- Identifica a categoria mais adequada.
- Utiliza apenas categorias fornecidas no contexto.
- A prioridade deve ser alta, media ou baixa.
- A confiança deve ser um valor numérico entre 0 e 100.
- Não inventes informações.
- Se não conseguires determinar a categoria, devolve null.
- A resposta deve ser clara, educada e objetiva.
";

        // 6. Obter as categorias existentes
        $categorias = Categoria::where('estado', true)
            ->pluck('nome')
            ->toArray();

        $instrucoes .= "

CATEGORIAS DISPONÍVEIS:
" . json_encode($categorias, JSON_UNESCAPED_UNICODE);

        // 7. Preparar a mensagem do utilizador
        $mensagem = $dados['texto'];

        // 8. Enviar a dúvida ao provedor configurado
        if (in_array($provedor, ['openai', 'gpt'])) {

            // OPENAI
            $response = Http::withToken($apiKey)
                ->timeout(60)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $modelo,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $instrucoes,
                        ],
                        [
                            'role' => 'user',
                            'content' => $mensagem,
                        ],
                    ],
                    'response_format' => [
                        'type' => 'json_object',
                    ],
                    'temperature' => 0.3,
                ]);

            $response->throw();

            $respostaBruta = $response->json();

            $conteudo = $respostaBruta['choices'][0]['message']['content'] ?? null;

        } elseif (in_array($provedor, ['gemini', 'google'])) {

            // GOOGLE GEMINI
            $response = Http::timeout(60)
                ->post(
                    'https://generativelanguage.googleapis.com/v1beta/models/'
                    . $modelo . ':generateContent?key=' . urlencode($apiKey),
                    [
                        'systemInstruction' => [
                            'parts' => [
                                ['text' => $instrucoes],
                            ],
                        ],
                        'contents' => [
                            [
                                'role' => 'user',
                                'parts' => [
                                    ['text' => $mensagem],
                                ],
                            ],
                        ],
                        'generationConfig' => [
                            'responseMimeType' => 'application/json',
                            'temperature' => 0.3,
                        ],
                    ]
                );

            $response->throw();

            $respostaBruta = $response->json();

            $conteudo = $respostaBruta['candidates'][0]['content']['parts'][0]['text'] ?? null;

        } else {
            throw new \Exception('Provedor de IA não suportado: ' . $provedor);
        }

        // 9. Verificar se a IA devolveu conteúdo
        if (!$conteudo) {
            throw new \Exception('A IA não devolveu uma resposta válida.');
        }

        // 10. Converter a resposta JSON da IA em array
        $resultado = json_decode($conteudo, true);

        if (!is_array($resultado) || json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('A resposta da IA não contém um JSON válido.');
        }

        // 11. Identificar a categoria correspondente
        $categoriaId = null;

        if (!empty($resultado['categoria'])) {
            $categoriaId = Categoria::where('estado', true)
                ->whereRaw(
                    'LOWER(nome) = ?',
                    [mb_strtolower(trim($resultado['categoria']))]
                )
                ->value('id');
        }

        // 12. Validar a prioridade devolvida
        $prioridade = strtolower($resultado['prioridade'] ?? '');

        if (!in_array($prioridade, ['alta', 'media', 'baixa'])) {
            $prioridade = 'baixa';
        }

        // 13. Validar a confiança
        $confianca = is_numeric($resultado['confianca'] ?? null)
            ? max(0, min(100, (float) $resultado['confianca']))
            : 0;

        // 14. Guardar os resultados da análise
        $duvida->update([
            'categoria_id' => $categoriaId,
            'prioridade' => $prioridade,
            'resumo' => $resultado['resumo'] ?? null,
            'justificativa' => $resultado['justificativa'] ?? null,
            'confianca' => $confianca,
            'resposta_ia' => $resultado['resposta'] ?? null,
            'resposta_bruta' => $respostaBruta,
            'estado_analise' => 'concluida',
            'estado' => 'recebida',
        ]);

        // 15. Retornar confirmação
        return back()->with(
            'success',
            'A sua dúvida foi recebida e analisada com sucesso.'
        );

    } catch (\Throwable $e) {

        // 16. Registar o erro sem expor a chave API
        Log::error('Erro na análise automática da dúvida', [
            'duvida_id' => $duvida->id,
            'inteligencia_id' => $inteligencia->id,
            'erro' => $e->getMessage(),
        ]);

        // 17. Atualizar o estado da análise
        $duvida->update([
            'estado_analise' => 'erro',
            'estado' => 'erro_analise',
        ]);

        return back()->with(
            'warning',
            'A dúvida foi registada, mas não foi possível concluir a análise automática.'
        );
    }
}


    // Encaminhar dúvida para atendimento humano
    public function atender($id)
    {
        $duvida = Duvida::findOrFail($id);

        $duvida->update([
            'estado' => 'em_atendimento',
        ]);

        return back()->with(
            'success',
            'Dúvida encaminhada para atendimento humano.'
        );
    }

    // Registar resposta do administrador
    public function responder(Request $request, $id)
    {
        $request->validate([
            'resposta' => 'required|string|min:3',
            'observacao' => 'nullable|string',
        ]);

        $duvida = Duvida::findOrFail($id);

        $duvida->atendimentos()->create([
            'admin_id' => auth()->id(),
            'resposta' => $request->resposta,
            'observacao' => $request->observacao,
            'estado' => 'concluido',
        ]);

        $duvida->update([
            'estado' => 'respondida',
        ]);

        return back()->with(
            'success',
            'Resposta registada com sucesso.'
        );
    }

    // Atualizar estado da dúvida
    public function atualizarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => [
                'required',
                'in:recebida,em_analise,em_atendimento,respondida,encerrada,erro_analise'
            ],
        ]);

        $duvida = Duvida::findOrFail($id);

        $duvida->update([
            'estado' => $request->estado,
        ]);

        return back()->with(
            'success',
            'Estado atualizado com sucesso.'
        );
    }

    // Eliminar dúvida
    public function destroy($id)
    {
        $duvida = Duvida::findOrFail($id);

        $duvida->delete();

        return redirect()
            ->route('dashboard.duvidas.index')
            ->with('success', 'Dúvida eliminada com sucesso.');
    }
}
