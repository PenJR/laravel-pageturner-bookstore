# AI Integration (PageTurner) - Lab 8

This document describes the AI-native integration added to PageTurner.

Overview
--------
- Multi-provider AIServiceManager with provider fallback: OpenAI -> Gemini -> Hugging Face -> Ollama (local)
- Async queue processing of AI requests via `ProcessAiMessage` job
- Audit logging (`ai_audit_logs`) and cost tracking (`ai_usage_logs`)
- Conversations/messages schema for traceability and moderation
- Local Ollama fallback for offline resilience

Quick start
-----------
1. Configure `.env` provider keys (use free-tier or leave blank to rely on Ollama):

```
AI_PROVIDERS=openai,gemini,ollama
OPENAI_API_KEY=
GEMINI_API_KEY=
HF_API_KEY=
OLLAMA_BASE_URI=http://127.0.0.1:11434
OLLAMA_MODEL=llama2
```

2. Migrate:

```bash
php artisan migrate
```

3. Run queue workers (Redis):

```bash
php artisan queue:work redis --queue=ai --tries=3
```

4. Use the AI chat endpoints (authenticated):
- `POST /api/ai/conversations` - create conversation
- `POST /api/ai/conversations/{conversation}/messages` - send message
- `GET /api/ai/conversations/{conversation}/messages` - list messages

Responsible AI and auditing
---------------------------
- All provider calls are logged to `ai_usage_logs` with request/response and cost.
- Operational events (success/failure) are stored in `ai_audit_logs` for traceability.
- Conversations/messages allow moderators to review transcripts and delete problematic content.

Ollama (local) fallback
-----------------------
- Use Ollama for offline safety and to avoid cloud costs. Install per README and set `OLLAMA_BASE_URI`.

Recommendation feature (Mood + Personalized)
--------------------------------------------
This lab implements mood-based discovery using embeddings and LLM fallback. Use `/api/ai/recommend` with a natural language query. The system will:
- Attempt to compute an embedding for the query via configured AI providers
- Perform nearest-neighbor similarity against stored book embeddings
- If embeddings fail, fall back to an LLM-generated candidate list and database title matching
- Log the recommendation in `ai_recommendation_logs` for auditing and analytics

Generate embeddings for books with queued job:

```bash
php artisan queue:work --queue=ai-tasks
```


