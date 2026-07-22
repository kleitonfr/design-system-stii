# Estrutura de pastas recomendada — Design System STII em Laravel

Estrutura pensada para crescer de "3 arquivos CSS" até uma biblioteca de
componentes reutilizável, mantendo Blade + Livewire como a stack de UI
(conforme já decidido: Pattern Lab é mais compatível com o stack PHP/Laravel
do que Storybook).

```
projeto-laravel/
├── resources/
│   ├── css/
│   │   └── design-system/
│   │       ├── tokens.css          ← variáveis (fonte única de verdade visual)
│   │       ├── utilities.css       ← classes utilitárias derivadas dos tokens
│   │       ├── responsive.css      ← breakpoints / grid responsivo
│   │       ├── base.css            ← reset/normalize + estilos de elementos HTML nativos
│   │       ├── index.css           ← ponto de entrada (@import dos 4 acima, nessa ordem)
│   │       └── components/         ← CSS específico de componente (quando utilities não bastam)
│   │           ├── button.css
│   │           ├── card.css
│   │           └── ...
│   │
│   ├── js/
│   │   └── design-system/
│   │       ├── alpine/             ← comportamento leve (Alpine.js) por componente
│   │       └── index.js
│   │
│   └── views/
│       ├── components/
│       │   └── ui/                 ← catálogo de componentes Blade reutilizáveis
│       │       ├── button.blade.php
│       │       ├── card.blade.php
│       │       ├── badge.blade.php
│       │       ├── input.blade.php
│       │       ├── alert.blade.php
│       │       └── ...
│       │
│       └── design-system/          ← "Pattern Lab" interno — catálogo navegável
│           ├── index.blade.php     ← landing com links para cada seção
│           ├── colors.blade.php    ← swatches renderizados a partir de tokens.css
│           ├── typography.blade.php
│           ├── spacing.blade.php
│           ├── elevation.blade.php
│           └── components/
│               ├── button.blade.php  ← todas as variantes do <x-ui.button> lado a lado
│               ├── card.blade.php
│               └── ...
│
├── app/
│   └── View/
│       └── Components/
│           └── UI/                 ← classes PHP dos componentes Blade (namespace espelha a pasta)
│               ├── Button.php
│               ├── Card.php
│               ├── Badge.php
│               └── ...
│
├── routes/
│   └── web.php                     ← registrar as rotas /design-system/* (só em dev/staging)
│
├── docs/
│   └── design-system/
│       ├── README.md               ← este tipo de documento, versionado com o código
│       └── tokens-reference.md     ← espelho legível do que está em tokens.css
│
└── tests/
    └── Feature/
        └── DesignSystem/
            └── ComponentsRenderTest.php   ← smoke test: cada <x-ui.*> renderiza sem erro
```

## Racional das decisões

- **`resources/css/design-system/` isolado do resto do app** — evita que
  estilos de features específicas "vazem" para dentro do design system e
  vice-versa. Tudo que é token/utility vive aqui; CSS de página fica fora.

- **`components/` (CSS) só entra quando utilities não bastam** — a
  prioridade é sempre compor com classes utilitárias no Blade. Um arquivo
  CSS dedicado por componente é a exceção (ex.: estados muito específicos,
  animações), não a regra.

- **`resources/views/components/ui/` + `app/View/Components/UI/`** — segue a
  convenção nativa do Laravel para Blade Components anônimos/com classe,
  então `<x-ui.button>` funciona sem registro manual. Como o Design System
  já usa Livewire em outras partes do projeto (ex.: `ProjectGallery`),
  qualquer componente que precise de estado pode virar um componente
  Livewire dentro da mesma pasta `ui/` sem quebrar a convenção de namespace.

- **`resources/views/design-system/` como "Pattern Lab" interno** — em vez
  de introduzir Storybook (stack JS separada), o catálogo vivo é construído
  com as próprias ferramentas do projeto (Blade), acessível numa rota
  protegida (`/design-system`) apenas em ambientes não-produtivos. Cada
  página do catálogo lê os tokens diretamente do CSS (ou de um espelho em
  JSON, ver abaixo) para nunca ficar desatualizada.

- **`docs/design-system/`** — versiona junto do código a documentação que
  hoje mora no Notion, evitando divergência entre "o que o Figma diz" e
  "o que o código faz". O Word gerado anteriormente (Fundamentos) é a
  versão de leitura; estes `.md` são a versão de referência rápida para
  quem está codando.

- **`tests/Feature/DesignSystem/`** — um smoke test simples que renderiza
  cada componente do catálogo evita que uma refatoração de tokens quebre
  silenciosamente um componente Blade.

## Evolução sugerida (próximos passos, não incluídos neste pacote)

1. Extrair os valores de `tokens.css` para um `tokens.json` versionado
   (formato [Style Dictionary](https://amzn.github.io/style-dictionary/)),
   e gerar `tokens.css` a partir dele — assim o Figma (via plugin de export
   de Variables) pode alimentar o JSON diretamente, eliminando cópia manual.
2. Adicionar `base.css` com reset e estilos de elementos nativos (`h1`–`h6`,
   `a`, `input`, `table`) já usando os tokens tipográficos.
3. Criar os primeiros componentes reais em `components/ui/` (Button, Card,
   Badge, Input, Alert) reaproveitando o padrão do `button.blade.php`
   incluído neste pacote como exemplo.
4. Popular `resources/views/design-system/` como o Pattern Lab navegável,
   com uma página por token category e uma por componente.
