=== Lead Chat ===
Contributors: lukecarva
Tags: leads, formulário conversacional, chatbot, quiz, whatsapp
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Formulário conversacional flutuante que qualifica o visitante com perguntas em formato de chat e captura o lead.

== Description ==

O Lead Chat aparece como um botão flutuante no canto do site. Ao abrir, conduz o visitante por uma sequência de perguntas em formato de conversa (ele responde clicando em opções) até deixar nome e contato. Serve para qualquer negócio que queira qualificar contatos antes do primeiro atendimento.

É um formulário conversacional (chatbot de regras): o fluxo é definido por você no painel, sem IA e sem conversa livre.

Principais recursos:

* **Perguntas 100% editáveis** pelo painel: adicionar, remover, duplicar, arrastar para reordenar, editar opções.
* **Perguntas condicionais**: mostre uma pergunta só quando uma resposta anterior for X (ex.: perguntar o prazo só para quem quer contratar).
* **Mensagens e aparência** configuráveis: boas-vindas, mensagem final, cores, ícone e avatar.
* **Leads no painel**: listar, ver detalhes, exportar CSV e excluir.
* **E-mails de notificação** configuráveis.
* **Anti-spam**: honeypot + limite de envios por visitante.
* **LGPD**: campo opcional de consentimento; não armazena IP nem navegador do visitante (o IP só vira um hash temporário, com o salt do site, para o limite de envios).
* **Contato configurável**: peça o WhatsApp e/ou o e-mail do lead (validados e salvos no lead; WhatsApp com link direto para a conversa).

== Installation ==

1. Envie a pasta do plugin para `wp-content/plugins/`.
2. Ative em *Plugins*.
3. Adicione o shortcode `[lead_chat]` em uma página ou post.
4. Configure em *Lead Chat* no menu do admin.

== Shortcode ==

`[lead_chat]`

Para exibir o widget onde o shortcode não é detectado automaticamente (widgets, partes de template), use o filtro:

`add_filter( 'leadchat_force_enqueue', '__return_true' );`

== Filtros ==

* `leadchat_force_enqueue` (bool): carrega o widget mesmo sem o shortcode detectado.
* `leadchat_rate_limit` (int, padrão 5): leads salvos por visitante a cada 10 minutos.
* `leadchat_client_ip` (string): IP usado no limite de envios. Atrás de proxy/CDN (ex.: Cloudflare), todos os visitantes podem chegar com o mesmo IP; retorne o IP real a partir do cabeçalho que o seu proxy define, por exemplo:

`add_filter( 'leadchat_client_ip', function ( $ip ) { return isset( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) : $ip; } );`

== Changelog ==

= 1.0.0 =
* Versão inicial.
* Formulário conversacional em botões e texto, com perguntas, opções e condições editáveis no painel.
* Editor de perguntas: cards recolhíveis, arrastar para reordenar, condição em linguagem natural.
* Painel de administração: Perguntas, Leads (com exportação CSV) e Configurações.
* Anti-spam (honeypot + limite de envios) e consentimento LGPD.
* Segurança: só são salvas respostas das perguntas configuradas, com limite de tamanho; CSV protegido contra injeção de fórmulas; Reply-To da notificação não aceita endereços extras.
* Páginas em cache: se o nonce da página expirou, o envio renova o nonce e tenta de novo.
* Não armazena IP nem navegador do visitante.
* Acessibilidade: diálogo com fechar por Esc e navegação por teclado.
* uninstall.php para limpeza ao remover o plugin.
