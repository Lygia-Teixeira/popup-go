# 🧩 Pop-up Go

![WordPress](https://img.shields.io/badge/WordPress-plugin-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![Versão](https://img.shields.io/badge/vers%C3%A3o-8.6-blue)
![Licença](https://img.shields.io/badge/licen%C3%A7a-MIT-green)

Plugin WordPress para criar pop-ups de imagem com **carrossel**, **link por imagem** e **segmentação por página**. O cadastro usa a Biblioteca de Mídia e não exige editar código nem tema.

Foi criado para atender sites institucionais que precisavam publicar avisos e campanhas de forma rápida. Está em uso em ambiente de produção.

<!-- Adicione aqui um GIF ou print: docs/demo.gif (painel admin + pop-up no site) -->

---

## ✨ Funcionalidades

- **Carrossel de imagens** em um mesmo pop-up, com setas e indicadores (dots)
- **Link opcional por imagem**: cada imagem pode levar a um destino diferente
- **Reordenação por arrastar e soltar** no painel admin (jQuery UI Sortable)
- **Onde exibir**: página inicial, todas as páginas ou páginas específicas (multiseleção)
- **Vários pop-ups ativos**: exibidos em sequência, com intervalo de 5s após o fechamento do anterior
- **Imagens responsivas**: tamanho dedicado `popup_go_image` (900×800, sem corte) com `srcset`/`sizes`
- **Acessibilidade básica**: botões com `aria-label`

## 🔐 Segurança

Por ser um plugin que recebe dados do painel e os imprime no front-end, a entrada e a saída são tratadas explicitamente:

| Risco | Mitigação no código |
|---|---|
| CSRF no salvamento | `wp_nonce_field` + `wp_verify_nonce` |
| Edição por usuário sem permissão | `current_user_can('edit_post', $post_id)` |
| Dados arbitrários nas imagens | só IDs de anexo (`intval`) são persistidos; URLs vêm de `wp_get_attachment_image_src` |
| Links maliciosos | `esc_url_raw` ao salvar, `esc_url` ao exibir |
| Valor inesperado em "exibir em" | whitelist estrita (`home`, `all`, `specific`) |
| Quebra de `<script>` por JSON | `wp_json_encode` com `JSON_HEX_TAG \| JSON_HEX_AMP` |
| Acesso direto ao arquivo | `if (!defined('ABSPATH')) exit;` |

---

## 📦 Instalação

**Pelo painel**
1. Baixe o repositório como `.zip` (*Code → Download ZIP*).
2. No WordPress: **Plugins → Adicionar novo → Enviar plugin**.
3. Envie o `.zip` e clique em **Ativar**.

**Por FTP/SSH**
```bash
cd wp-content/plugins
git clone https://github.com/lygia-teixeira/popup-go.git
```
Depois ative o plugin em **Plugins**.

> Se você já tem imagens na Biblioteca de Mídia, regenere as miniaturas (por exemplo, `wp media regenerate --image_size=popup_go_image`) para gerar o tamanho dedicado.

## 🛠️ Uso

1. No painel, acesse **Pop-ups → Adicionar novo**.
2. Clique em **Selecionar imagens** e escolha uma ou mais imagens.
3. (Opcional) Preencha o link de cada imagem e arraste para reordenar.
4. Marque **Ativar pop-up** e escolha onde exibir.
5. Publique.

## 🗂️ Estrutura

```
popup-go/
├── popup-go.php   # CPT, metabox, sanitização e renderização no footer
├── admin.js       # seletor de mídia, links por imagem, ordenação
├── frontend.js    # overlay, carrossel e exibição sequencial
├── style.css      # overlay, navegação e botão de fechar
└── LICENSE
```

## 🗺️ Roadmap

- [ ] Abrir links com `noopener,noreferrer` (proteção contra *reverse tabnabbing*)
- [ ] Controle de frequência (exibir 1x por sessão/dia via `sessionStorage`/cookie)
- [ ] Fechar com `Esc`, clique no overlay e foco preso no modal (WCAG)
- [ ] Agendamento por data de início/fim
- [ ] Mover CSS inline do overlay para `style.css`

## 🧭 Contexto

Plugin criado por mim para uso em produção. Esta versão pública foi revisada e ampliada com assistência de IA (testes, documentação e reforços de segurança).

---

Desenvolvido por [Lygia Teixeira](https://github.com/lygia-teixeira) · Licença [MIT](LICENSE)
