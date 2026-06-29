# Desenvolvimento Orientado a Especificações (Spec-Driven)

Este documento descreve uma estrutura e um fluxo recomendado para trabalhar com desenvolvimento orientado a especificações (BDD / specs) em um projeto Laravel + Livewire.

Abordagem recomendada
- Unit/Feature specs: usar Pest (pestphp) para testes rápidos, legíveis e estilo spec.
- BDD / aceitação: usar Behat + Mink para features em Gherkin (opcional, para cenários de negócio).
- API contract (opcional): manter um OpenAPI/Swagger para contratos de API e testes de contrato.

Instalação (exemplo)
```bash
composer require --dev pestphp/pest pestphp/pest-plugin-laravel
composer require --dev behat/behat behat/mink behat/mink-extension
```

Comandos úteis
- Rodar specs Pest: `./vendor/bin/pest` (ou `./vendor/bin/pest --filter nome_do_spec`)
- Rodar Behat: `./vendor/bin/behat` (executa features em `features/`)

Fluxo de trabalho sugerido
1. Escreva uma `feature` em Gherkin em `features/` descrevendo o comportamento desejado.
2. Crie uma spec Pest que falhe inicialmente (teste unitário/feature focado).
3. Implemente o mínimo de código necessário para fazer a spec passar.
4. Refatore mantendo as specs passando.

Recomendações específicas para Livewire
- Mantenha regras de negócio no backend (componentes Livewire, services, models).
- Use specs focadas em métodos públicos, actions e comportamentos dos componentes.
- Para testes de componentes Livewire, combine Pest com helpers de Livewire ou testing helpers oferecidos pelo framework.

Arquivo/estrutura de exemplo criada neste repositório:
- `tests/Pest.php` — bootstrap Pest com traits úteis.
- `tests/Feature/ExampleSpec.php` — spec de exemplo (Pest).
- `features/example.feature` — feature Gherkin de exemplo.
- `features/bootstrap/FeatureContext.php` — contexto Behat mínimo.

Boas práticas
- Escreva specs pequenas e focadas.
- Prefira nomes descritivos para specs e steps Gherkin.
- Mantenha a suíte rápida: use factories, mocks e RefreshDatabase quando necessário.
- Documente convenções de spec no projeto para o time.

Se quiser, posso também:
- Adicionar `composer.json` dev-scripts para `pest` e `behat`.
- Configurar CI com execução das specs.
- Gerar mais exemplos focados em Livewire.

---
Arquivo gerado automaticamente pelo assistente.
