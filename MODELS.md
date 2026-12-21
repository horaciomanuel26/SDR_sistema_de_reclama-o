# Models e tabelas

Este documento descreve os models da aplicação e as colunas definidas nas migrations. Os tipos indicados são os tipos Laravel usados nas migrations; `id` e `*_id` são chaves inteiras sem sinal.

## Models da aplicação

### `App\Models\User` — `users`

| Coluna | Tipo | Regras |
|---|---|---|
| `id` | id | Chave primária |
| `name` | string | |
| `email` | string | Único |
| `email_verified_at` | timestamp | Nulo |
| `password` | string | |
| `two_factor_secret` | text | Nulo |
| `two_factor_recovery_codes` | text | Nulo |
| `two_factor_confirmed_at` | timestamp | Nulo |
| `remember_token` | string | Nulo |
| `current_team_id` | foreignId | Nulo |
| `profile_photo_path` | string(2048) | Nulo |
| `tipo` | enum | `cliente` ou `admin`; padrão `cliente` |
| `estado` | boolean | Padrão `true` |
| `created_at` | timestamp | Gerido pelo Eloquent |
| `updated_at` | timestamp | Gerido pelo Eloquent |

Relações: `duvidas()` e `atendimentosComoAdmin()`.

### `App\Models\Categoria` — `categorias`

| Coluna | Tipo | Regras |
|---|---|---|
| `id` | id | Chave primária |
| `nome` | string(100) | Único |
| `descricao` | text | Nulo |
| `estado` | boolean | Padrão `true` |
| `created_at` | timestamp | Gerido pelo Eloquent |
| `updated_at` | timestamp | Gerido pelo Eloquent |

Relação: `analisesIa()`.

### `App\Models\Duvida` — `duvidas`

| Coluna | Tipo | Regras |
|---|---|---|
| `id` | id | Chave primária |
| `usuario_id` | foreignId | Referencia `users.id` |
| `texto` | text | |
| `estado` | string(30) | Padrão `recebida` |
| `created_at` | timestamp | Gerido pelo Eloquent |
| `updated_at` | timestamp | Gerido pelo Eloquent |

Relações: `usuario()`, `analisesIa()` e `atendimentos()`.

### `App\Models\AnaliseIa` — `analises_ia`

| Coluna | Tipo | Regras |
|---|---|---|
| `id` | id | Chave primária |
| `duvida_id` | foreignId | Referencia `duvidas.id` |
| `categoria_id` | foreignId | Nulo; referencia `categorias.id` |
| `prioridade` | enum | Nulo; `alta`, `media` ou `baixa` |
| `resumo` | text | Nulo |
| `justificativa` | text | Nulo |
| `confianca` | decimal(5,2) | Nulo |
| `modelo_ia` | string(100) | Nulo |
| `estado_analise` | string(30) | Padrão `sucesso` |
| `resposta_bruta` | json | Nulo |
| `created_at` | timestamp | Gerido pelo Eloquent |
| `updated_at` | timestamp | Gerido pelo Eloquent |

Relações: `duvida()` e `categoria()`.

### `App\Models\Atendimento` — `atendimentos`

| Coluna | Tipo | Regras |
|---|---|---|
| `id` | id | Chave primária |
| `duvida_id` | foreignId | Referencia `duvidas.id` |
| `admin_id` | foreignId | Referencia `users.id` |
| `resposta` | text | Nulo |
| `observacao` | text | Nulo |
| `estado` | string(30) | Padrão `pendente` |
| `created_at` | timestamp | Gerido pelo Eloquent |
| `updated_at` | timestamp | Gerido pelo Eloquent |

Relações: `duvida()` e `admin()`.

## Tabelas geridas pelo Laravel e pacotes

Estas tabelas não precisam de models próprios em `App\Models`; são geridas pelo framework ou pelos pacotes correspondentes.

| Tabela | Colunas |
|---|---|
| `password_reset_tokens` | `email` (PK), `token`, `created_at` (nulo) |
| `sessions` | `id` (PK), `user_id` (nulo), `ip_address` (nulo), `user_agent` (nulo), `payload`, `last_activity` |
| `cache` | `key` (PK), `value`, `expiration` |
| `cache_locks` | `key` (PK), `owner`, `expiration` |
| `jobs` | `id` (PK), `queue`, `payload`, `attempts`, `reserved_at` (nulo), `available_at`, `created_at` |
| `job_batches` | `id` (PK), `name`, `total_jobs`, `pending_jobs`, `failed_jobs`, `failed_job_ids`, `options` (nulo), `cancelled_at` (nulo), `created_at`, `finished_at` (nulo) |
| `failed_jobs` | `id` (PK), `uuid` (único), `connection`, `queue`, `payload`, `exception`, `failed_at` |
| `personal_access_tokens` | `id` (PK), `tokenable_type`, `tokenable_id`, `name`, `token` (único), `abilities` (nulo), `last_used_at` (nulo), `expires_at` (nulo), `created_at`, `updated_at` |
| `passkeys` | `id` (PK), `user_id`, `name`, `credential_id` (único), `credential`, `last_used_at` (nulo), `created_at`, `updated_at` |
