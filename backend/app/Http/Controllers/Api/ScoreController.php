<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScoreRequest;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScoreController extends Controller
{
    /**
     * Récupérer le classement global
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);

        $scores = Score::with('user')
            ->orderBy('value', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $scores
        ]);
    }

    /**
     * Récupérer le meilleur score par utilisateur
     */
    public function bestScores(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);

        // Récupérer le meilleur score de chaque utilisateur
        $bestScores = Score::with('user')
            ->selectRaw('scores.*')
            ->join(DB::raw('(SELECT user_id, MAX(value) as max_value FROM scores GROUP BY user_id) as best_scores'), function($join) {
                $join->on('scores.user_id', '=', 'best_scores.user_id')
                     ->on('scores.value', '=', 'best_scores.max_value');
            })
            ->orderBy('scores.value', 'desc')
            ->orderBy('scores.created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $bestScores
        ]);
    }

    /**
     * Sauvegarder un nouveau score
     */
    public function store(StoreScoreRequest $request)
    {
        // Vérifier s'il n'y a pas déjà un score identique récent (dans les 5 dernières secondes)
        $recentScore = Score::where('user_id', $request->user()->id)
            ->where('value', $request->value)
            ->where('created_at', '>=', now()->subSeconds(5))
            ->first();

        if ($recentScore) {
            return response()->json([
                'success' => true,
                'message' => 'Score déjà sauvegardé récemment',
                'data' => $recentScore->load('user')
            ], 200);
        }

        $score = Score::create([
            'user_id' => $request->user()->id,
            'value' => $request->value,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Score sauvegardé avec succès',
            'data' => $score->load('user')
        ], 201);
    }

    /**
     * Récupérer les scores d'un utilisateur
     */
    public function userScores(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);

        $scores = $request->user()
            ->scores()
            ->orderBy('value', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $scores
        ]);
    }

    /**
     * Récupérer le meilleur score d'un utilisateur
     */
    public function bestScore(Request $request)
    {
        $bestScore = $request->user()->bestScore();

        return response()->json([
            'success' => true,
            'data' => $bestScore
        ]);
    }
}
