# PROMPT OFICIAL — ATENDE+
## Plataforma Inteligente de Atendimento com Inteligência Artificial

### 1. VISÃO GERAL DO PROJECTO

O Atende+ é uma plataforma inteligente de atendimento desenvolvida para receber, interpretar, classificar e organizar dúvidas, reclamações e solicitações dos utilizadores através de Inteligência Artificial.

A plataforma tem como principal objetivo automatizar a primeira fase do atendimento, permitindo que os utilizadores submetam as suas dúvidas através do próprio sistema ou de uma API pública, recebam respostas e, quando necessário, tenham as suas solicitações encaminhadas para análise e intervenção de um administrador.

O sistema deve funcionar como uma solução centralizada de atendimento, com capacidade de integração com websites, aplicações móveis, sistemas empresariais e outras plataformas externas.

**Nome:** Atende+  
**Descrição:** Plataforma Inteligente de Atendimento.  
**Tecnologia principal:** Laravel 12, PHP 8.2+, MySQL e API de Inteligência Artificial.

---

### 2. OBJETIVO PRINCIPAL

O Atende+ deve permitir:

- Receber dúvidas e reclamações dos utilizadores.
- Receber solicitações através de uma API pública.
- Interpretar automaticamente o conteúdo das solicitações com IA.
- Identificar o assunto e associar uma categoria.
- Determinar a prioridade da solicitação.
- Produzir um resumo e uma possível resposta.
- Responder automaticamente quando a situação permitir.
- Encaminhar situações complexas para atendimento humano.
- Permitir que administradores acompanhem e respondam às solicitações.
- Disponibilizar uma API para que outros sistemas utilizem os serviços do Atende+.

A IA deve funcionar como o primeiro nível de atendimento, enquanto o administrador supervisiona os resultados e assume os casos que necessitam de intervenção humana.

---

### 3. TIPOS DE UTILIZADORES

O sistema terá dois tipos principais de utilizadores:

#### 3.1. Cliente

O cliente poderá:

- Criar uma conta.
- Iniciar e terminar sessão.
- Enviar dúvidas e reclamações.
- Consultar as suas solicitações.
- Visualizar as respostas da IA.
- Consultar as respostas dos administradores.
- Acompanhar o estado de cada solicitação.

Um cliente só poderá consultar as suas próprias solicitações.

#### 3.2. Administrador

O administrador terá acesso ao painel administrativo e poderá:

- Consultar todas as dúvidas recebidas.
- Consultar as análises realizadas pela IA.
- Gerir categorias.
- Consultar e gerir atendimentos.
- Responder às solicitações.
- Consultar e gerir utilizadores.
- Configurar a Inteligência Artificial.
- Gerir as credenciais da API de IA.
- Consultar o histórico de operações.
- Acompanhar estatísticas gerais da plataforma.

Apenas utilizadores com o tipo `admin` poderão aceder às funcionalidades administrativas.

---

### 4. FUNCIONAMENTO DA INTELIGÊNCIA ARTIFICIAL

Quando uma dúvida for recebida, o sistema deverá executar automaticamente um processo de análise.

#### Etapa 1 — Recepção

O sistema recebe o texto da dúvida, identifica o utilizador e regista a solicitação na tabela `duvidas`.

O estado inicial deverá ser `recebida`.

#### Etapa 2 — Interpretação

A aplicação envia o texto à API de Inteligência Artificial, utilizando o modelo e as instruções definidos pelo administrador.

A IA deverá identificar:

- Assunto principal.
- Categoria correspondente.
- Prioridade: alta, média ou baixa.
- Resumo da solicitação.
- Justificativa da classificação.
- Nível de confiança da análise.
- Possível resposta ao utilizador.
- Indicação sobre a necessidade de atendimento humano.

#### Etapa 3 — Registo

Os resultados devem ser guardados na tabela `analises_ia`.

A resposta original da IA deve ser guardada em `resposta_bruta`, respeitando a estrutura JSON definida pela aplicação.

