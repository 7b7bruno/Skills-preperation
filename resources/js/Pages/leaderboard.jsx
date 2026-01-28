export default function Leaderboard({ games }) {
    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-100">
            <div className="bg-white p-8 rounded shadow w-full max-w-lg">
                <h1 className="text-2xl font-bold mb-6 text-center">Leaderboard</h1>
                <table className="w-full mb-6">
                    <thead>
                        <tr className="border-b">
                            <th className="text-left py-2">#</th>
                            <th className="text-left py-2">Player</th>
                            <th className="text-right py-2">Score</th>
                            <th className="text-right py-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        {games.map((game, i) => (
                            <tr key={i} className="border-b">
                                <td className="py-2">{i + 1}</td>
                                <td className="py-2">{game.player}</td>
                                <td className="py-2 text-right">{game.total_score}</td>
                                <td className="py-2 text-right">{game.date}</td>
                            </tr>
                        ))}
                        {games.length === 0 && (
                            <tr>
                                <td colSpan="4" className="py-4 text-center text-gray-500">
                                    No games played yet.
                                </td>
                            </tr>
                        )}
                    </tbody>
                </table>
                <a
                    href="/dashboard"
                    className="block w-full text-center bg-gray-300 text-gray-700 py-2 rounded hover:bg-gray-400"
                >
                    Back to Dashboard
                </a>
            </div>
        </div>
    );
}
