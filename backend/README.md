# Backend Scaffold

Laravel API Gateway cho Douyin AI Learning Assistant.

Backend hiện là Laravel-style source tree đầy đủ hơn, không chỉ là vài file scaffold:

- Entry point: `artisan`, `public/index.php`, `bootstrap/app.php`
- App kernel: `app/Http/Kernel.php`, `app/Console/Kernel.php`, `app/Exceptions/Handler.php`
- Providers: `AppServiceProvider`, `AuthServiceProvider`, `BroadcastServiceProvider`, `EventServiceProvider`, `RouteServiceProvider`
- HTTP base: `app/Http/Controllers/Controller.php`, middleware chuẩn, request base, service/repository base
- Config: `app`, `auth`, `database`, `queue`, `broadcasting`, `cache`, `filesystems`, `hashing`, `logging`, `session`, `services`, `view`, `ai`

## Module DDD

- `Auth`
- `User`
- `LiveTranslation`
- `Vocabulary`
- `Learning`
- `AI`
- `Billing`
- `Analytics`

## Convention theo project kaname-glass-server-new

Backend đang được setup theo flow giống project tham chiếu:

```text
routes/api.php
  -> App\Http\Controllers\API\*Controller
  -> App\Http\Requests\API\*Request
  -> App\Http\Services\*Service
  -> App\Http\Repositories\*Repository
  -> App\Models\*
```

Quy ước chính:

- Controller inject Service và lấy Repository bằng `$service->repository()`.
- Service khai báo `$modelName`, base `Service` tự resolve repository tương ứng.
- Repository khai báo `$modelName`, base `Repository` tự resolve model tương ứng.
- Request kế thừa `ApiRequest`, validate fail trả JSON với `status = validate_fail`.
- Response API giữ format `data`, `status`, `message` khi cần.

## API Groups

- `POST /api/live/start`
- `POST /api/live/audio`
- `POST /api/live/stop`
- `GET /api/live/transcripts`
- `GET /api/vocabulary/list`
- `GET /api/vocabulary/detail`
- `POST /api/vocabulary/store`
- `GET /api/flashcard/list`
- `POST /api/flashcard/store`

## Web Tester

Đã có web test basic tại:

```text
public/tester/index.html
```

Khi backend chạy local:

```bash
php artisan serve
```

Mở:

```text
http://localhost:8000/tester/
```

Trang này dùng để test nhanh các API live session, audio chunk giả, vocabulary và flashcard trước khi nối Flutter mobile.

## Realtime Flow

1. Flutter gửi audio chunk tới `POST /api/live/audio`.
2. Backend lưu metadata và đẩy `ProcessAudioChunk` vào Redis queue.
3. Worker gọi speech-to-text, translation, vocabulary extraction.
4. Backend phát event `TranslationGenerated` qua Laravel Reverb.
5. Flutter nhận subtitle qua WebSocket.