#### Etapa 4 — Resposta

A IA poderá responder automaticamente quando:

- A análise for bem-sucedida.
- A confiança da classificação e da resposta atingir os limites definidos.
- A situação estiver dentro das regras de atendimento automático.
- Não existir necessidade de intervenção humana.

Quando a IA não tiver confiança suficiente, identificar uma situação complexa ou não conseguir responder adequadamente, deverá encaminhar a solicitação para um administrador.

A resposta automática deve ficar registada e associada à dúvida.

O sistema nunca deverá inventar respostas quando não tiver informação suficiente.

---

### 5. API PÚBLICA DO ATENDE+

Esta é uma das funcionalidades fundamentais da plataforma.

O Atende+ deverá disponibilizar uma API REST que permita a sistemas externos enviar dúvidas e receber respostas sem precisarem de utilizar diretamente a interface web.

Exemplos de integrações:

- Websites.
- Aplicações Android e iOS.
- Sistemas de atendimento.
- Plataformas empresariais.
- Chatbots externos.
- Sistemas de gestão de clientes.

#### 5.1. Envio de dúvidas

Endpoint proposto:

`POST /api/v1/duvidas`

Exemplo de requisição:

```json
{
    "nome": "João Manuel",
    "email": "joao@email.com",
    "mensagem": "Como posso recuperar a minha palavra-passe?",
    "origem": "website"
}
```

A API deverá:

1. Validar os dados recebidos.
2. Registar a dúvida.
3. Executar a análise com IA.
4. Identificar a categoria e prioridade.
5. Gerar uma resposta, quando possível.
6. Registar os resultados.
7. Devolver uma resposta estruturada ao sistema que fez a requisição.

Exemplo de resposta:

```json
{
    "sucesso": true,
    "mensagem": "Dúvida processada com sucesso.",
    "dados": {
        "duvida_id": 125,
        "estado": "respondida",
        "categoria": "Suporte técnico",
        "prioridade": "baixa",
        "resposta": "Para recuperar a sua palavra-passe, utilize a opção Esqueci-me da palavra-passe na página de autenticação.",
        "atendimento_humano": false
    }
}
```

Os valores acima são exemplos. A resposta real deverá ser construída a partir do resultado efetivamente produzido pelo sistema.

#### 5.2. Quando for necessário atendimento humano

Se a IA não conseguir responder adequadamente, a API deverá devolver uma resposta informando que a solicitação foi recebida e encaminhada para atendimento humano.

Exemplo:

```json
{
    "sucesso": true,
    "mensagem": "A sua solicitação foi recebida e encaminhada para atendimento.",
    "dados": {
        "duvida_id": 126,
        "estado": "em_atendimento",
        "resposta": null,
        "atendimento_humano": true
    }
}
```

#### 5.3. Consulta de dúvidas

Disponibilizar endpoints para consultar o estado e as respostas das solicitações através de um identificador e de uma credencial de acesso autorizada.

Endpoints propostos:

- `GET /api/v1/duvidas/{id}`
- `GET /api/v1/duvidas/{id}/resposta`

A consulta deve garantir que o utilizador ou sistema externo só consiga aceder às solicitações que lhe pertencem ou para as quais tenha autorização.

#### 5.4. Segurança da API

A API deverá possuir:

- Validação de todos os dados recebidos.
- Limitação de requisições (Rate Limiting).
- Proteção contra abuso.
- Respostas padronizadas em JSON.
- Códigos HTTP adequados.
- Registo de erros.
- Identificação da origem das solicitações.
- Mecanismo de autenticação para integrações que necessitem de identificar os seus consumidores.

A submissão pública poderá ser disponibilizada sem autenticação de utilizador, mas deverá possuir mecanismos contra spam, abuso e utilização excessiva.

A API não deve expor chaves internas, prompts privados, configurações administrativas ou informações de outros utilizadores.

---

### 6. SEGURANÇA DA CHAVE API DA INTELIGÊNCIA ARTIFICIAL

