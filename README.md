# Bingo de Natal (PHP) 🎄

Gerador simples de **cartelas de bingo temáticas de Natal** para imprimir, feito em **PHP + HTML + CSS**.

O script:
- Carrega uma lista (JSON) com **palavras positivas** relacionadas ao Natal
- Gera **60 cartelas diferentes**
- Cada cartela é uma **tabela 5x4** (1ª linha é o cabeçalho com título/imagens)
- Preenche **12 palavras aleatórias** por cartela e completa o restante com **“LIVRE”**
- Exibe as cartelas em **2 colunas** (ideal para impressão)
- Ao final, mostra uma **tabela com todas as palavras** para usar no sorteio e ir marcando

---

## ✅ Requisitos

Você pode rodar de duas formas:

### Opção A — XAMPP / WAMP / MAMP (Apache + PHP)
- Apache + PHP instalado (ex: **XAMPP**)
- Navegador web

### Opção B — PHP embutido (sem Apache)
- PHP instalado na máquina (CLI)

> Testado com PHP 7+ (recomendado PHP 8+).

---

## 📦 Instalação / Como rodar

### Opção A — XAMPP (Apache)
1. Copie os arquivos para a pasta do servidor web:
   - XAMPP (Windows): `C:\xampp\htdocs\bingo-natal`
   - XAMPP (Linux): `/opt/lampp/htdocs/bingo-natal`
2. Inicie **Apache** no painel do XAMPP.
3. Acesse no navegador:
   - `http://localhost/bingonatal`

### Opção B — PHP embutido (rápido)
Dentro da pasta do projeto, rode:

```bash
php -S localhost/bingonatal
````

Depois acesse:

* `http://localhost/bingonatal`

---

## 🖼️ Imagens no cabeçalho

No cabeçalho da cartela você pode colocar duas imagens (esquerda e direita).
Exemplo:

```html
<img class="logo left" src="img1.png" alt="">
...
<img class="logo right" src="img2.png" alt="">
```

Coloque seus arquivos de imagem na mesma pasta do `bingo_natal.php` (ou ajuste os caminhos).

---

## 🖨️ Impressão

O layout foi feito para:

* Mostrar as cartelas em **duas colunas**
* Tentar quebrar página de forma que saiam aproximadamente **4 cartelas por folha** (depende da sua impressora, margens e escala)

Dica: na janela de impressão do navegador, ajuste:

* **Escala** (ex: 90% / 100%)
* Margens (padrão ou reduzidas)

---

## ⚙️ Personalização

Dentro do `bingo_natal.php` você pode mudar:

* Total de cartelas:

  ```php
  $TOTAL_CARTELAS = 60;
  ```

* Quantidade de palavras por cartela:

  ```php
  $PALAVRAS_POR_CARTELA = 12;
  ```

* Lista de palavras (JSON):

  ```php
  $json = '[ ... ]';
  ```

---

## ✅ Resultado

Ao abrir o arquivo no navegador, você verá:

1. **60 cartelas** prontas para impressão
2. Uma **tabela final** com a lista completa de palavras para sorteio (com quadradinhos para marcar)

---

## 📄 Estrutura sugerida do projeto

```
bingonatal/
├─ index.php
├─ img1.png
├─ img2.png
└─ README.md
```

---

## 📝 Licença

Use livremente para brincadeiras, eventos e confraternizações. 🎅

