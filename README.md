# popup-go
O Pop-up Go é um plugin WordPress desenvolvido para criar e exibir pop-ups de imagem de forma prática, visual e configurável.
Ele permite controlar onde o pop-up será exibido (página inicial, todas as páginas ou páginas específicas), definir se está ativo/inativo, adicionar redirecionamento ao clique e ajustar a exibição com dimensões limitadas (até 900×800px) mantendo a proporção original.
Implementado em PHP, JavaScript e CSS, com integração nativa à Biblioteca de Mídia do WordPress e painel administrativo personalizado.

## 🚀 Funcionalidades

- Seleção da imagem diretamente pela **Biblioteca de Mídia** do WordPress
- Exibição do pop-up nas opções:
  - Página inicial
  - Todas as páginas
  - Páginas específicas (com multiseleção)
- Botão de fechar próximo à imagem
- Limite visual da imagem (até **900×800px**, mantendo proporção)
- Pop-up reaparece sempre que a página é recarregada
- Suporte a **link/redirecionamento** opcional ao clicar na imagem (abre em nova aba)
- Permite **um pop-up ativo por vez** ou múltiplos, dependendo da configuração
- Persistência visual até o usuário fechar

---

## 📦 Instalação

###  **1.Upload manual**
1. Baixe ou clone o repositório:
   ```bash
   git clone https://github.com/lygia-teixeira/popup-go.git

 ## 2.Compacte os arquivos em um .zip (popup-go.zip)

1. No WordPress, vá em:
   Plugins ⏩ Adicionar novo ⏩ Enviar plugin

3. Envie o arquivo .zip

4. Ative o plugin ☑️

## 3. Upload por FTP
   Envie a pasta popup-go/ para:
    **/wp-content/plugins/**
   
## 🛠️ Uso

1. No painel WordPress, acesse o menu Pop-up Go

2. Clique em “Adicionar novo pop-up”

3. Configure:

- Imagem (upload ou escolha na mídia)

- Redirecionamento opcional

- Local de exibição

- Status ativo/inativo

4. Salve 💾

Atualize o site e veja o pop-up funcionando ☑️

## 🎨 Aparência e responsividade

- A imagem é exibida mantendo proporção original

- Restrições visuais garantem limite máximo de: 900px largura/800px altura

- O botão de fechar é fixado próximo à imagem

- O fundo usa efeito overlay escurecido
