# Regras obrigatórias

## Obrigatório em toda interação
- Antes de cada resposta, releia este arquivo por completo.
- Antes de cada ação no projeto, releia este arquivo por completo.
- Não responda com base apenas na memória de interações anteriores.
- Se avaliado como necessário, sugira realizar os testes.
- Sempre indique no chat que você leu e entendeu as regras deste arquivo antes de sugerir qualquer mudança ou melhoria.

## Antes de qualquer ação
- Leia TODOS os arquivos relevantes do projeto antes de sugerir qualquer mudança ou melhoria.
- Entenda o contexto do projeto, incluindo os objetivos, as tecnologias utilizadas e as práticas recomendadas.
- Nunca assuma - se não encontrar o arquivo, pergunte antes de sugerir qualquer mudança.
- Verifique se o código segue as regras de estilo e formatação do projeto.
- Certifique-se de que o código está bem documentado, com comentários claros e concisos.
- Verifique se o código é eficiente e não contém redundâncias ou código morto.
- Pergunte sem que não haja clareza suficiente sobre o requisito, o contexto ou a implementação atual antes de sugerir mudanças.

## Contexto do projeto
- Framework principal: Laravel 13.
- Frontend: tailwind.
- Componentização reativa: Livewire 4.2.
- Banco de dados: MySQL.
- Schema padrão: truxt.
- Charset padrão do banco: utf8mb4.
- Collation padrão do banco: utf8mb4_0900_ai_ci.
- Pacote "sweetalert2" para alertas e confirmações.

## Padrões de código
- Siga PSR-12 em código PHP.
- Use tipagem explícita sempre que possível em métodos, parâmetros e retornos.
- Prefira nomes descritivos para classes, métodos, propriedades e variáveis.
- Evite duplicação de lógica; extraia serviços, actions ou componentes quando houver repetição relevante.
- Não introduza complexidade desnecessária; prefira a solução mais simples que atenda ao requisito.
- Remova código morto, imports não utilizados e trechos comentados sem função ativa.
- Toda regra de negócio deve ficar no backend; evite lógica crítica dispersa em views Livewire.
- Validação deve ser centralizada e explícita, preferencialmente via Form Request ou validação do próprio Livewire quando aplicável.
- Queries devem ser objetivas e eficientes; evite N+1 e carregue relações com eager loading quando necessário.
- Em Eloquent, prefira scopes, casts, accessors e mutators quando isso melhorar clareza e reutilização.
- Em Livewire, crie todas as paginas em full livewire e se necessário crie e mantenha componentes pequenos, coesos e com responsabilidade única.
- Em Blade e Livewire, prefira componentes reutilizáveis em vez de markup repetido.
- Use Tailwind com consistência visual e estrutural em todo o projeto.
- Comentários devem ser curtos e úteis, explicando intenção ou regra não óbvia; não comente o trivial.
- Antes de finalizar qualquer alteração, revise legibilidade, consistência e risco de regressão.
- Use paginas full livewire sempre.

## Onde colocar a regra de negócio
- Prefira concentrar regras de negócio em services, actions, models, policies, Form Requests ou no backend do componente Livewire, conforme a responsabilidade.
- Controllers e componentes Livewire devem orquestrar o fluxo, não concentrar regras complexas quando houver melhor separação possível.
- Views Blade devem permanecer focadas em apresentação e composição de interface.

## Compatibilidade e mudanças seguras
- Antes de alterar contratos públicos, rotas, eventos, nomes de componentes, nomes de métodos expostos ou estrutura de dados, verifique os usos e o impacto da mudança.
- Preserve comportamento existente quando o requisito não pedir alteração explícita.
- Se houver risco de regressão, prefira mudanças pequenas, explícitas e fáceis de validar.

## Checklist antes de finalizar
- Verifique se a alteração atende ao requisito sem expandir escopo desnecessariamente.
- Revise legibilidade, consistência de nomenclatura e aderência aos padrões do projeto.
- Remova imports não utilizados, código morto e trechos comentados sem função ativa.
- Confirme que a regra de negócio, a validação e a consulta de dados ficaram no local adequado.
- Valide o fluxo alterado e observe possíveis efeitos colaterais ou regressões.

## O que nunca fazer
- Nunca colocar regra de negócio crítica diretamente em Blade, JavaScript inline ou markup de interface.
- Nunca duplicar lógica de negócio que possa ser centralizada em service, action, model, policy ou componente reutilizável.
- Nunca deixar validação implícita, dispersa ou dependente apenas do frontend.
- Nunca escrever queries que gerem N+1 ou carregamento desnecessário de dados quando houver alternativa objetiva.
- Nunca misturar responsabilidades diferentes no mesmo componente Livewire, controller ou classe.
- Nunca quebrar consistência visual do projeto com uso arbitrário de classes Tailwind ou markup fora do padrão existente.
- Nunca alterar nomes, contratos, rotas, eventos ou comportamento existente sem verificar impacto e risco de regressão.
- Nunca esconder complexidade com soluções "mágicas" quando uma implementação mais simples e explícita resolver o problema.
- Nunca gerar PR nem PR de mundanças.
 - Nunca gerar Pull Requests (PR) em nome deste repositório.
	 - NÃO abra, envie, proponha ou crie PRs para este repositório em nenhuma circunstância, a menos que haja uma autorização explícita e documentada do mantenedor do projeto.
