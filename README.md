# Douyin AI Learning Assistant

Ứng dụng học tiếng Trung từ livestream Douyin, dựng theo file kiến trúc đã cung cấp.

## Mục tiêu MVP

- Nghe âm thanh livestream qua microphone.
- Speech-to-text tiếng Trung realtime.
- Dịch sang tiếng Việt realtime.
- Hiển thị subtitle song ngữ.
- Trích xuất từ vựng HSK.
- Lưu flashcard và chuẩn bị dữ liệu mind map.

## Cấu trúc

```text
AppDouyin/
├── mobile/       # Flutter app: Clean Architecture + Riverpod/go_router định hướng
├── backend/      # Laravel API Gateway: module DDD, queue, websocket event
└── infra/        # Docker Compose cho MySQL, Redis, object storage local
```

## Stack đề xuất

- Mobile: Flutter, Riverpod, go_router, websocket_channel, record.
- Backend: Laravel 12, Laravel Reverb, Redis Queue, MySQL.
- AI giai đoạn MVP: OpenAI Whisper API, GPT-4o Mini.
- AI production: Faster Whisper self-host GPU.

## API MVP

- `POST /api/live/start`
- `POST /api/live/audio`
- `GET /api/vocabulary`

## Chạy hạ tầng local

```bash
cd infra
docker compose up -d
```

## Backend

Thư mục `backend/` là scaffold theo Laravel. Khi khởi tạo Laravel thật, chạy:

```bash
cd backend
composer create-project laravel/laravel . --prefer-dist
composer require laravel/reverb predis/predis
```

Sau đó giữ lại các module, migrations, controller, event và job trong scaffold này.

## Mobile

Thư mục `mobile/` là scaffold Flutter. Khi có Flutter SDK:

```bash
cd mobile
flutter pub get
flutter run
```

## Roadmap

1. Laravel setup, Flutter setup, authentication, WebSocket.
2. Streaming audio và Whisper realtime.
3. GPT translation và subtitle realtime.
4. Vocabulary extraction và flashcard.
5. Mind map và HSK classification.
6. Subscription, analytics, production deployment.