A chave utilizada para comunicar com o serviço de Inteligência Artificial deverá ter proteção especial.

Apenas administradores poderão gerir esta configuração.

A chave nunca deverá aparecer diretamente na interface administrativa.

#### 6.1. Cadastro

Ao cadastrar uma chave API, o administrador deverá:

1. Introduzir a chave API.
2. Definir uma senha de segurança.
3. Confirmar a senha.
4. Guardar a configuração.

A chave deverá ser armazenada com encriptação através do mecanismo `Crypt` do Laravel.

A senha de segurança deverá ser armazenada com hash através de `Hash::make()`.

#### 6.2. Exibição

A chave deverá permanecer oculta por padrão.

Para visualizar a chave, o administrador deverá:

1. Clicar em visualizar.
2. Introduzir a senha de segurança.
3. O servidor deverá validar a senha.
4. Se estiver correta, a chave poderá ser revelada temporariamente.

A chave não deve ser enviada ao navegador antes da validação da senha.

#### 6.3. Edição

Para editar a chave ou as suas configurações protegidas, será obrigatório introduzir a senha de segurança.

A aplicação deverá validar a senha no servidor antes de autorizar a alteração.

#### 6.4. Eliminação

Para eliminar a chave API:

1. Solicitar a senha de segurança.
2. Validar a senha.
3. Solicitar confirmação da eliminação.
4. Eliminar a chave encriptada.

#### 6.5. Regras adicionais

- Não armazenar a senha em texto aberto.
- Não guardar a chave API em logs.
- Não enviar a chave para o frontend desnecessariamente.
- Não permitir operações protegidas apenas através de validação JavaScript.
- Implementar proteção contra tentativas repetidas de adivinhar a senha.
- Exigir nova autenticação de segurança em cada operação protegida.
- Permitir redefinição segura da senha de segurança por um procedimento administrativo autorizado.

A senha de segurança deve ser independente da senha de acesso à conta administrativa.

---

### 7. GESTÃO DE CATEGORIAS

O administrador poderá realizar CRUD completo das categorias.

Funcionalidades:

- Criar categoria.
- Editar categoria.
- Consultar categorias.
- Ativar ou desativar categorias.
- Eliminar categorias quando não existirem análises associadas.

A IA deverá utilizar as categorias ativas para classificar as dúvidas.

---

### 8. GESTÃO DE DÚVIDAS

O painel administrativo deverá permitir:

- Consultar todas as dúvidas.
- Visualizar o conteúdo completo.
- Identificar o utilizador que enviou.
- Consultar a análise da IA.
- Consultar a prioridade.
- Consultar a categoria.
- Consultar o histórico de atendimento.
- Filtrar por estado, categoria e prioridade.
- Eliminar dúvidas conforme as regras de integridade e retenção de dados.

O cliente só poderá consultar as suas próprias dúvidas.

---

### 9. GESTÃO DE ATENDIMENTOS

Quando uma dúvida necessitar de intervenção humana, deverá ser encaminhada para atendimento.

O administrador poderá:

- Consultar atendimentos pendentes.
- Visualizar a dúvida original.
- Consultar a análise da IA.
- Escrever uma resposta.
- Adicionar observações internas.
- Atualizar o estado.
- Concluir o atendimento.

As observações internas nunca deverão ser apresentadas ao cliente nem devolvidas pela API pública.

A resposta final deverá ser disponibilizada ao cliente e aos sistemas externos autorizados.

---

### 10. ESTADOS DO SISTEMA

#### Estados das dúvidas

- `recebida`
- `em_analise`
- `em_atendimento`
- `respondida`
- `encerrada`
- `erro_analise`

#### Estados dos atendimentos

- `pendente`
- `em_andamento`
- `concluido`
- `cancelado`

A aplicação deverá manter coerência entre o estado da dúvida e o estado do atendimento.

#### Estados das análises

- `sucesso`
- `erro`
- `pendente`

Uma falha na comunicação com a IA não deverá apagar a dúvida original. A solicitação deve continuar registada e ficar disponível para nova tentativa ou atendimento humano.

