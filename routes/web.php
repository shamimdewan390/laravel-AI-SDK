<?php

use App\Ai\Agents\SalesCoach;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::inertia('/', 'welcome')->name('home');

Route::get('/sdk', function () {
    try {
        $user = Auth::user();
        $response = (new SalesCoach)
            ->forUser($user)->prompt('capital city of bangladesh?');

        return (string) $response;
    } catch (\Laravel\Ai\Exceptions\ProviderOverloadedException $e) {
        return "AI is busy. Please try again.";
    }
});

Route::get('/search', function () {

    $query = request('q', 'internet not working ');

    // 🔥 Convert text → embedding
    $queryEmbedding = Str::of($query)->toEmbeddings();

    // 🔍 Vector similarity search
    $documents = Document::query()
        ->whereVectorSimilarTo(
            'embedding',
            $queryEmbedding,
            minSimilarity: 0.6
        )
        ->limit(10)
        ->select('title')
        ->get();

    return $documents;
});

Route::get('/ask', function () {

    $question = request('q', 'tell me about cox bazar');
    $convId   = '019eac0e-02a7-7050-bb97-4e75bc5491d6';
    $user     = Auth::user();

    // Step 1: Embedding
    $queryEmbedding = Str::of($question)->toEmbeddings();

    // Step 2: Vector Search
    $documents = Document::query()
        ->whereVectorSimilarTo('embedding', $queryEmbedding, minSimilarity: 0.5)
        ->limit(3)
        ->get();

    // Step 3: Context build
    $context = $documents->isNotEmpty()
        ? $documents->map(fn($d) => "Title: {$d->title}\nContent: {$d->content}")->join("\n\n")
        : 'No relevant documents found.';

    // Step 4: Smart prompt
    $prompt = "
        You are a helpful assistant with access to both a knowledge base and conversation history.

        Rules:
        - If the question relates to the knowledge base context below, answer from it.
        - If the question is about our previous conversation (like summary, what I asked, what you said, etc.), answer from chat history.
        - If neither applies, try diplomatic answer'.
        - Always be concise and friendly.

        Knowledge Base Context:
        {$context}

        Question: {$question}
    ";

    // Step 5: Agent — continue or new
    $agent = $convId
        ? (new SalesCoach)->continue($convId, as: $user)
        : (new SalesCoach)->forUser($user);

    $response = $agent->prompt($prompt);

    return [
        'conversation_id' => $response->conversationId,
        'question'        => $question,
        'answer'          => (string) $response,
        'sources'         => $documents->pluck('title'),
    ];
});

// সব conversations list
Route::get('/conversations', function () {
    $user = Auth::user();

    $conversations = $user->conversations()
        ->latest('updated_at')
        ->paginate(20);

    return $conversations;
});

// একটা conversation এর সব messages
Route::get('/conversations/{convId}', function ($convId) {
    $user = Auth::user();

    $conversation = $user->conversations()
        ->where('id', $convId)
        ->firstOrFail();

    return $conversation->messages; // সব messages
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__ . '/settings.php';





