# Design System STII — base para Laravel

Pacote inicial de design tokens + utilities, pronto para colar num projeto
Laravel existente. Baseado nos tokens reais extraídos do Figma (arquivo
`FUK15CCdVNCVCEr5K5td7B`) em julho de 2026.

## O que tem aqui

```
resources/css/design-system/
├── tokens.css       ← CSS Variables (cor, espaçamento, superfície, tipografia, grid)
├── base.css         ← reset + elementos HTML nativos
├── utilities.css    ← classes utilitárias derivadas dos tokens
├── responsive.css   ← breakpoints, usado como modelo para expandir
└── index.css        ← importa os 4 acima, nesta ordem

resources/views/components/ui/button.blade.php   ← exemplo de componente
app/View/Components/UI/Button.php                 ← classe PHP do exemplo

ESTRUTURA-PASTAS.md  ← estrutura recomendada para a futura biblioteca de componentes
```

## Como instalar no projeto

1. Copie `resources/css/design-system/` para o seu projeto Laravel.
2. No seu `resources/css/app.css` (ou equivalente do Vite), adicione:
   ```css
   @import './design-system/index.css';
   ```
3. Copie `resources/views/components/ui/button.blade.php` e
   `app/View/Components/UI/Button.php` como referência de como estruturar
   os próximos componentes do catálogo.
4. Leia `ESTRUTURA-PASTAS.md` antes de criar o segundo componente — ele
   já define onde cada tipo de arquivo deve morar conforme o catálogo cresce.

## Pendências para fechar a v1 (ver comentários `TODO-CONFIRMAR` no CSS)

- **Tipografia**: escala de tamanho, pesos exatos e line-heights — não
  foram lidos via API do Figma nesta sessão (limite de acesso a Text
  Styles). Os valores em `tokens.css` são uma escala de trabalho coerente
  com o sistema de 3 fontes já validado (Montserrat / Inter / JetBrains
  Mono); confirme contra o painel de Text Styles do Figma.
- **Grid & breakpoints**: os valores em px em `tokens.css` e
  `responsive.css` são uma proposta de trabalho baseada nos dispositivos de
  referência já discutidos (iPhone 17 Pro Max, iPad mini 8.3, iPad Pro
  12.9); confirme contra a página de Grid no Figma.
- **Feedback no tema escuro**: `Theme/Color-Dark` no Figma ainda não define
  tokens de feedback (success/error/warning/info); os valores do tema claro
  foram usados como placeholder em `tokens.css`.
- **Sombras**: `--elevation-1..4` em `tokens.css` são uma composição
  sugerida a partir dos tokens de offset/blur/opacity — não existe Effect
  Style publicado no Figma para copiar diretamente.

Todos os tokens de **cor, espaçamento e superfície** (raio, borda,
opacidade, elevação, z-index) foram extraídos ao vivo das Variables do
Figma e não têm pendência.
