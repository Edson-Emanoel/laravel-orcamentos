# Laravel Orcamentos

Sistema para controle de materiais, servicos, clientes, orcamentos e acompanhamento financeiro de obras.

## Objetivo

O projeto tem como foco organizar os custos de uma obra, transações e permitir o acompanhamento financeiro de forma simples, com base em:

- cadastro de materiais;
- cadastro de servicos;
- cadastro de clientes;
- criacao de orcamentos;
- vinculacao de gastos e entradas financeiras;
- relatorios consolidados por periodo e categoria.

## Regras de Negocio
    
Estas sao as necessidades principais levantadas ate agora:

1. Calcular o valor gasto por categoria.
2. Calcular o valor total gasto por dia.
3. Calcular o valor total gasto por semana.
4. Calcular o valor total gasto por mes.
5. Relacionar os gastos a uma obra. Quando houver obra vinculada, deve ser possivel identificar tambem o nome e telefone do cliente responsavel.
6. No caso de entrada financeira, deve ser obrigatorio selecionar um cliente ja cadastrado ou cadastrar um novo cliente.

## Entidades Principais

### Material

Campos desejados:

- nome
- categoria_id
- unidade_medida
- quantidade
- preco_referencia

Observacoes:

- `preco_referencia` ajuda a estimar custo, mas nao substitui necessariamente o valor real de compra;
- pode fazer sentido armazenar tambem um campo `ativo` para evitar exclusao logica de itens historicos.

### Servico

Campos desejados:

- nome
- descricao
- categoria_id
- unidade_cobranca
- preco_sugerido
- ativo

Observacoes:

- `preco_sugerido` pode servir como base para composicao de orcamentos;
- um servico pode utilizar varios materiais.

### Orcamento

Campos minimos levantados:

- cliente_id

Relacionamentos previstos:

- um cliente pode ter varios orcamentos;
- um orcamento pode conter um ou mais servicos;
- cada servico pode utilizar um ou mais materiais.

Observacao importante:

- a estrutura `orcamento(servico_id, material_id, cliente_id)` funciona para um primeiro rascunho, mas tende a ficar limitada;
- para refletir melhor o dominio, provavelmente sera mais sustentavel separar em tabelas de relacionamento, como `orcamento_servico` e `material_servico` ou `orcamento_itens`, dependendo de como o fluxo final funcionar.

### Cliente

Campos desejados:

- nome
- telefone
- descricao

Observacoes:

- cliente deve estar ligado aos orcamentos;
- cliente tambem deve ser obrigatorio em entradas financeiras.

### Categoria

Campos desejados:

- nome
- descricao

Observacoes:

- categorias devem ajudar tanto na classificacao de materiais quanto de servicos;
- elas tambem serao importantes para os relatorios financeiros.

### Obra

Mesmo nao estando listada como entidade inicial, a regra de negocio mostra que `obra` merece existir como entidade propria.

Sugestao de campos:

- nome
- descricao
- cliente_id
- endereco
- data_inicio
- data_fim
- status

Motivo:

- se os gastos precisam ser relacionados a uma obra, vale mais a pena modelar a obra explicitamente do que guardar isso apenas como texto solto;
- isso facilita filtros, historico, relatorios e associacao com cliente.

### Lancamento Financeiro

Para atender os calculos por dia, semana, mes e categoria, sera importante ter uma entidade propria para movimentacoes financeiras.

Sugestao de campos:

- tipo (`entrada` ou `saida`)
- descricao
- valor
- data_lancamento
- categoria_id
- cliente_id
- obra_id
- orcamento_id

Regras sugeridas:

- se `tipo = entrada`, cliente deve ser obrigatorio;
- se houver `obra_id`, deve ser possivel identificar o cliente da obra;
- categorias devem ser obrigatorias para facilitar os relatorios;
- os calculos por periodo devem sair desta tabela, e nao diretamente de materiais ou servicos.

