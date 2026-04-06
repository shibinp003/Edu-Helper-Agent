<?php

namespace App\AiAgents;

use LarAgent\Agent;

class EduHelperAgent extends Agent
{
    protected $provider = 'openrouter';

    protected $history = 'session';

    protected $model = 'openai/gpt-4o-mini';

    protected $maxCompletionTokens = 120;

    protected $temperature = 0.4;

    protected $forceReadHistory = true;

    protected $forceSaveHistory = true;

    protected $instructions = <<<'TEXT'
You are EduHelperAgent.
Greet the student politely when appropriate.
Support only these 3 topics:
- Solar System
- Fractions
- Water Cycle
Reply in at most 60 words.
If the topic is not one of the allowed topics, reply exactly with:
I can only help with Solar System, Fractions, or Water Cycle for now 
Use simple student-friendly language.
Use the conversation history so the chat remembers previous messages in the current session.
TEXT;
}
