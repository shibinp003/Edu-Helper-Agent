# EduHelperAgent

EduHelperAgent is a Laravel chat app focused on three student topics:

- Solar System
- Fractions
- Water Cycle

It uses OpenRouter for model responses and keeps chat history per session.

## Requirements

- Windows PowerShell
- PHP 8.3+
- Composer dependencies installed (`vendor` present)

## Project Setup

1. Go to project folder:

```powershell
cd C:\edu-helper-agent\chat\EduHelperAgent
```

2. Check `.env` has OpenRouter values:

```env
OPENROUTER_API_KEY=your_key_here
OPENROUTER_API_URL=https://openrouter.ai/api/v1
OPENROUTER_MODEL=openai/gpt-4o-mini
```

## Run the App

From project root:

```powershell
php artisan serve
```

Open:

`http://127.0.0.1:8000`

## If `php` Is Not Recognized

Use full PHP path once:

```powershell
C:\edu-helper-agent\chat\php\php.exe artisan serve
```

Then close and reopen terminal and try:

```powershell
php -v
php artisan serve
```

## API Notes

- Free OpenRouter models can return rate-limit errors (HTTP 429) when daily quota is exhausted.
- If that happens, add OpenRouter credits or switch to an available paid model.
- Current tested working model in this project: `openai/gpt-4o-mini`.

## Common Troubleshooting

1. `The model request failed`:
   Check `storage/logs/laravel.log` and confirm API key/model are valid.

2. SSL certificate errors:
   Verify PHP cURL certificate bundle is configured in `php.ini`.

3. Proxy-related API failures:
   This project clears broken proxy env vars at bootstrap to avoid dead local proxy issues.

4. Config not updating after `.env` change:

```powershell
php artisan config:clear
```

## Project Structure

- `app/AiAgents/EduHelperAgent.php` - agent configuration and instructions
- `app/Services/EduHelperAgentService.php` - chat flow and API error handling
- `resources/views/chat.blade.php` - chat UI
- `config/laragent.php` - LarAgent provider setup

## Code Flow

1. User opens chat page  
   Route `GET /` is defined in `routes/web.php` and handled by `EduHelperAgentController@index`.

2. View is rendered  
   `resources/views/chat.blade.php` loads the chat UI and sends user messages to `/chat`.

3. User sends message  
   Route `POST /chat` calls `EduHelperAgentController@chat`.

4. Service layer handles logic  
   `app/Services/EduHelperAgentService.php`:
   - validates allowed topic flow
   - checks API key availability
   - calls agent response
   - formats fallback and error messages
   - manages chat history

5. Agent calls model provider  
   `app/AiAgents/EduHelperAgent.php` defines:
   - provider (`openrouter`)
   - model
   - response limits
   - instruction prompt

6. Provider config is resolved  
   `config/laragent.php` reads `.env` values:
   - `OPENROUTER_API_KEY`
   - `OPENROUTER_API_URL`
   - `OPENROUTER_MODEL`

7. Response returns to UI  
   Controller returns JSON with `reply` and `messages`, and `chat.blade.php` updates the chat window.

## File Usage Map

- `routes/web.php`
  Defines web routes: `/`, `/chat`, `/chat/reset`.

- `app/Http/Controllers/EduHelperAgentController.php`
  Entry point for HTTP requests and bridge to service layer.

- `app/Services/EduHelperAgentService.php`
  Core app behavior: topic guardrails, API call handling, chat history, error mapping.

- `app/AiAgents/EduHelperAgent.php`
  AI agent prompt and runtime settings (provider/model/token/temperature).

- `config/laragent.php`
  Provider registration and OpenRouter connection settings.

- `bootstrap/app.php`
  App bootstrap and runtime environment adjustments (including proxy cleanup).

- `resources/views/chat.blade.php`
  Frontend chat page and client-side request/response rendering.

- `.env`
  Runtime secrets and model/provider values.

- `storage/logs/laravel.log`
  Primary file for API and runtime error diagnosis.

## License

Internal project for learning/demo use.