---

### 11. MODELS E ESTRUTURA DA BASE DE DADOS

A aplicação já possui os seguintes Models principais:

1. `User` — tabela `users`.
2. `Categoria` — tabela `categorias`.
3. `Duvida` — tabela `duvidas`.
4. `AnaliseIa` — tabela `analises_ia`.
5. `Atendimento` — tabela `atendimentos`.

Deverá ser criada também:

6. `ConfiguracaoIa` — tabela `configuracoes_ia`.

Esta tabela deverá guardar as configurações do serviço de Inteligência Artificial, incluindo:

- Chave API encriptada.
- Senha de segurança com hash.
- Modelo utilizado.
- Prompt inicial.
- Estado da configuração.

Poderão ser adicionadas tabelas de integração, tokens de acesso e logs, conforme a implementação da API pública exigir.

---

### 12. PAINEL ADMINISTRATIVO

O painel deverá apresentar uma visão geral da plataforma.

Indicadores sugeridos:

- Total de utilizadores.
- Total de dúvidas recebidas.
- Dúvidas pendentes.
- Dúvidas respondidas automaticamente.
- Dúvidas encaminhadas para atendimento humano.
- Total de categorias.
- Análises realizadas com sucesso.
- Análises com erro.

O administrador deverá ter acesso às seguintes secções:

- Dashboard.
- Gerenciar a IA.
- Dúvidas.
- Análises da IA.
- Atendimentos.
- Categorias.
- Utilizadores.
- Configurações.

A interface deverá ser responsiva e utilizar Bootstrap 5, mantendo uma identidade visual consistente.

---

### 13. REQUISITOS TÉCNICOS

- Laravel 12.
- PHP 8.2 ou superior.
- MySQL.
- Eloquent ORM.
- Laravel Sanctum, quando necessário para autenticação de integrações.
- API REST.
- Respostas JSON.
- Bootstrap 5.
- Validação no servidor.
- Middleware de autorização.
- Encriptação e hashing através dos recursos nativos do Laravel.

A integração com a IA deverá ser feita através de uma camada de serviço independente, evitando colocar chamadas externas diretamente nos Controllers.

O processamento de dúvidas deverá considerar filas (Queues) para suportar volumes maiores, sem bloquear desnecessariamente as requisições.

A API deverá definir claramente se o processamento é síncrono ou assíncrono. Quando for assíncrono, deverá devolver um identificador e permitir consultar posteriormente o resultado.

---

### 14. FLUXO GERAL DA PLATAFORMA

O funcionamento completo deverá seguir este fluxo:

1. O cliente envia uma dúvida pelo website, aplicação ou API.
2. O sistema valida e regista a solicitação.
3. A aplicação envia o texto para a IA.
4. A IA interpreta e classifica a dúvida.
5. O sistema guarda os resultados da análise.
6. O sistema verifica a confiança e as regras de atendimento.
7. Se for possível, a IA gera uma resposta automática.
8. Se for necessário, a solicitação é encaminhada para o administrador.
9. O administrador analisa e responde.
10. A resposta fica disponível para o cliente e para as integrações autorizadas.
11. O estado da solicitação é atualizado.

---

### 15. PRINCÍPIO FUNDAMENTAL DO ATENDE+

O Atende+ deve funcionar como uma plataforma central de atendimento inteligente, e não apenas como um sistema de registo de reclamações.

A sua principal capacidade deve ser receber solicitações de diferentes origens, compreender o conteúdo através de Inteligência Artificial, produzir respostas úteis e encaminhar os casos que exigem intervenção humana.

A API pública é uma parte essencial do produto: deve permitir que qualquer sistema autorizado integre o motor de atendimento do Atende+ sem precisar de implementar a sua própria Inteligência Artificial.

**Resultado esperado:** uma plataforma escalável, segura, organizada e preparada para disponibilizar serviços de atendimento inteligente a websites, aplicações e empresas através de uma única API.