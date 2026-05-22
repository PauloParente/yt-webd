# YouTube Downloader (Laravel 12 + Vue + Inertia)

Aplicação web para analisar e baixar vídeos do YouTube usando **yt-dlp** e **ffmpeg** (instalados via Homebrew no Bazzite).

## Pré-requisitos (já instalados via Homebrew)

- PHP 8.5+
- Composer
- Node.js / npm
- ffmpeg
- yt-dlp

Verifique:

```bash
eval "$(/home/linuxbrew/.linuxbrew/bin/brew shellenv)"
php -v && composer -V && node -v && yt-dlp --version && ffmpeg -version
```

## Instalação do projeto

No **seu terminal** (com internet), na pasta do projeto:

```bash
cd /home/pauloparente/Projetos/youtube-downloader-web
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
```

Ou use o script automatizado (cria via `laravel new` se preferir o starter kit oficial):

```bash
bash /home/pauloparente/Projetos/install-youtube-downloader-web.sh
```

## Executar em desenvolvimento

```bash
cd /home/pauloparente/Projetos/youtube-downloader-web
composer run dev
```

Abra [http://127.0.0.1:8000](http://127.0.0.1:8000).

O comando `composer run dev` sobe servidor PHP, fila, logs (Pail) e Vite em paralelo.

## Fluxo

1. Cole a URL do YouTube e clique em **Analisar**
2. Escolha **MP4** ou **MP3** e a qualidade
3. **Iniciar download** — o job roda na fila (`database`)
4. Acompanhe o progresso na página de status; quando concluir, baixe o arquivo

## Configuração

Variáveis em `.env`:

| Variável | Descrição |
|----------|-----------|
| `YT_DLP_PATH` | Caminho do binário yt-dlp |
| `FFMPEG_PATH` | Caminho do ffmpeg |
| `QUEUE_CONNECTION` | Use `database` (padrão) |

## Nota legal

Uso destinado a **desenvolvimento pessoal**. Respeite os termos de serviço do YouTube e direitos autorais.

## Herd no Linux

O Laravel Herd não está disponível no Linux. Este projeto usa **Homebrew** + `composer run dev` como ambiente local equivalente.