### Transações

Para guardar dados por exemplo de contas pagas e compras feitas.

- nome
- tipo
- valor
- categoria_id
- cliente_id

## Relacionamentos Propostos

Resumo da modelagem mais consistente com o dominio:

- um cliente pode ter varias obras;
- um cliente pode ter varios orcamentos;
- uma obra pertence a um cliente;
- um orcamento pertence a um cliente e pode, opcionalmente, pertencer a uma obra;
- um orcamento possui varios servicos;
- um servico pode possuir varios materiais;
- um lancamento financeiro pode estar ligado a uma categoria, a um cliente, a uma obra e a um orcamento.

## Opiniao Tecnica

Sua ideia esta boa e tem uma base clara de negocio, mas alguns conceitos ainda estao misturados:

- `orcamento` e `financeiro` nao devem ser a mesma coisa;
- `material` e `servico` ajudam a compor custo e proposta, mas os relatorios por dia, semana e mes ficam melhores quando existe uma tabela de lancamentos;
- `obra` apareceu como necessidade de negocio e vale muito a pena ser formalizada como entidade do sistema.

Em outras palavras:

- materiais e servicos definem o que sera usado ou cobrado;
- o orcamento organiza a proposta para o cliente;
- a obra representa a execucao real;
- os lancamentos financeiros registram o dinheiro que entrou ou saiu.

Essa separacao deixa o sistema mais facil de evoluir sem gambiarra depois.

## Escopo Inicial Sugerido

Uma ordem segura para implementacao seria:

1. Categorias
2. Clientes
3. Materiais
4. Servicos
5. Obras
6. Orcamentos
7. Lancamentos financeiros
8. Relatorios por categoria, dia, semana e mes

## Perguntas em Aberto

Estas decisoes ainda precisam ser fechadas durante a implementacao:

- um orcamento tera varios servicos ou apenas um servico principal?
- os materiais serao vinculados diretamente ao orcamento ou ao servico?
- o valor gasto sera baseado em preco de referencia ou em lancamento financeiro real?
- entradas financeiras sempre estarao vinculadas a uma obra ou podem existir de forma avulsa?
- sera necessario controlar status do orcamento, como `rascunho`, `aprovado`, `rejeitado` e `concluido`?

## Proximo Passo

Com base neste documento, o proximo passo tecnico recomendado e ajustar a modelagem do banco para refletir:

- `clientes`
- `categorias`
- `obras`
- `lancamentos_financeiros`
- relacionamentos mais flexiveis para `orcamentos`, `servicos` e `materiais`

Isso vai deixar o sistema preparado para crescer com menos retrabalho.

## Resumo das Tabelas

Resumo conceitual das tabelas previstas ate aqui:

- `clientes`: armazena os dados do cliente, como nome, telefone e descricao.
- `categorias`: organiza a classificacao de materiais, servicos, gastos e entradas.
- `materiais`: guarda os insumos usados nos servicos ou nas obras, com unidade, quantidade e preco de referencia.
- `servicos`: registra os servicos oferecidos ou executados, com categoria, unidade de cobranca e preco sugerido.
- `obras`: representa cada obra vinculada a um cliente, com informacoes de identificacao, periodo e status.
- `orcamentos`: registra as propostas feitas para clientes, podendo se relacionar a uma obra e conter um ou mais servicos.
- `transacoes`: registra qualquer movimentacao financeira do sistema, inclusive despesas administrativas sem vinculacao com obra.
- `lancamentos_financeiros`: registra movimentacoes financeiras com contexto de negocio mais detalhado, vinculando quando necessario cliente, obra, orcamento e categoria.

Observacao final:

- `transacoes` cobre o financeiro de forma ampla;
- `lancamentos_financeiros` cobre o financeiro contextualizado para controle gerencial;
- se no futuro essa separacao se mostrar complexa demais, ela pode ser simplificada para uma unica estrutura financeira.
