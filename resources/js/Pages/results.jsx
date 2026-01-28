import { router } from '@inertiajs/react';

export default function Results({ game }) {
    function handlePlayAgain() {
        router.post('/game/start');
    }

    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-100">
            <div className="bg-white p-8 rounded shadow w-full max-w-lg">
                <h1 className="text-2xl font-bold mb-2 text-center">Results</h1>
                <p className="text-4xl font-bold text-center text-green-600 mb-6">
                    {game.total_score} / 2500
                </p>
                <table className="w-full mb-6">
                    <thead>
                        <tr className="border-b">
                            <th className="text-left py-2">Round</th>
                            <th className="text-left py-2">Location</th>
                            <th className="text-right py-2">Distance</th>
                            <th className="text-right py-2">Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        {game.rounds.map(round => (
                            <tr key={round.round_number} className="border-b">
                                <td className="py-2">{round.round_number}</td>
                                <td className="py-2">{round.location_name}</td>
                                <td className="py-2 text-right">{round.distance} km</td>
                                <td className="py-2 text-right">{round.score}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
                <div className="space-y-3">
                    <button
                        onClick={handlePlayAgain}
                        className="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700"
                    >
                        Play Again
                    </button>
                    <a
                        href="/leaderboard"
                        className="block w-full text-center bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
                    >
                        Leaderboard
                    </a>
                    <a
                        href="/dashboard"
                        className="block w-full text-center bg-gray-300 text-gray-700 py-2 rounded hover:bg-gray-400"
                    >
                        Dashboard
                    </a>
                </div>
            </div>
        </div>
    );
}
