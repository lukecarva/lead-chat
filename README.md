# Lead Chat - Formulário conversacional para captura de leads (plugin WordPress)

![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-vanilla-F7DF1E?logo=javascript&logoColor=black)
![Build](https://img.shields.io/badge/build-nenhum-success)
![License](https://img.shields.io/badge/License-GPLv2-green)

Plugin de WordPress que adiciona um **botão flutuante de conversa** no site. Ao abrir, ele conduz o visitante por uma sequência de perguntas em formato de chat (respondendo em botões ou texto) até deixar **nome e contato**, por WhatsApp e/ou e-mail. Serve para qualquer negócio que queira **qualificar contatos** antes do primeiro atendimento.

Todo o fluxo é **editável no painel**, sem tocar em código. Isso vale para perguntas, opções, condições, textos, cores e campos de contato. Os leads ficam guardados no próprio WordPress, com exportação em CSV e notificação por e-mail.

> ℹ️ **Sem IA.** É um formulário conversacional (chatbot de regras): o fluxo é definido por você no painel, sem conversa livre e sem enviar dados para serviços externos.

---

## Stack

| Camada     | Tecnologia                                                        |
| ---------- | ----------------------------------------------------------------- |
| Back-end   | PHP 7.4+ sobre WordPress 5.8+, sem dependências Composer          |
| Front-end  | JavaScript puro, sem framework e **sem etapa de build**          |
| Dados      | Options API (configurações e perguntas) + tabela própria de leads |
| Emojis     | [emoji-mart](https://github.com/missive/emoji-mart) 5.6 (MIT), carregado sob demanda no painel |

---

## Arquitetura

```mermaid
flowchart LR
    V[Visitante] -->|shortcode| W[Widget<br/>frontend.js]
    W -->|admin-ajax + nonce| LS[Lead_Submission]
    LS --> DB[(Tabela<br/>leadchat_leads)]
    LS --> N[Notifier<br/>e-mail]

    A[Administrador] --> QP[Perguntas]
    A --> CF[Configurações]
    A --> LD[Leads / CSV]
    QP --> O[(Options)]
    CF --> O
    O --> W
```

As classes têm responsabilidade única e são carregadas por um autoloader simples (nome da classe → nome do arquivo). O envio do lead passa por nonce, honeypot, limite por visitante e sanitização antes de chegar ao banco.

### Estrutura

```
lead-chat.php                            # Cabeçalho, constantes e ganchos de ativação/boot
uninstall.php                            # Limpeza de opções e tabelas ao remover o plugin
includes/
  class-leadchat-autoloader.php          # Carrega as classes pelo nome do arquivo
  class-leadchat-plugin.php              # Liga os módulos ao WordPress
  class-leadchat-installer.php           # Cria a tabela de leads e semeia as opções padrão
  class-leadchat-settings.php            # Configurações: padrões, leitura e sanitização
  class-leadchat-questions.php           # Perguntas: padrões, condição e sanitização
  class-leadchat-leads.php               # Tabela e consultas de leads
  class-leadchat-phone.php               # Validação, máscara BR e link wa.me
  class-leadchat-assets.php              # Enqueue com versão anti-cache
  frontend/
    class-leadchat-shortcode.php         # [lead_chat] e os dados passados ao JS
    class-leadchat-lead-submission.php   # Recebe o envio: anti-spam, validação e gravação
    class-leadchat-notifier.php          # E-mail de novo lead
  admin/
    class-leadchat-admin.php             # Menu e assets do painel
    class-leadchat-admin-page.php        # Base das telas: permissão, nonce, views
    class-leadchat-admin-questions.php   # Tela de Perguntas
    class-leadchat-admin-settings.php    # Tela de Configurações
    class-leadchat-admin-leads.php       # Tela de Leads
    class-leadchat-csv-export.php        # Exportação CSV
    views/                               # HTML das telas, separado da lógica
assets/
  css/    frontend.css, admin.css
  js/     frontend.js, admin/ (editor-core/render/actions/drag/editor, emoji-field)
  vendor/ emoji-mart/ e emoji-mart-data/ # Bibliotecas MIT, versionadas no repositório
```

---

## Pré-requisitos

- **WordPress** 5.8 ou superior.
- **PHP** 7.4 ou superior (testado no 8.4).
- Nenhum build, Node ou Composer: os arquivos do repositório já são os de produção.

---

## Instalação

```bash
# Dentro de wp-content/plugins do seu site
git clone https://github.com/lukecarva/lead-chat.git
```

1. Ative **Lead Chat** em *Plugins*.
2. Adicione o shortcode `[lead_chat]` em uma página ou post.
3. Configure em *Lead Chat* no menu do painel.

Para instalar manualmente, copie a pasta do plugin para `wp-content/plugins/lead-chat/` e ative.

---

## Uso

Insira o shortcode onde o widget deve aparecer:

```
[lead_chat]
```

Para exibir o widget onde o shortcode não é detectado automaticamente (widgets, partes de template de temas de blocos), use o filtro:

```php
add_filter( 'leadchat_force_enqueue', '__return_true' );
```

---

## Configurações

Em *Lead Chat → Configurações*:

| Opção                   | O que faz                                                                 |
| ----------------------- | ------------------------------------------------------------------------- |
| Ativo                   | Liga ou desliga o widget no site                                          |
| Nome do chat            | Título no topo da conversa (em branco usa o nome do site)                 |
| Subtítulo               | Linha menor abaixo do nome (em branco usa o texto padrão)                 |
| Ícone do botão          | Emoji do botão flutuante (seletor com todos os emojis, busca em português)|
| Avatar da conversa      | Emoji ao lado do cabeçalho                                                |
| Cores                   | Cor do botão e cor de destaque (o texto ajusta o contraste sozinho)       |
| Boas-vindas / Final     | Mensagem de abertura e de agradecimento                                   |
| E-mails de notificação  | Destinatários do aviso de novo lead (vários, separados por vírgula)       |
| Dados de contato        | Caixas "Pedir WhatsApp" e "Pedir e-mail" (ao menos uma ativa)             |
| Consentimento (LGPD)    | Texto opcional que exige um checkbox antes de enviar                      |

---

## Perguntas

Em *Lead Chat → Perguntas*, um editor visual com cards recolhíveis:

- **Tipos:** botões de escolha, texto livre e formulário de contato.
- **Disposição:** lista ou grade de duas colunas.
- **Condição:** mostre uma pergunta só quando a resposta de outra for X (ex.: perguntar o orçamento só para quem escolheu "Quero contratar").
- Adicionar, duplicar, reordenar (arrastar) e excluir, com botão para apagar todas de uma vez.

---

## Leads

Em *Lead Chat → Leads*:

- Lista com data, nome, WhatsApp (link direto para a conversa) e e-mail (`mailto:`).
- Detalhe de cada lead com todas as respostas.
- **Exportação CSV** (com BOM para o Excel) e exclusão individual.

---

## Filtros

| Filtro                   | Tipo   | Para quê                                                                 |
| ------------------------ | ------ | ----------------------------------------------------------------------- |
| `leadchat_force_enqueue` | bool   | Carrega o widget mesmo sem o shortcode ser detectado                    |
| `leadchat_rate_limit`    | int    | Leads salvos por visitante a cada 10 minutos (padrão: 5)                |
| `leadchat_client_ip`     | string | IP usado no limite de envios, útil atrás de proxy/CDN (ex.: Cloudflare) |

```php
// Exemplo: usar o IP real do visitante atrás do Cloudflare
add_filter( 'leadchat_client_ip', function ( $ip ) {
    return isset( $_SERVER['HTTP_CF_CONNECTING_IP'] )
        ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) )
        : $ip;
} );
```

---

## Destaques de segurança

- **Honeypot + limite por visitante**, só conta leads efetivamente salvos; o IP vira um hash com o salt do site, nunca é armazenado (anti-spam).
- **Respostas controladas**, só são gravadas respostas das perguntas configuradas e cuja condição foi atendida, com limite de tamanho (anti-flood / payload forjado).
- **CSV seguro**, células que começam com `= + - @` recebem apóstrofo (anti CSV injection).
- **E-mail**, o nome não injeta destinatários extras no cabeçalho Reply-To (anti header injection).
- **Painel**, toda ação verifica `manage_options` e nonce; o nonce do delete inclui o ID do lead (anti CSRF / IDOR).
- **Saída e banco**, tudo escapado na exibição e consultas via `$wpdb->prepare()` (anti XSS / SQLi).
- **Cache**, se o nonce da página em cache expirou, o envio renova o nonce e tenta de novo.

---

## Desenvolvimento

Não há etapa de build: os arquivos em `assets/` são servidos como estão. As versões de CSS/JS usam `filemtime` para quebrar cache a cada alteração.

O seletor de emoji usa o **emoji-mart** versionado em `assets/vendor/`, carregado só na tela de Configurações e apenas quando aberto. Os nomes em português foram mesclados a partir do [emojibase](https://github.com/milesj/emojibase) (MIT). Veja `assets/vendor/README.md`.

---

## Licença

[GPL-2.0-or-later](LICENSE).
