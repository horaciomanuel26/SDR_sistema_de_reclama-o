
# Base de Dados — Sistema de Análise de Dúvidas com IA

## 1. Tabela: `usuarios`

Armazena os dados dos utilizadores que submetem dúvidas e dos administradores que gerem a plataforma.

| Coluna | Tipo de dado | Descrição |
|---|---|---|
| id | BIGINT (PK) | Identificador do utilizador |
| nome | VARCHAR(150) | Nome completo |
| email | VARCHAR(150) | Endereço de e-mail |
| senha | VARCHAR(255) | Palavra-passe armazenada com hash |
| tipo | ENUM | `cliente` ou `admin` |
| estado | BOOLEAN | Indica se a conta está ativa |
| created_at | TIMESTAMP | Data de criação |
| updated_at | TIMESTAMP | Data da última atualização |

## 2. Tabela: `categorias`

Armazena as categorias que a IA poderá atribuir às dúvidas.

| Coluna | Tipo de dado | Descrição |
|---|---|---|
| id | BIGINT (PK) | Identificador da categoria |
| nome | VARCHAR(100) | Nome da categoria |
| descricao | TEXT | Descrição da categoria |
| estado | BOOLEAN | Indica se está ativa |
| created_at | TIMESTAMP | Data de criação |
| updated_at | TIMESTAMP | Data da última atualização |

### Categorias iniciais

- Problemas técnicos
- Financeiro
- Reclamações
- Informações
- Sugestões
- Outros

## 3. Tabela: `duvidas`

Armazena os textos enviados pelos utilizadores. Aqui fica guardada a mensagem original, antes da interpretação da IA.

| Coluna | Tipo de dado | Descrição |
|---|---|---|
| id | BIGINT (PK) | Identificador da dúvida |
| usuario_id | BIGINT (FK) | Utilizador que enviou a dúvida |
| texto | TEXT | Texto original submetido |
| estado | VARCHAR(30) | Estado atual da dúvida |
| created_at | TIMESTAMP | Data de submissão |
| updated_at | TIMESTAMP | Data da última atualização |

### Estados possíveis

- `recebida`
- `analisada`
- `em_atendimento`
- `resolvida`
- `arquivada`

## 4. Tabela: `analises_ia`

Armazena os resultados produzidos pela inteligência artificial ao interpretar cada dúvida.

| Coluna | Tipo de dado | Descrição |
|---|---|---|
| id | BIGINT (PK) | Identificador da análise |
| duvida_id | BIGINT (FK) | Dúvida analisada |
| categoria_id | BIGINT (FK) | Categoria atribuída |
| prioridade | ENUM | `alta`, `media` ou `baixa` |
| resumo | TEXT | Resumo gerado pela IA |
| justificativa | TEXT | Explicação da classificação |
| confianca | DECIMAL(5,2) | Nível de confiança estimado |
| modelo_ia | VARCHAR(100) | Modelo de IA utilizado |
| estado_analise | VARCHAR(30) | `sucesso` ou `erro` |
| resposta_bruta | JSON | Resposta original recebida da IA |
| created_at | TIMESTAMP | Data da análise |

### Exemplo de resultado da IA

| Campo | Exemplo |
|---|---|
| categoria | Problemas técnicos |
| prioridade | alta |
| resumo | Utilizador não consegue aceder à conta |
| justificativa | A mensagem indica dificuldade de acesso ao serviço |
| confianca | 95.50 |

Uma dúvida poderá ter várias análises caso seja necessário voltar a processá-la.

## 5. Tabela: `atendimentos`

Regista as intervenções dos administradores sobre as dúvidas recebidas.

| Coluna | Tipo de dado | Descrição |
|---|---|---|
| id | BIGINT (PK) | Identificador do atendimento |
| duvida_id | BIGINT (FK) | Dúvida relacionada |
| admin_id | BIGINT (FK) | Administrador responsável |
| resposta | TEXT | Resposta dada ao utilizador |
| observacao | TEXT | Observações internas |
| estado | VARCHAR(30) | Estado do atendimento |
| created_at | TIMESTAMP | Data de criação |
| updated_at | TIMESTAMP | Data da última atualização |

### Estados possíveis

- `pendente`
- `em_atendimento`
- `respondido`
- `encerrado`

---

## 6. Relacionamento entre as tabelas

```mermaid
erDiagram
    USUARIOS ||--o{ DUVIDAS : submete
    USUARIOS ||--o{ ATENDIMENTOS : realiza
    DUVIDAS ||--o{ ANALISES_IA : recebe
    CATEGORIAS ||--o{ ANALISES_IA : classifica
    DUVIDAS ||--o{ ATENDIMENTOS : possui
```

## 7. Ordem de criação das tabelas

É importante respeitar esta ordem porque algumas tabelas dependem de outras através das chaves estrangeiras (FK).

| Ordem | Tabela |
|---|---|
| 1 | `usuarios` |
| 2 | `categorias` |
| 3 | `duvidas` |
| 4 | `analises_ia` |
| 5 | `atendimentos` |

## 8. Configuração da API de inteligência artificial

A chave da API não precisa de uma tabela na base de dados. Deve ficar num ficheiro `.env`, fora do acesso público.

```env
AI_API_KEY=sua_chave_aqui
AI_MODEL=nome_do_modelo
```

O PHP irá ler estas configurações para comunicar com a API.

**Importante:** não coloques a chave no JavaScript, no HTML ou diretamente no GitHub.

## 9. Resumo da estrutura

| Tabela | Responsabilidade |
|---|---|
| `usuarios` | Gerir utilizadores e administradores |
| `categorias` | Organizar os tipos de dúvidas |
| `duvidas` | Guardar os textos submetidos |
| `analises_ia` | Guardar a interpretação da IA |
| `atendimentos` | Registar o trabalho dos administradores |

## 10. Fluxo principal do sistema

1. O utilizador envia uma dúvida.
2. O sistema guarda o texto na tabela `duvidas`.
3. A IA interpreta o texto e identifica categoria, prioridade e resumo.
4. O resultado é guardado em `analises_ia`.
5. O administrador consulta a dúvida organizada no dashboard.
6. O administrador realiza o atendimento e regista a resposta.

---

**Objetivo:** separar claramente o texto original, a interpretação da IA e o atendimento humano, facilitando a manutenção e a evolução do sistema.
