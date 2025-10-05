# YII Experiência Local Lite

Mini plataforma com **Eventos** (bloqueio + motivo + notificação) e **Banners** (impressões e cliques por cliente via header `X-Client-ID`).

## Subir com Docker
```bash
cd docker
docker compose up -d --build
docker compose exec app php yii migrate --interactive=0
```
Acesse: `http://localhost:8081`

### Rotas REST
- `GET /api/v1/events?only_active=1`
- `POST /api/v1/events/{id}/block` (form/urlencoded: `reason=...`)
- `POST /api/v1/banners/{id}/impression` (Header: `X-Client-ID`)
- `POST /api/v1/banners/{id}/click` (Header: `X-Client-ID`)

> Observação: O projeto é um esqueleto leve para portfólio contendo somente os arquivos necessários para Backend. O Docker executará `composer install` para baixar o YII.
