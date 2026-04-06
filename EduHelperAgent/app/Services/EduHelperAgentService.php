<?php

namespace App\Services;

use App\AiAgents\EduHelperAgent;
use LarAgent\Message;
use Throwable;

class EduHelperAgentService
{
    private const FALLBACK_MESSAGE = 'I can only help with Solar System, Fractions, or Water Cycle for now ';

    private const SESSION_FALLBACK_KEY = 'edu_helper_agent.fallback_history';

    public function history(string $sessionId): array
    {
        if (! $this->hasApiKey()) {
            return session()->get($this->fallbackSessionKey($sessionId), []);
        }

        $messages = $this->agent($sessionId)->chatHistory()->getMessages()->all();

        return array_values(array_filter(array_map(function ($message) {
            $role = $message->getRole();

            if (! in_array($role, ['user', 'assistant'], true)) {
                return null;
            }

            return [
                'role' => $role,
                'content' => $message->getContentAsString(),
            ];
        }, $messages)));
    }

    public function respond(string $sessionId, string $message): array
    {
        $history = $this->history($sessionId);

        if (! $this->isAllowedConversation($history, $message) && ! $this->isGreeting($message)) {
            $reply = self::FALLBACK_MESSAGE;
            $this->storeManualExchange($sessionId, $message, $reply);

            return [
                'reply' => $reply,
                'messages' => $this->history($sessionId),
            ];
        }

        if (! $this->hasApiKey()) {
            $reply = 'Hello! Add your OPENROUTER_API_KEY in .env, then ask about Solar System, Fractions, or Water Cycle.';
            $this->storeManualExchange($sessionId, $message, $reply);

            return [
                'reply' => $reply,
                'messages' => $this->history($sessionId),
                'status' => 503,
            ];
        }

        $agent = $this->agent($sessionId);
        try {
            $reply = $this->limitWords((string) $agent->respond($message), 60);
        } catch (Throwable $exception) {
            $reply = $this->friendlyErrorMessage($exception);
            $this->storeManualExchange($sessionId, $message, $reply);

            return [
                'reply' => $reply,
                'messages' => $this->history($sessionId),
                'status' => 502,
            ];
        }

        if ($reply === '') {
            $reply = self::FALLBACK_MESSAGE;
            $this->storeManualExchange($sessionId, $message, $reply);
        }

        return [
            'reply' => $reply,
            'messages' => $this->history($sessionId),
        ];
    }

    public function clear(string $sessionId): void
    {
        session()->forget($this->fallbackSessionKey($sessionId));

        if ($this->hasApiKey()) {
            $this->agent($sessionId)->clear();
        }
    }

    protected function agent(string $sessionId): EduHelperAgent
    {
        return new EduHelperAgent($sessionId);
    }

    private function storeManualExchange(string $sessionId, string $message, string $reply): void
    {
        if (! $this->hasApiKey()) {
            $history = session()->get($this->fallbackSessionKey($sessionId), []);
            $history[] = ['role' => 'user', 'content' => $message];
            $history[] = ['role' => 'assistant', 'content' => $reply];
            session()->put($this->fallbackSessionKey($sessionId), array_slice($history, -20));

            return;
        }

        $agent = $this->agent($sessionId);
        $chatHistory = $agent->chatHistory();
        $chatHistory->addMessage(Message::user($message));
        $chatHistory->addMessage(Message::assistant($reply));
        $chatHistory->writeToMemory();
    }

    private function hasApiKey(): bool
    {
        return (bool) config('laragent.providers.openrouter.api_key');
    }

    private function fallbackSessionKey(string $sessionId): string
    {
        return self::SESSION_FALLBACK_KEY.'.'.$sessionId;
    }

    private function friendlyErrorMessage(Throwable $exception): string
    {
        $message = strtolower($exception->getMessage());

        if (str_contains($message, 'ssl certificate') || str_contains($message, 'unable to get local issuer certificate')) {
            return 'OpenRouter SSL setup failed on this computer. Fix the PHP cURL certificate bundle, then try again.';
        }

        if (str_contains($message, 'rate limit exceeded') || str_contains($message, 'free-models-per-day') || str_contains($message, '429')) {
            return 'OpenRouter daily free quota is exhausted (429). Add credits or use a paid model, then try again.';
        }

        return 'The model request failed. Please check the API setup and try again.';
    }

    private function isAllowedConversation(array $history, string $message): bool
    {
        $combined = strtolower($message.' '.$this->historyToText($history));

        $solarKeywords = ['solar system', 'planet', 'sun', 'moon', 'mercury', 'venus', 'earth', 'mars', 'jupiter', 'saturn', 'uranus', 'neptune'];
        $fractionKeywords = ['fraction', 'fractions', 'numerator', 'denominator', 'half', 'quarter', 'third', 'equivalent fraction'];
        $waterCycleKeywords = ['water cycle', 'evaporation', 'condensation', 'precipitation', 'collection', 'rain', 'cloud'];

        foreach ([$solarKeywords, $fractionKeywords, $waterCycleKeywords] as $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($combined, $keyword)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function isGreeting(string $message): bool
    {
        $normalized = strtolower(trim($message));
        $greetings = ['hi', 'hello', 'hey', 'good morning', 'good afternoon', 'good evening'];

        return in_array($normalized, $greetings, true);
    }

    private function historyToText(array $history): string
    {
        return collect($history)
            ->pluck('content')
            ->implode(' ');
    }

    private function limitWords(string $text, int $maxWords): string
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];

        if (count($words) <= $maxWords) {
            return trim($text);
        }

        return implode(' ', array_slice($words, 0, $maxWords));
    }
}
