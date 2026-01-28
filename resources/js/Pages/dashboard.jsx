import { usePage, router } from '@inertiajs/react';

export default function Dashboard() {
    const { auth } = usePage().props;

    function handlePlay() {
        router.post('/game/start');
    }

    function handleLogout() {
        router.post('/logout');
    }

    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-100">
            <div className="bg-white p-8 rounded shadow text-center w-full max-w-md">
                <h1 className="text-2xl font-bold mb-2">LatviaGuessr</h1>
                <p className="text-gray-600 mb-6">Welcome, {auth.user.name}!</p>
                <div className="space-y-3">
                    <button
                        onClick={handlePlay}
                        className="w-full bg-green-600 text-white py-3 rounded text-lg font-semibold hover:bg-green-700"
                    >
                        Play
                    </button>
                    <a
                        href="/leaderboard"
                        className="block w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
                    >
                        Leaderboard
                    </a>
                    <button
                        onClick={handleLogout}
                        className="w-full bg-gray-300 text-gray-700 py-2 rounded hover:bg-gray-400"
                    >
                        Logout
                    </button>
                </div>
            </div>
        </div>
    );
}
